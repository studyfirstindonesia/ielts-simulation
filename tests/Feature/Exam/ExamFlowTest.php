<?php

namespace Tests\Feature\Exam;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\BuildsQuestionBank;
use Tests\TestCase;

class ExamFlowTest extends TestCase
{
    use BuildsQuestionBank;
    use RefreshDatabase;

    public function test_student_can_complete_mini_test_flow(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();

        // Start
        $start = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertStatus(201);

        $attemptId = $start->json('data.id') ?? $start->json('id');

        // Save answer
        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => 'B',
        ])->assertOk();

        // Submit
        $response = $this->postJson("/api/v1/attempts/{$attemptId}/submit");

        $response->assertOk()
            ->assertJsonPath('data.status', 'graded')
            ->assertJsonPath('data.sections.0.raw_score', 1);

        // Result
        $this->getJson("/api/v1/attempts/{$attemptId}/result")
            ->assertOk()
            ->assertJsonPath('data.status', 'graded');
    }

    public function test_cannot_access_other_user_attempt(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $test = $this->publishedTest();

        $attempt = Attempt::create([
            'user_id' => $user1->id,
            'test_version_id' => $test->id,
            'access_type' => 'free',
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        Sanctum::actingAs($user2);

        $this->getJson("/api/v1/attempts/{$attempt->id}")
            ->assertForbidden();
    }

    public function test_resume_returns_existing_active_attempt(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $test = $this->publishedTest();

        // Start pertama
        $first = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertStatus(201);

        $attemptId = $first->json('data.id') ?? $first->json('id');

        // Start lagi harus resume attempt yang sama.
        $second = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertOk();

        $this->assertEquals(
            $attemptId,
            $second->json('data.id') ?? $second->json('id')
        );

        $this->assertEquals(1, Attempt::where('user_id', $user->id)->count());
    }

    public function test_answer_is_upserted_not_duplicated(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();

        $start = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertStatus(201);

        $attemptId = $start->json('data.id') ?? $start->json('id');

        // Simpan pertama
        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => 'A',
        ])->assertOk();

        // Simpan ulang (update)
        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => 'B',
        ])->assertOk();

        $this->assertEquals(1, Answer::where('attempt_id', $attemptId)->count());
        $this->assertEquals('B', Answer::where('attempt_id', $attemptId)->first()->answer_text);
    }

    public function test_reading_detail_includes_passage_and_options_without_answer_keys(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $test = $this->publishedTest();
        $group = $test->sections->first()->questionGroups->first();

        $this->getJson("/api/v1/tests/{$test->id}")
            ->assertOk()
            ->assertJsonPath('data.sections.0.question_groups.0.passage.content', $group->passage->content)
            ->assertJsonPath('data.sections.0.question_groups.0.questions.0.options.0.key', 'A')
            ->assertJsonMissingPath('data.sections.0.question_groups.0.questions.0.answer_key');

        $this->getJson('/api/v1/tests')
            ->assertOk()
            ->assertJsonPath('data.0.id', $test->id);
    }

    public function test_fill_answer_from_question_bank_is_graded(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $test = $this->completeTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $question->update([
            'type' => 'fill',
            'options' => null,
            'answer_key' => ['answers' => ['London', 'City of London']],
        ]);
        $test->update(['status' => 'published']);

        $attemptId = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])
            ->assertCreated()->json('data.id');

        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => ' city of london ',
        ])->assertOk();

        $this->postJson("/api/v1/attempts/{$attemptId}/submit")
            ->assertOk()
            ->assertJsonPath('data.sections.0.raw_score', 1);
    }

    public function test_exam_time_decreases_and_expired_answers_are_rejected(): void
    {
        $this->travelTo(now()->startOfSecond());
        Sanctum::actingAs(User::factory()->create());
        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $attemptId = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])
            ->assertCreated()->assertJsonPath('data.remaining_seconds', 1200)->json('data.id');

        $this->travel(5)->minutes();
        $this->getJson("/api/v1/attempts/{$attemptId}")
            ->assertOk()->assertJsonPath('data.remaining_seconds', 900);

        $this->travel(16)->minutes();
        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => 'B',
        ])->assertStatus(409);
    }

    public function test_cannot_save_answer_after_submit(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $test = $this->publishedTest();
        $question = $test->sections->first()->questionGroups->first()->questions->first();

        $start = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertStatus(201);

        $attemptId = $start->json('data.id') ?? $start->json('id');

        // Submit dulu
        $this->postJson("/api/v1/attempts/{$attemptId}/submit")->assertOk();

        // Jawaban setelah submit harus ditolak.
        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => 'A',
        ])->assertStatus(409);
    }
}
