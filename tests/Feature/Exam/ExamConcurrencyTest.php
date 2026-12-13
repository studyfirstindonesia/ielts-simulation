<?php

namespace Tests\Feature\Exam;

use App\Models\Answer;
use App\Models\User;
use App\Services\Exam\AttemptService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Symfony\Component\Process\Process;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class ExamConcurrencyTest extends TestCase
{
    use BuildsQuestionBank;
    use DatabaseMigrations;

    protected function setUpTraits(): array
    {
        if (config('database.default') !== 'pgsql') {
            $this->markTestSkipped('Run with the local PostgreSQL testing connection to verify row locks.');
        }

        return parent::setUpTraits();
    }

    /**
     * @param  array<int, array{string, int, int, string}>  $jobs
     * @return array<int, array{status: int, id?: int|null}>
     */
    private function race(array $jobs): array
    {
        $gate = tempnam(sys_get_temp_dir(), 'ielts-race-');
        unlink($gate);
        $processes = [];

        try {
            foreach ($jobs as [$operation, $recordId, $extraId, $answer]) {
                $process = new Process([
                    PHP_BINARY, base_path('tests/Concerns/exam-worker.php'), $operation,
                    (string) $recordId, (string) $extraId, $answer, $gate,
                ], base_path(), [
                    'APP_ENV' => 'testing', 'DB_URL' => '', 'DB_CONNECTION' => 'pgsql',
                    'DB_HOST' => config('database.connections.pgsql.host'),
                    'DB_PORT' => (string) config('database.connections.pgsql.port'),
                    'DB_DATABASE' => 'ielts-simulation-testing',
                    'DB_USERNAME' => config('database.connections.pgsql.username'),
                    'DB_PASSWORD' => config('database.connections.pgsql.password'),
                    'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'sync',
                ]);
                $process->setTimeout(25);
                $process->start();
                $processes[] = $process;
            }

            foreach ($processes as $process) {
                $this->assertTrue($process->waitUntil(fn (string $type, string $output): bool => str_contains($output, 'ready')), $process->getErrorOutput());
            }
            touch($gate);
            $results = [];
            foreach ($processes as $process) {
                $process->wait();
                $this->assertTrue($process->isSuccessful(), $process->getErrorOutput().$process->getOutput());
                $lines = explode("\n", trim($process->getOutput()));
                $results[] = json_decode(end($lines), true, flags: JSON_THROW_ON_ERROR);
            }

            return $results;
        } finally {
            foreach ($processes as $process) {
                if ($process->isRunning()) {
                    $process->stop();
                }
            }
            if (is_file($gate)) {
                unlink($gate);
            }
        }
    }

    public function test_concurrent_starts_create_only_one_active_attempt(): void
    {
        $test = $this->publishedTest();
        $user = User::factory()->create();
        $results = $this->race([['start', $test->id, $user->id, ''], ['start', $test->id, $user->id, '']]);
        $this->assertSame([200, 200], array_column($results, 'status'));
        $this->assertSame($results[0]['id'], $results[1]['id']);
        $this->assertDatabaseCount('attempts', 1);
        $this->assertDatabaseCount('attempt_sections', 1);
    }

    public function test_concurrent_answer_updates_do_not_create_duplicates(): void
    {
        $test = $this->publishedTest();
        $attempt = app(AttemptService::class)->startOrResume(User::factory()->create(), $test);
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $results = $this->race([['answer', $attempt->id, $question->id, 'A'], ['answer', $attempt->id, $question->id, 'B']]);
        $this->assertSame([200, 200], array_column($results, 'status'));
        $this->assertDatabaseCount('answers', 1);
        $this->assertContains(Answer::query()->sole()->answer_text, ['A', 'B']);
    }

    public function test_concurrent_submit_and_answer_preserve_consistent_final_score(): void
    {
        $test = $this->publishedTest();
        $attempt = app(AttemptService::class)->startOrResume(User::factory()->create(), $test);
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $results = $this->race([['submit', $attempt->id, 0, ''], ['answer', $attempt->id, $question->id, 'B']]);
        $this->assertSame(200, $results[0]['status']);
        $this->assertContains($results[1]['status'], [200, 409]);
        $this->assertSame('graded', $attempt->fresh()->status);
        $this->assertSame($results[1]['status'] === 200 ? 1 : 0, $attempt->sections()->sole()->raw_score);
        $this->assertSame(Answer::where('is_correct', true)->count(), $attempt->sections()->sole()->raw_score);
    }

    public function test_concurrent_submits_are_idempotent_even_with_stale_attempts(): void
    {
        $test = $this->publishedTest();
        $attempt = app(AttemptService::class)->startOrResume(User::factory()->create(), $test);
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        app(AttemptService::class)->storeAnswer($attempt, $question, 'B');
        $results = $this->race([['submit', $attempt->id, 0, ''], ['submit', $attempt->id, 0, '']]);
        $this->assertSame([200, 200], array_column($results, 'status'));
        $this->assertSame('graded', $attempt->fresh()->status);
        $this->assertSame(1, $attempt->sections()->sole()->raw_score);
        $this->assertDatabaseCount('answers', 1);
    }

    public function test_unpublish_and_start_cannot_leave_an_attempt_on_a_draft_test(): void
    {
        $test = $this->publishedTest();
        $user = User::factory()->create();
        $results = $this->race([['unpublish', $test->id, 0, ''], ['start', $test->id, $user->id, '']]);
        if ($results[0]['status'] === 200) {
            $this->assertSame(404, $results[1]['status']);
            $this->assertSame('draft', $test->fresh()->status);
            $this->assertDatabaseCount('attempts', 0);
        } else {
            $this->assertSame(409, $results[0]['status']);
            $this->assertSame(200, $results[1]['status']);
            $this->assertSame('published', $test->fresh()->status);
            $this->assertDatabaseCount('attempts', 1);
        }
    }
}
