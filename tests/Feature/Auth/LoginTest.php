<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun Anda');
    }

    public function test_admin_created_user_can_login_and_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create([
            'email'    => 'siswa@studyfirst.id',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->post('/login', [
            'email'    => 'siswa@studyfirst.id',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_email_is_case_insensitive_on_login(): void
    {
        User::factory()->create([
            'email'    => 'siswa@studyfirst.id',
            'password' => Hash::make('Password123'),
        ]);

        $this->post('/login', [
            'email'    => 'SISWA@STUDYFIRST.ID',
            'password' => 'Password123',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_wrong_password_shows_error(): void
    {
        User::factory()->create([
            'email'    => 'siswa@studyfirst.id',
            'password' => Hash::make('Password123'),
        ]);

        $this->from('/login')->post('/login', [
            'email'    => 'siswa@studyfirst.id',
            'password' => 'salah',
        ])->assertRedirect('/login')
          ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_unknown_email_shows_error(): void
    {
        $this->from('/login')->post('/login', [
            'email'    => 'tidakada@studyfirst.id',
            'password' => 'apapun123',
        ])->assertRedirect('/login')
          ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_validation_errors_for_empty_fields(): void
    {
        $this->from('/login')->post('/login', ['email' => '', 'password' => ''])
             ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_dashboard_cannot_be_accessed_without_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_access_login_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email'    => 'siswa@studyfirst.id',
            'password' => Hash::make('Password123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email'    => 'siswa@studyfirst.id',
                'password' => 'salah',
            ]);
        }

        $this->from('/login')->post('/login', [
            'email'    => 'siswa@studyfirst.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        // Even with correct password, must be throttled
        $this->from('/login')->post('/login', [
            'email'    => 'siswa@studyfirst.id',
            'password' => 'Password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}