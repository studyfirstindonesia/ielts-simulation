<?php

namespace Tests\Feature\Exam;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\ScoreConversion;
use App\Models\User;
use App\Services\Exam\AttemptService;
use App\Services\Exam\ScoringService;
use Database\Seeders\ReadingMiniTestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class ExamRulesTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    private function loginStudent(?User $user = null): string
    {
        $this->app['auth']->forgetGuards();
        $user ??= User::factory()->create(['password' => 'TestPassword123!']);
        $token = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email, 'password' => 'TestPassword123!',
        ])->assertOk()->json('data.token');
        $this->withToken($token);
        $this->app['auth']->forgetGuards();

        return $token;
    }

    /** @return array<string, array{string, string}> */
    public static function unavailableTests(): array
    {
        return ['draft' => ['draft', 'free'], 'retired' => ['retired', 'free'], 'paid' => ['published', 'paid']];
    }

    #[DataProvider('unavailableTests')]
    public function test_unavailable_tests_cannot_be_listed_opened_or_started(string $status, string $access): void
    {
        $test = $this->completeTest(['access' => $access]);
        if ($status !== 'draft') {
            $test->update(['status' => 'published']);
        }
        if ($status === 'retired') {
            $test->update(['status' => 'retired']);
        }
        $this->loginStudent();
        $this->getJson('/api/v1/tests')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/tests/{$test->id}")->assertNotFound();
        $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertNotFound();
        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_all_attempt_operations_reject_another_student(): void
    {
        $test = $this->publishedTest();
        $owner = User::factory()->create();
        $attempt = app(AttemptService::class)->startOrResume($owner, $test);
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $this->loginStudent();

        $this->getJson("/api/v1/attempts/{$attempt->id}")->assertForbidden();
        $this->getJson("/api/v1/attempts/{$attempt->id}/result")->assertForbidden();
        $this->postJson("/api/v1/attempts/{$attempt->id}/submit")->assertForbidden();
        $this->postJson("/api/v1/attempts/{$attempt->id}/answers", ['question_id' => $question->id, 'answer_text' => 'B'])->assertForbidden();
        $this->assertDatabaseCount('answers', 0);
        $this->assertSame('ongoing', $attempt->fresh()->status);
    }

    public function test_question_from_another_test_is_rejected(): void
    {
        $test = $this->publishedTest();
        $other = $this->publishedTest();
        $question = $other->sections->first()->questionGroups->first()->questions->first();
        $this->loginStudent();
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertCreated()->json('data.id');
        $this->postJson("/api/v1/attempts/$id/answers", ['question_id' => $question->id, 'answer_text' => 'B'])->assertUnprocessable();
        $this->assertDatabaseCount('answers', 0);
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function malformedAnswers(): array
    {
        return [
            'missing question' => [['answer_text' => 'A']],
            'array question' => [['question_id' => [1], 'answer_text' => 'A']],
            'missing ID' => [['question_id' => 9999999, 'answer_text' => 'A']],
            'array answer' => [['answer_text' => ['A']]],
            'boolean answer' => [['answer_text' => true]],
        ];
    }

    #[DataProvider('malformedAnswers')]
    public function test_malformed_answers_do_not_change_saved_data(array $payload): void
    {
        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $this->loginStudent();
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertCreated()->json('data.id');
        if (! array_key_exists('question_id', $payload) && array_key_exists('answer_text', $payload) && ! is_string($payload['answer_text'])) {
            $payload['question_id'] = $question->id;
        }
        $this->postJson("/api/v1/attempts/$id/answers", $payload)->assertUnprocessable();
        $this->assertDatabaseCount('answers', 0);
    }

    public function test_empty_answers_and_unanswered_questions_score_zero_without_band_conversion(): void
    {
        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $this->loginStudent();
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertCreated()->json('data.id');
        $this->getJson("/api/v1/attempts/$id/result")->assertStatus(409);
        $this->postJson("/api/v1/attempts/$id/answers", ['question_id' => $question->id, 'answer_text' => ''])->assertOk();
        $this->postJson("/api/v1/attempts/$id/submit")->assertOk()
            ->assertJsonPath('data.sections.0.raw_score', 0)
            ->assertJsonPath('data.sections.0.band_score', null)
            ->assertJsonPath('data.overall_band', null);
        $this->assertFalse(Answer::query()->sole()->is_correct);
    }

    public function test_repeated_submit_with_stale_models_preserves_final_scores_and_time(): void
    {
        $this->travelTo(now()->startOfSecond());
        $test = $this->publishedTest();
        $user = User::factory()->create();
        $attempt = app(AttemptService::class)->startOrResume($user, $test);
        $stale = Attempt::findOrFail($attempt->id);
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        app(AttemptService::class)->storeAnswer($attempt, $question, ' b ');
        ScoreConversion::create(['skill' => 'reading', 'raw_score' => 1, 'band_score' => 4.0]);
        $first = app(ScoringService::class)->grade($attempt);
        $this->travel(1)->minutes();
        $second = app(ScoringService::class)->grade($stale);
        $this->assertSame($first->finished_at->toIso8601String(), $second->finished_at->toIso8601String());
        $this->assertSame('4.0', $second->overall_band);
        $this->assertSame(1, $second->sections->first()->raw_score);
        $this->assertDatabaseCount('answers', 1);

        $user->update(['password' => 'TestPassword123!']);
        $this->loginStudent($user);
        $this->postJson("/api/v1/attempts/{$attempt->id}/submit")->assertOk()
            ->assertJsonPath('data.finished_at', $first->finished_at->toIso8601String());
        $this->expectException(ConflictHttpException::class);
        app(AttemptService::class)->storeAnswer($stale, $question, 'A');
    }

    public function test_expired_token_then_login_resumes_answers_and_original_timer(): void
    {
        $this->travelTo(now()->startOfSecond());
        $test = $this->completeTest();
        $test->sections->first()->update(['duration_min' => 90]);
        $test->update(['status' => 'published']);
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $user = User::factory()->create(['password' => 'TestPassword123!']);
        $this->loginStudent($user);
        $first = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertCreated();
        $id = $first->json('data.id');
        $this->postJson("/api/v1/attempts/$id/answers", ['question_id' => $question->id, 'answer_text' => 'B'])->assertOk();
        $this->travel(61)->minutes();
        $this->app['auth']->forgetGuards();
        $this->getJson("/api/v1/attempts/$id")->assertUnauthorized();
        $this->loginStudent($user);
        $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertOk()
            ->assertJsonPath('data.id', $id)->assertJsonPath('data.started_at', $first->json('data.started_at'))
            ->assertJsonPath('data.remaining_seconds', 1740)
            ->assertJsonPath('data.answers.0.answer_text', 'B')
            ->assertJsonMissingPath('data.answers.0.is_correct');
        $this->assertDatabaseCount('attempts', 1);
    }

    public function test_exact_deadline_blocks_answer_but_allows_finalizing_saved_answers(): void
    {
        $this->travelTo(now()->startOfSecond());
        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $this->loginStudent();
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertCreated()->json('data.id');
        $this->postJson("/api/v1/attempts/$id/answers", ['question_id' => $question->id, 'answer_text' => 'B'])->assertOk();
        $this->travel(20)->minutes();
        $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertOk()
            ->assertJsonPath('data.id', $id)->assertJsonPath('data.remaining_seconds', 0);
        $this->postJson("/api/v1/attempts/$id/answers", ['question_id' => $question->id, 'answer_text' => 'A'])->assertStatus(409);
        $this->postJson("/api/v1/attempts/$id/submit")->assertOk()->assertJsonPath('data.sections.0.raw_score', 1);
    }

    public function test_retiring_test_preserves_an_existing_attempt(): void
    {
        $test = $this->publishedTest();
        $this->loginStudent();
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertCreated()->json('data.id');
        $test->update(['status' => 'retired']);
        $this->getJson("/api/v1/tests/{$test->id}")->assertNotFound();
        $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])->assertOk()->assertJsonPath('data.id', $id)
            ->assertJsonPath('data.test.id', $test->id)
            ->assertJsonMissingPath('data.test.sections.0.question_groups.0.questions.0.answer_key');
        $this->postJson("/api/v1/attempts/$id/submit")->assertOk();
    }

    public function test_demo_seeder_is_repeatable_and_usable_by_exam_api(): void
    {
        $this->seed(ReadingMiniTestSeeder::class);
        $this->seed(ReadingMiniTestSeeder::class);
        $this->assertDatabaseCount('test_versions', 1);
        $this->assertDatabaseCount('questions', 3);
        $this->loginStudent();
        $test = $this->getJson('/api/v1/tests')->assertOk()->json('data.0');
        $detail = $this->getJson('/api/v1/tests/'.$test['id'])->assertOk()->json('data');
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test['id']])->assertCreated()->json('data.id');
        foreach ($detail['sections'][0]['question_groups'][0]['questions'] as $index => $question) {
            $this->postJson("/api/v1/attempts/$id/answers", ['question_id' => $question['id'], 'answer_text' => ['B', 'A', 'C'][$index]])->assertOk();
        }
        $this->postJson("/api/v1/attempts/$id/submit")->assertOk()->assertJsonPath('data.sections.0.raw_score', 3);
    }
}
