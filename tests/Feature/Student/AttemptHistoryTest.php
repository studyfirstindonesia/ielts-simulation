<?php

namespace Tests\Feature\Student;

use App\Models\Attempt;
use App\Models\AttemptSection;
use App\Models\Evaluation;
use App\Models\TestSection;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AttemptHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function makeGradedAttempt(User $student): Attempt
    {
        $testVersion = TestVersion::factory()->create(['title' => 'IELTS Hasil Uji']);
        $listening = TestSection::factory()->for($testVersion)->create(['skill' => 'listening', 'order_no' => 1]);
        $writing = TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 2]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->graded(6.5)->create();

        AttemptSection::factory()->for($attempt)->for($listening)->create([
            'status' => 'graded',
            'raw_score' => 32,
            'band_score' => 7.5,
        ]);

        $writingSection = AttemptSection::factory()->for($attempt)->for($writing)->create([
            'status' => 'graded',
            'band_score' => 6.0,
        ]);

        Evaluation::factory()
            ->for($writingSection, 'attemptSection')
            ->human()
            ->create(['feedback' => 'Struktur paragraf sudah baik.']);

        return $attempt;
    }

    public function test_guest_and_staff_cannot_open_history(): void
    {
        $this->get('/riwayat')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/riwayat')
            ->assertForbidden();
    }

    public function test_index_lists_only_own_attempts(): void
    {
        $student = User::factory()->create();

        Attempt::factory()->for($student)
            ->for(TestVersion::factory()->state(['title' => 'Tes Milikku']))
            ->graded()->create();

        Attempt::factory()->for(User::factory()->create())
            ->for(TestVersion::factory()->state(['title' => 'Tes Orang Lain']))
            ->graded()->create();

        $this->actingAs($student)
            ->get('/riwayat')
            ->assertOk()
            ->assertSee('Tes Milikku')
            ->assertDontSee('Tes Orang Lain');
    }

    public function test_index_can_be_filtered_by_status(): void
    {
        $student = User::factory()->create();

        Attempt::factory()->for($student)
            ->for(TestVersion::factory()->state(['title' => 'Tes Selesai']))
            ->graded()->create();

        Attempt::factory()->for($student)
            ->for(TestVersion::factory()->state(['title' => 'Tes Berjalan']))
            ->ongoing()->create();

        $this->actingAs($student)
            ->get('/riwayat?status=graded')
            ->assertOk()
            ->assertSee('Tes Selesai')
            ->assertDontSee('Tes Berjalan');
    }

    public function test_unknown_status_filter_is_ignored(): void
    {
        $student = User::factory()->create();

        Attempt::factory()->for($student)
            ->for(TestVersion::factory()->state(['title' => 'Tes Selesai']))
            ->graded()->create();

        $this->actingAs($student)
            ->get('/riwayat?status=bukan-status')
            ->assertOk()
            ->assertSee('Tes Selesai');
    }

    public function test_index_is_paginated(): void
    {
        $student = User::factory()->create();
        Attempt::factory()->count(11)->for($student)->graded()->create();

        $this->actingAs($student)
            ->get('/riwayat')
            ->assertViewHas('attempts', fn ($attempts) => $attempts->count() === 10 && $attempts->total() === 11);

        $this->actingAs($student)
            ->get('/riwayat?page=2')
            ->assertViewHas('attempts', fn ($attempts) => $attempts->count() === 1);
    }

    public function test_index_does_not_run_n_plus_one_queries(): void
    {
        $student = User::factory()->create();
        Attempt::factory()->count(8)->for($student)->graded()->create();

        DB::enableQueryLog();

        $this->actingAs($student)->get('/riwayat')->assertOk();

        $this->assertLessThanOrEqual(5, count(DB::getQueryLog()));
    }

    public function test_student_can_view_own_graded_attempt(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeGradedAttempt($student);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertOk()
            ->assertSee('IELTS Hasil Uji')
            ->assertSee('6.5')
            ->assertSee('7.5')
            ->assertSee('Listening')
            ->assertSee('Skor mentah')
            ->assertSee('32')
            ->assertSee('Writing')
            ->assertSee('Task Achievement / Response')
            ->assertSee('Struktur paragraf sudah baik.');
    }

    public function test_sections_are_ordered_by_test_section_order(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeGradedAttempt($student);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertSeeInOrder(['Listening', 'Writing']);
    }

    public function test_student_cannot_view_another_students_attempt(): void
    {
        $owner = User::factory()->create();
        $attempt = $this->makeGradedAttempt($owner);

        $this->actingAs(User::factory()->create())
            ->get("/riwayat/{$attempt->id}")
            ->assertNotFound();
    }

    public function test_unfinished_attempt_redirects_to_dashboard(): void
    {
        $student = User::factory()->create();
        $attempt = Attempt::factory()->for($student)->ongoing()->create();

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('status');
    }

    public function test_writing_waiting_for_evaluator_shows_message_and_hides_ai_draft(): void
    {
        $student = User::factory()->create();
        $testVersion = TestVersion::factory()->simulation()->create();
        $writing = TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 1]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->create(['status' => 'submitted']);
        $section = AttemptSection::factory()->for($attempt)->for($writing)->create(['status' => 'submitted']);

        Evaluation::factory()
            ->for($section, 'attemptSection')
            ->create(['source' => 'ai', 'feedback' => 'Draf AI rahasia']);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertOk()
            ->assertSee('Menunggu evaluator')
            ->assertSee('sedang dinilai evaluator')
            ->assertSee('Overall band akan muncul')
            ->assertDontSee('Draf AI rahasia');
    }

    public function test_evaluator_feedback_is_escaped(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeGradedAttempt($student);

        Evaluation::query()->update(['feedback' => '<script>alert(1)</script>']);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_dashboard_recent_results_link_to_attempt_detail(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeGradedAttempt($student);

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertSee(route('student.attempts.show', $attempt), false);
    }
}
