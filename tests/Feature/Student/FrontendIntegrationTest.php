<?php

namespace Tests\Feature\Student;

use App\Models\Package;
use App\Models\TestVersion;
use App\Models\User;
use App\Notifications\PasswordResetCode;
use Database\Seeders\ReadingMiniTestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FrontendIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_and_student_login_lead_to_dashboard_and_demo_can_be_completed_via_api(): void
    {
        $this->withoutVite();
        config(['services.whatsapp.admin_number' => '08123456789']);
        $this->seed(ReadingMiniTestSeeder::class);
        Package::factory()->create(['name' => 'Paket Reading aktif', 'price' => 50000]);
        Package::factory()->inactive()->create(['name' => 'Paket tersembunyi']);
        $student = User::factory()->create(['password' => 'Password123456']);
        $credentials = ['email' => $student->email, 'password' => 'Password123456'];
        $test = TestVersion::query()->sole();

        $this->get('/')->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('student.packages.index').'"', false)
            ->assertSee('href="'.route('student.dashboard', ['mode' => 'practice']).'#mulai-ujian"', false)
            ->assertSee('Paket Reading aktif')->assertSee('Rp 50.000')->assertDontSee('Paket tersembunyi')
            ->assertSee('href="https://wa.me/628123456789"', false);
        $this->get('/dashboard?mode=practice')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun Anda');
        $this->post('/login', $credentials)->assertRedirect('/dashboard?mode=practice');
        $this->get('/dashboard?mode=practice')->assertOk()->assertSee($test->title);

        $token = $this->postJson('/api/v1/auth/login', $credentials)->assertOk()->json('data.token');
        $this->withToken($token);
        $id = $this->postJson('/api/v1/attempts', ['test_version_id' => $test->id])
            ->assertCreated()->json('data.id');
        $question = $test->sections->first()->questionGroups->first()->questions->first();
        $this->postJson("/api/v1/attempts/{$id}/answers", ['question_id' => $question->id, 'answer_text' => 'B'])
            ->assertOk();
        $this->postJson("/api/v1/attempts/{$id}/submit")->assertOk()->assertJsonPath('data.sections.0.raw_score', 1);
        $notification = $student->unreadNotifications()->sole();
        $this->get('/dashboard?mode=practice')->assertOk()->assertSee('Hasil ujian sudah dinilai');
        $this->post(route('student.notifications.open', $notification->id))->assertRedirect("/riwayat/{$id}");
        $this->assertNotNull($notification->fresh()->read_at);
        $this->get("/riwayat/{$id}")->assertOk()->assertSee('Skor mentah');
    }

    public function test_student_can_recover_password_through_web_forms(): void
    {
        Notification::fake();
        $student = User::factory()->create(['password' => 'Password123456']);
        $this->get('/forgot-password')->assertOk()->assertSee('Kirim Kode Verifikasi');
        $this->post('/forgot-password', ['email' => $student->email])->assertRedirect(route('password.code'));
        $this->get(route('password.code'))->assertOk()->assertSee('Masukkan Kode Verifikasi');
        $code = Notification::sent($student, PasswordResetCode::class)->sole()->code;

        $this->from(route('password.code'))->post(route('password.verify'), ['digits' => ['x']])
            ->assertSessionHasErrors('code')->assertSessionMissing('_old_input.digits');
        $this->post(route('password.verify'), ['digits' => str_split($code)])->assertRedirect(route('password.reset.form'));
        $this->get(route('password.reset.form'))->assertOk()->assertSee('Buat Password Baru');
        $this->post(route('password.update'), [
            'password' => 'NewPassword123456', 'password_confirmation' => 'NewPassword123456',
        ])->assertRedirect(route('login'))->assertSessionMissing('password_recovery');
        $this->post('/login', ['email' => $student->email, 'password' => 'NewPassword123456'])
            ->assertRedirect('/dashboard');
    }
}
