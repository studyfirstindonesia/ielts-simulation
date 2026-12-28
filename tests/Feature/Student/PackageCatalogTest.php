<?php

namespace Tests\Feature\Student;

use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guest_and_staff_cannot_open_catalog(): void
    {
        $this->get('/paket')->assertRedirect('/login');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/paket')
            ->assertForbidden();
    }

    public function test_catalog_shows_three_static_package_types_independent_of_database(): void
    {
        Package::factory()->create(['name' => 'Paket dari Database']);

        $this->actingAs(User::factory()->create())
            ->get('/paket')
            ->assertOk()
            ->assertSeeInOrder(['Practice Starter Pack', 'Complete Mastery Bundle', 'Simulation Pro Pack'])
            ->assertSee('RP 75.000')
            ->assertSee('RP 165.000')
            ->assertSee('RP 125.000')
            ->assertDontSee('Paket dari Database');
    }

    public function test_whatsapp_link_asks_for_price_and_details_for_selected_package(): void
    {
        config(['services.whatsapp.admin_number' => '6281234567890']);
        $student = User::factory()->create(['name' => 'Budi Santoso']);

        $this->actingAs($student)
            ->get('/paket')
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee(rawurlencode($student->email), false)
            ->assertSee(rawurlencode('Complete Mastery Bundle'), false)
            ->assertSee('Beli Paket');
    }

    public function test_whatsapp_number_is_normalized(): void
    {
        config(['services.whatsapp.admin_number' => '0812-3456-7890']);

        Package::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get('/paket')
            ->assertSee('https://wa.me/6281234567890?text=', false);
    }

    public function test_catalog_shows_notice_when_number_is_not_configured(): void
    {
        config(['services.whatsapp.admin_number' => null]);

        Package::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get('/paket')
            ->assertOk()
            ->assertSee('Nomor WhatsApp admin belum diatur')
            ->assertDontSee('wa.me', false);
    }

    public function test_catalog_is_available_for_student_who_already_has_a_package(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/paket')
            ->assertOk();
    }
}