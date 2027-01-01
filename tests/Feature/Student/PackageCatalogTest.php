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

    public function test_catalog_lists_only_active_packages_ordered_by_price(): void
    {
        Package::factory()->create(['name' => 'Paket Mahal', 'price' => 250000]);
        Package::factory()->create(['name' => 'Paket Murah', 'price' => 50000]);
        Package::factory()->inactive()->create(['name' => 'Paket Nonaktif']);

        $this->actingAs(User::factory()->create())
            ->get('/paket')
            ->assertOk()
            ->assertSeeInOrder(['Paket Murah', 'Paket Mahal'])
            ->assertDontSee('Paket Nonaktif')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 250.000');
    }

    public function test_catalog_shows_attempts_and_validity(): void
    {
        Package::factory()->create(['max_attempts' => 5, 'active_days' => 45]);

        $this->actingAs(User::factory()->create())
            ->get('/paket')
            ->assertSee('5 kali percobaan tes')
            ->assertSee('Berlaku 45 hari');
    }

    public function test_whatsapp_link_contains_admin_number_and_buyer_details(): void
    {
        config(['services.whatsapp.admin_number' => '6281234567890']);

        $student = User::factory()->create(['name' => 'Budi Santoso']);
        Package::factory()->create(['name' => 'Paket Hemat', 'price' => 150000]);

        $this->actingAs($student)
            ->get('/paket')
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee(rawurlencode($student->email), false)
            ->assertSee(rawurlencode('Paket Hemat'), false)
            ->assertSee('Beli via WhatsApp');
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
