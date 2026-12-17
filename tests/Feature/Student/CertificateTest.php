<?php

namespace Tests\Feature\Student;

use App\Models\Attempt;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake();
    }

    private function makeCertificateFor(User $student, string $serial = 'IELTS-2026-000001'): Certificate
    {
        $attempt = Attempt::factory()->for($student)->graded(7.0)->create();

        $certificate = Certificate::factory()->for($attempt)->create(['serial_no' => $serial]);
        Storage::put($certificate->pdf_path, '%PDF-1.4 fake pdf');

        return $certificate;
    }

    public function test_guest_and_staff_cannot_open_certificates(): void
    {
        $this->get('/sertifikat')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/sertifikat')
            ->assertForbidden();
    }

    public function test_index_lists_only_own_certificates(): void
    {
        $student = User::factory()->create();
        $this->makeCertificateFor($student, 'IELTS-2026-000001');
        $this->makeCertificateFor(User::factory()->create(), 'IELTS-2026-000002');

        $this->actingAs($student)
            ->get('/sertifikat')
            ->assertOk()
            ->assertSee('IELTS-2026-000001')
            ->assertDontSee('IELTS-2026-000002');
    }

    public function test_index_shows_empty_state(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/sertifikat')
            ->assertOk()
            ->assertSee('Belum ada sertifikat');
    }

    public function test_revoked_certificate_is_listed_without_download_link(): void
    {
        $student = User::factory()->create();
        $certificate = $this->makeCertificateFor($student);
        $certificate->update(['revoked_at' => now()]);

        $this->actingAs($student)
            ->get('/sertifikat')
            ->assertOk()
            ->assertSee('Dicabut')
            ->assertDontSee(route('student.certificates.download', $certificate), false);
    }

    public function test_student_can_download_own_certificate(): void
    {
        $student = User::factory()->create();
        $certificate = $this->makeCertificateFor($student);

        $this->actingAs($student)
            ->get(route('student.certificates.download', $certificate))
            ->assertOk()
            ->assertDownload('sertifikat-ielts-ielts-2026-000001.pdf')
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_student_cannot_download_another_students_certificate(): void
    {
        $certificate = $this->makeCertificateFor(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->get(route('student.certificates.download', $certificate))
            ->assertNotFound();
    }

    public function test_revoked_certificate_cannot_be_downloaded(): void
    {
        $student = User::factory()->create();
        $certificate = $this->makeCertificateFor($student);
        $certificate->update(['revoked_at' => now()]);

        $this->actingAs($student)
            ->get(route('student.certificates.download', $certificate))
            ->assertForbidden();
    }

    public function test_missing_pdf_file_redirects_with_error_and_logs(): void
    {
        Log::spy();

        $student = User::factory()->create();
        $certificate = $this->makeCertificateFor($student);
        Storage::delete($certificate->pdf_path);

        $this->actingAs($student)
            ->get(route('student.certificates.download', $certificate))
            ->assertRedirect(route('student.certificates.index'))
            ->assertSessionHas('error');

        Log::shouldHaveReceived('error')->once();
    }

    public function test_guest_cannot_download(): void
    {
        $certificate = $this->makeCertificateFor(User::factory()->create());

        $this->get(route('student.certificates.download', $certificate))
            ->assertRedirect('/login');
    }

    public function test_attempt_detail_shows_download_link_only_for_valid_certificate(): void
    {
        $student = User::factory()->create();

        $valid = $this->makeCertificateFor($student, 'IELTS-2026-000010');
        $revoked = $this->makeCertificateFor($student, 'IELTS-2026-000011');
        $revoked->update(['revoked_at' => now()]);

        $this->actingAs($student)
            ->get(route('student.attempts.show', $valid->attempt_id))
            ->assertOk()
            ->assertSee(route('student.certificates.download', $valid), false);

        $this->actingAs($student)
            ->get(route('student.attempts.show', $revoked->attempt_id))
            ->assertOk()
            ->assertDontSee(route('student.certificates.download', $revoked), false);
    }

    public function test_download_is_rate_limited(): void
    {
        $student = User::factory()->create();
        $certificate = $this->makeCertificateFor($student);

        foreach (range(1, 20) as $attempt) {
            $this->actingAs($student)->get(route('student.certificates.download', $certificate));
        }

        $this->actingAs($student)
            ->get(route('student.certificates.download', $certificate))
            ->assertTooManyRequests();
    }
}
