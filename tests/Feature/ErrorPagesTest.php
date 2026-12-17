<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_unknown_url_renders_indonesian_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_forbidden_page_is_rendered_for_student_opening_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses ditolak');
    }

    public function test_404_page_does_not_leak_internal_details(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/riwayat/999999')
            ->assertNotFound()
            ->assertDontSee('No query results')
            ->assertDontSee('App\\Models');
    }
}
