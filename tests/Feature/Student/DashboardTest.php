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

    private function makePublishedTestVersion(string $title, string $access = 'paid', string $kind = 'full'): TestVersion
    {
        $testVersion = TestVersion::factory()->create(['title' => $title, 'access' => $access, 'kind' => $kind]);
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

    public function test_recent_results_show_all_finished_attempts_only(): void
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
            ->assertViewHas('recentAttempts', fn ($attempts) => $attempts->count() === 4)
            ->assertDontSee('Lihat semua')
            ->assertSee('6,5')
            ->assertSee('Selesai');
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

    public function test_score_card_shows_empty_state_without_graded_attempts(): void
    {
        $student = User::factory()->create();
        Attempt::factory()->for($student)->ongoing()->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('scoreSummary', fn (array $summary) => $summary['count'] === 0)
            ->assertSee('Belum ada data skor');
    }

    public function test_score_summary_and_chart_use_graded_attempts_in_chronological_order(): void
    {
        $student = User::factory()->create();

        foreach ([6.0, 6.5, 7.0] as $index => $band) {
            Attempt::factory()->for($student)->graded($band)
                ->create(['finished_at' => now()->subDays(10 - $index)]);
        }

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('scoreSummary', fn (array $summary) => $summary['count'] === 3
                && $summary['best'] === 7.0
                && $summary['latest'] === 7.0
                && $summary['delta'] === 0.5
                && abs($summary['average'] - 6.5) < 0.001)
            ->assertViewHas('chartPoints', fn (array $points) => count($points) === 3
                && $points[0]['band'] === 6.0
                && $points[2]['band'] === 7.0)
            ->assertSee('Perkembangan skor');
    }

    public function test_score_summary_ignores_other_students_and_ungraded_attempts(): void
    {
        $student = User::factory()->create();

        Attempt::factory()->for($student)->graded(6.0)->create();
        Attempt::factory()->for($student)->create(['status' => 'submitted', 'overall_band' => null]);
        Attempt::factory()->for(User::factory()->create())->graded(9.0)->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertViewHas('scoreSummary', fn (array $summary) => $summary['count'] === 1 && $summary['best'] === 6.0);
    }

    public function test_chart_shows_all_points_and_supports_monthly_filter(): void
    {
        $student = User::factory()->create();

        Attempt::factory()->for($student)->graded(6.0)
            ->create(['finished_at' => now()->startOfMonth()->subMonths(1)->addDays(2)]);

        foreach (range(1, 11) as $index) {
            Attempt::factory()->for($student)->graded(6.5)
                ->create(['finished_at' => now()->startOfMonth()->addDays($index - 1)]);
        }

        $currentMonth = now()->format('Y-m');

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('chartPoints', fn (array $points) => count($points) === 12)
            ->assertViewHas('scoreSummary', fn (array $summary) => $summary['count'] === 12);

        $this->actingAs($student)
            ->get('/dashboard?chart_month=' . $currentMonth)
            ->assertOk()
            ->assertViewHas('selectedChartMonth', $currentMonth)
            ->assertViewHas('chartPoints', fn (array $points) => count($points) === 11);
    }

    public function test_dashboard_defaults_to_simulation_mode(): void
    {
        $this->makePublishedTestVersion('IELTS Simulasi A', kind: 'full');
        $this->makePublishedTestVersion('IELTS Latihan B', kind: 'mini');

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('mode', 'simulation')
            ->assertSee('IELTS Simulasi A')
            ->assertDontSee('IELTS Latihan B');
    }

    public function test_dashboard_can_switch_to_practice_mode(): void
    {
        $this->makePublishedTestVersion('IELTS Simulasi A', kind: 'full');
        $this->makePublishedTestVersion('IELTS Latihan B', kind: 'mini');

        $this->actingAs(User::factory()->create())
            ->get('/dashboard?mode=practice')
            ->assertOk()
            ->assertViewHas('mode', 'practice')
            ->assertSee('IELTS Latihan B')
            ->assertDontSee('IELTS Simulasi A');
    }

    public function test_unknown_mode_falls_back_to_simulation(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard?mode=ngawur')
            ->assertOk()
            ->assertViewHas('mode', 'simulation');
    }
}
