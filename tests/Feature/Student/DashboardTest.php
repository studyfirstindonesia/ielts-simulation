<?php

namespace Tests\Feature\Student;

use App\Models\Attempt;
use App\Models\Package;
use App\Models\TestVersion;
use App\Models\User;
use App\Models\UserPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function makePublishedTestVersion(string $title, string $access = 'paid'): TestVersion
    {
        $testVersion = TestVersion::factory()->create(['title' => $title, 'access' => $access]);
        DB::table('test_versions')->where('id', $testVersion->id)->update(['status' => 'published']);

        return $testVersion->refresh();
    }

    public function test_student_without_package_sees_redeem_prompt(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('packageState', 'none')
            ->assertSee('Kamu belum punya paket')
            ->assertSee('Kamu belum punya paket');
    }

    public function test_student_with_only_expired_package_is_marked_expired(): void
    {
        $student = User::factory()->create();
        UserPackage::factory()->for($student)->expired()->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('packageState', 'expired')
            ->assertSee('Paket kamu sudah berakhir');
    }

    public function test_student_with_exhausted_package_is_marked_exhausted(): void
    {
        $student = User::factory()->create();
        UserPackage::factory()->for($student)->withoutAttemptsLeft()->create();
        $this->makePublishedTestVersion('IELTS Tes Uji');

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('packageState', 'exhausted')
            ->assertSee('Percobaan habis')
            ->assertSee('Perlu paket aktif');
    }

    public function test_student_with_active_packages_sees_total_attempts_sorted_by_expiry(): void
    {
        $student = User::factory()->create();

        UserPackage::factory()->for($student)
            ->for(Package::factory()->state(['name' => 'Paket Jauh']))
            ->create(['attempts_left' => 3, 'expires_at' => now()->addDays(20)]);

        UserPackage::factory()->for($student)
            ->for(Package::factory()->state(['name' => 'Paket Dekat']))
            ->create(['attempts_left' => 2, 'expires_at' => now()->addDays(5)]);

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('packageState', 'active')
            ->assertViewHas('totalAttemptsLeft', 5)
            ->assertSeeInOrder(['Paket Dekat', 'Paket Jauh']);
    }

    public function test_dashboard_does_not_show_other_students_packages(): void
    {
        UserPackage::factory()->for(User::factory()->create())->create();

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertViewHas('packageState', 'none');
    }

    public function test_only_published_paid_test_versions_are_listed(): void
    {
        $this->makePublishedTestVersion('IELTS Tersedia A');
        TestVersion::factory()->draft()->create(['title' => 'IELTS Draft X']);
        TestVersion::factory()->retired()->create(['title' => 'IELTS Pensiun Y']);
        $this->makePublishedTestVersion('IELTS Gratis Z', 'free');

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('IELTS Tersedia A')
            ->assertDontSee('IELTS Draft X')
            ->assertDontSee('IELTS Pensiun Y')
            ->assertDontSee('IELTS Gratis Z');
    }

    public function test_start_button_is_coming_soon_when_exam_route_does_not_exist(): void
    {
        $student = User::factory()->create();
        UserPackage::factory()->for($student)->create();
        $this->makePublishedTestVersion('IELTS Tes Uji');

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('packageState', 'active')
            ->assertSee('Segera hadir');
    }

    public function test_ongoing_attempt_banner_is_shown_and_blocks_new_start(): void
    {
        $student = User::factory()->create();
        UserPackage::factory()->for($student)->create();
        $this->makePublishedTestVersion('IELTS Tes Uji');
        Attempt::factory()->for($student)->ongoing()->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('ongoingAttempt', fn ($attempt) => $attempt !== null)
            ->assertSee('Kamu punya tes yang belum selesai')
            ->assertSee('Selesaikan tes berjalan');
    }

    public function test_recent_results_show_latest_three_finished_attempts_only(): void
    {
        $student = User::factory()->create();

        foreach (['Hasil A', 'Hasil B', 'Hasil C', 'Hasil D'] as $index => $title) {
            Attempt::factory()
                ->for($student)
                ->for(TestVersion::factory()->state(['title' => $title]))
                ->graded(6.5)
                ->create(['finished_at' => now()->subDays(10 - $index)]);
        }

        Attempt::factory()->for($student)->ongoing()->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('recentAttempts', fn ($attempts) => $attempts->count() === 3)
            ->assertSee('Hasil D')
            ->assertSee('Hasil C')
            ->assertSee('Hasil B')
            ->assertDontSee('Hasil A')
            ->assertSee('6.5')
            ->assertSee('Selesai dinilai');
    }

    public function test_dashboard_does_not_run_n_plus_one_queries(): void
    {
        $student = User::factory()->create();
        UserPackage::factory()->count(3)->for($student)->create();
        TestVersion::factory()->count(5)->create();
        Attempt::factory()->count(3)->for($student)->graded()->create();

        DB::enableQueryLog();

        $this->actingAs($student)->get('/dashboard')->assertOk();

        $this->assertLessThanOrEqual(12, count(DB::getQueryLog()));
    }
}
