<?php

namespace Tests\Feature\Student;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\AttemptSection;
use App\Models\Evaluation;
use App\Models\Question;
use App\Models\QuestionGroup;
use App\Models\TestSection;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttemptReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function makeAttemptWithQuestions(User $student, bool $practice = true): Attempt
    {
        $testVersion = TestVersion::factory()->create([
            'title' => 'IELTS Pembahasan Uji',
            'kind' => $practice ? 'mini' : 'full',
            'access' => $practice ? 'free' : 'paid',
        ]);

        $listening = TestSection::factory()->for($testVersion)->create(['skill' => 'listening', 'order_no' => 1]);
        TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 2]);

        $group = QuestionGroup::factory()->for($listening)->create(['order_no' => 1]);

        $first = Question::factory()->for($group)->create([
            'order_no' => 1,
            'body' => 'Siapa yang berbicara pertama?',
            'answer_key' => ['answer' => 'B'],
            'explanation' => 'Pembicara pertama adalah resepsionis.',
        ]);

        $second = Question::factory()->for($group)->create([
            'order_no' => 2,
            'body' => 'Kapan pertemuan dimulai?',
            'answer_key' => ['answer' => 'Senin'],
            'explanation' => 'Disebutkan pada menit ke-3.',
        ]);

        Question::factory()->for($group)->create(['order_no' => 3, 'body' => 'Soal yang tidak dijawab?']);

        $attempt = Attempt::factory()->for($student)->for($testVersion)->graded(6.0)->create();
        AttemptSection::factory()->for($attempt)->for($listening)->create([
            'status' => 'graded',
            'raw_score' => 1,
            'band_score' => 5.0,
        ]);
        Answer::factory()->for($attempt)->for($first)->create(['answer_text' => 'B', 'is_correct' => true]);
        Answer::factory()->for($attempt)->for($second)->create(['answer_text' => 'Selasa', 'is_correct' => false]);

        return $attempt;
    }

    public function test_student_can_view_review_for_practice_attempt(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeAttemptWithQuestions($student);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}/pembahasan")
            ->assertOk()
            ->assertSee('Siapa yang berbicara pertama?')
            ->assertSee('Pembicara pertama adalah resepsionis.')
            ->assertSee('Jawabanmu:')
            ->assertSee('Selasa')
            ->assertSee('Jawaban benar:')
            ->assertSee('Senin')
            ->assertSee('Benar')
            ->assertSee('Salah')
            ->assertSee('Tidak dijawab')
            ->assertSee('1 benar dari 3 soal');
    }

    public function test_review_only_lists_listening_and_reading_sections(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeAttemptWithQuestions($student);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}/pembahasan")
            ->assertSee('Listening')
            ->assertDontSee('Writing');
    }

    public function test_review_is_forbidden_for_simulation_attempt(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeAttemptWithQuestions($student, practice: false);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}/pembahasan")
            ->assertForbidden()
            ->assertSee('Pembahasan hanya tersedia untuk mode Practice.');
    }

    public function test_review_is_not_found_for_another_students_attempt(): void
    {
        $attempt = $this->makeAttemptWithQuestions(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->get("/riwayat/{$attempt->id}/pembahasan")
            ->assertNotFound();
    }

    public function test_review_is_forbidden_for_unfinished_attempt(): void
    {
        $student = User::factory()->create();
        $attempt = Attempt::factory()
            ->for($student)
            ->for(TestVersion::factory()->practice())
            ->ongoing()
            ->create();

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}/pembahasan")
            ->assertForbidden();
    }

    public function test_result_page_shows_review_link_only_for_practice(): void
    {
        $student = User::factory()->create();
        $practice = $this->makeAttemptWithQuestions($student);
        $simulation = $this->makeAttemptWithQuestions($student, practice: false);

        $this->actingAs($student)
            ->get("/riwayat/{$practice->id}")
            ->assertOk()
            ->assertSee(route('student.attempts.review', $practice), false);

        $this->actingAs($student)
            ->get("/riwayat/{$simulation->id}")
            ->assertOk()
            ->assertDontSee(route('student.attempts.review', $simulation), false)
            ->assertSee('Pembahasan soal hanya tersedia untuk mode Practice.');
    }

    public function test_practice_attempt_shows_ai_evaluation_when_no_human_evaluation(): void
    {
        $student = User::factory()->create();
        $testVersion = TestVersion::factory()->practice()->create();
        $writing = TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 1]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->graded(6.0)->create();
        $section = AttemptSection::factory()->for($attempt)->for($writing)
            ->create(['status' => 'graded', 'band_score' => 6.0]);

        Evaluation::factory()->for($section, 'attemptSection')
            ->create(['source' => 'ai', 'feedback' => 'Perbaiki kalimat pembuka.']);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertOk()
            ->assertSee('Penilaian otomatis (AI)')
            ->assertSee('Feedback AI')
            ->assertSee('Perbaiki kalimat pembuka.');
    }

    public function test_simulation_attempt_hides_ai_evaluation(): void
    {
        $student = User::factory()->create();
        $testVersion = TestVersion::factory()->simulation()->create();
        $writing = TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 1]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->graded(6.0)->create();
        $section = AttemptSection::factory()->for($attempt)->for($writing)
            ->create(['status' => 'graded', 'band_score' => 6.0]);

        Evaluation::factory()->for($section, 'attemptSection')
            ->create(['source' => 'ai', 'feedback' => 'Draf AI tersembunyi']);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertOk()
            ->assertDontSee('Draf AI tersembunyi')
            ->assertDontSee('Penilaian otomatis (AI)');
    }

    public function test_free_access_test_also_uses_ai_review(): void
    {
        $student = User::factory()->create();
        $testVersion = TestVersion::factory()->simulation()->free()->create();
        $writing = TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 1]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->graded(6.0)->create();
        $section = AttemptSection::factory()->for($attempt)->for($writing)
            ->create(['status' => 'graded', 'band_score' => 6.0]);

        Evaluation::factory()->for($section, 'attemptSection')
            ->create(['source' => 'ai', 'feedback' => 'Feedback tes gratis']);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertSee('Feedback tes gratis');
    }

    public function test_human_evaluation_takes_precedence_over_ai_in_practice(): void
    {
        $student = User::factory()->create();
        $testVersion = TestVersion::factory()->practice()->create();
        $writing = TestSection::factory()->for($testVersion)->create(['skill' => 'writing', 'order_no' => 1]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->graded(6.0)->create();
        $section = AttemptSection::factory()->for($attempt)->for($writing)
            ->create(['status' => 'graded', 'band_score' => 6.0]);

        Evaluation::factory()->for($section, 'attemptSection')
            ->create(['source' => 'ai', 'feedback' => 'Komentar AI']);
        Evaluation::factory()->for($section, 'attemptSection')->human()
            ->create(['feedback' => 'Komentar evaluator manusia']);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}")
            ->assertSee('Komentar evaluator manusia')
            ->assertSee('Dinilai evaluator')
            ->assertDontSee('Komentar AI');
    }

    public function test_student_can_open_printable_report(): void
    {
        $student = User::factory()->create(['name' => 'Siswa Laporan']);
        $attempt = $this->makeAttemptWithQuestions($student);

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}/laporan")
            ->assertOk()
            ->assertSee('Laporan Hasil Tes')
            ->assertSee('Siswa Laporan')
            ->assertSee($student->email)
            ->assertSee('IELTS Pembahasan Uji')
            ->assertSee('Overall Band Score')
            ->assertSee('Pembahasan soal')
            ->assertSee('Siapa yang berbicara pertama?')
            ->assertSee('Jawaban benar')
            ->assertSee('Pembicara pertama adalah resepsionis.')
            ->assertSee('Cetak / simpan sebagai PDF');
    }

    public function test_report_prints_from_the_result_page_without_opening_a_new_tab(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeAttemptWithQuestions($student);

        $this->actingAs($student)
            ->get(route('student.attempts.show', $attempt))
            ->assertOk()
            ->assertSee(route('student.attempts.report', $attempt), false)
            ->assertSee('data-print-report', false)
            ->assertDontSee('target="_blank"', false)
            ->assertSee('printWindow.print()', false);

        $this->actingAs($student)
            ->get(route('student.attempts.report', $attempt))
            ->assertOk()
            ->assertSee('data-printable-report', false);
    }

    public function test_simulation_report_does_not_include_practice_question_explanations(): void
    {
        $student = User::factory()->create();
        $attempt = $this->makeAttemptWithQuestions($student, practice: false);

        $this->actingAs($student)
            ->get(route('student.attempts.report', $attempt))
            ->assertOk()
            ->assertDontSee('Pembahasan soal')
            ->assertDontSee('Pembicara pertama adalah resepsionis.');
    }

    public function test_report_displays_pending_evaluator_status_for_writing(): void
    {
        $student = User::factory()->create();
        $testVersion = TestVersion::factory()->simulation()->create();
        $writing = TestSection::factory()->for($testVersion)->create([
            'skill' => 'writing',
            'order_no' => 1,
        ]);
        $attempt = Attempt::factory()->for($student)->for($testVersion)->create([
            'status' => 'submitted',
            'overall_band' => null,
        ]);
        AttemptSection::factory()->for($attempt)->for($writing)->create([
            'status' => 'submitted',
            'band_score' => null,
        ]);

        $this->actingAs($student)
            ->get(route('student.attempts.report', $attempt))
            ->assertOk()
            ->assertSee('Menunggu evaluator')
            ->assertSee('Jawabanmu sudah diterima dan sedang dinilai evaluator.')
            ->assertSee('Menunggu semua skill selesai dinilai.');
    }

    public function test_report_is_not_found_for_another_students_attempt(): void
    {
        $attempt = $this->makeAttemptWithQuestions(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->get("/riwayat/{$attempt->id}/laporan")
            ->assertNotFound();
    }

    public function test_report_for_unfinished_attempt_redirects_to_dashboard(): void
    {
        $student = User::factory()->create();
        $attempt = Attempt::factory()->for($student)->ongoing()->create();

        $this->actingAs($student)
            ->get("/riwayat/{$attempt->id}/laporan")
            ->assertRedirect(route('student.dashboard'));
    }
}
