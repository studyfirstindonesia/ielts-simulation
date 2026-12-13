<?php

namespace Tests\Feature\Exam;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\QuestionGroup;
use App\Models\TestSection;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExamFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_complete_mini_test_flow(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $test = TestVersion::create([
            'title' => 'Mini Reading 01',
            'kind' => 'mini',
            'access' => 'free',
            'status' => 'published',
        ]);

        $section = TestSection::create([
            'test_version_id' => $test->id,
            'skill' => 'reading',
            'order_no' => 1,
            'duration_min' => 20,
        ]);

        $group = QuestionGroup::create([
            'test_section_id' => $section->id,
            'instruction' => 'Read the text',
            'order_no' => 1,
        ]);

        $question = Question::create([
            'question_group_id' => $group->id,
            'type' => 'mcq',
            'body' => 'What is the main idea?',
            'answer_key' => ['B'],
            'order_no' => 1,
        ]);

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
         ->assertJsonPath('data.status', 'graded');

        // Result
        $this->getJson("/api/v1/attempts/{$attemptId}/result")
        ->assertOk()
        ->assertJsonPath('data.status', 'graded');
        }

    public function test_cannot_access_other_user_attempt(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $test = TestVersion::create([
            'title' => 'Mini Reading',
            'kind' => 'mini',
            'access' => 'free',
            'status' => 'published',
        ]);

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

        $test = TestVersion::create([
            'title' => 'Mini Reading Resume',
            'kind' => 'mini',
            'access' => 'free',
            'status' => 'published',
        ]);

        TestSection::create([
            'test_version_id' => $test->id,
            'skill' => 'reading',
            'order_no' => 1,
            'duration_min' => 20,
        ]);

        // Start pertama
        $first = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertStatus(201);

        $attemptId = $first->json('data.id') ?? $first->json('id');

        // Start lagi → harus resume (bukan create baru)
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

        $test = TestVersion::create([
            'title' => 'Mini Reading Upsert',
            'kind' => 'mini',
            'access' => 'free',
            'status' => 'published',
        ]);

        $section = TestSection::create([
            'test_version_id' => $test->id,
            'skill' => 'reading',
            'order_no' => 1,
            'duration_min' => 20,
        ]);

        $group = QuestionGroup::create([
            'test_section_id' => $section->id,
            'instruction' => null,
            'order_no' => 1,
        ]);

        $question = Question::create([
            'question_group_id' => $group->id,
            'type' => 'mcq',
            'body' => 'Sample question?',
            'answer_key' => ['A'],
            'order_no' => 1,
        ]);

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

    public function test_cannot_save_answer_after_submit(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $test = TestVersion::create([
            'title' => 'Mini Reading Locked',
            'kind' => 'mini',
            'access' => 'free',
            'status' => 'published',
        ]);

        $section = TestSection::create([
            'test_version_id' => $test->id,
            'skill' => 'reading',
            'order_no' => 1,
            'duration_min' => 20,
        ]);

        $group = QuestionGroup::create([
            'test_section_id' => $section->id,
            'instruction' => null,
            'order_no' => 1,
        ]);

        $question = Question::create([
            'question_group_id' => $group->id,
            'type' => 'mcq',
            'body' => 'Question?',
            'answer_key' => ['A'],
            'order_no' => 1,
        ]);

        $start = $this->postJson('/api/v1/attempts', [
            'test_version_id' => $test->id,
        ])->assertStatus(201);

        $attemptId = $start->json('data.id') ?? $start->json('id');

        // Submit dulu
        $this->postJson("/api/v1/attempts/{$attemptId}/submit")->assertOk();

        // Coba simpan jawaban setelah submit → harus gagal
        $this->postJson("/api/v1/attempts/{$attemptId}/answers", [
            'question_id' => $question->id,
            'answer_text' => 'A',
        ])->assertStatus(409);
    }
}