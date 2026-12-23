<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginExpiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_dashboard_session_expires_exactly_one_hour_after_login(): void
    {
        $this->freezeSecond();
        config(['session.lifetime' => 120]);
        User::factory()->create(['email' => 'student@example.com', 'password' => 'Password123456']);
        $this->post('/login', ['email' => 'student@example.com', 'password' => 'Password123456'])
            ->assertRedirect('/dashboard');
        $startedAt = session('auth.login_started_at');

        $this->travel(3599)->seconds();
        $this->get('/dashboard')->assertOk();
        $this->assertSame($startedAt, session('auth.login_started_at'));

        $this->travel(1)->seconds();
        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest('web');
        $this->get('/dashboard')->assertRedirect('/login');

        $this->post('/login', ['email' => 'student@example.com', 'password' => 'Password123456'])
            ->assertRedirect('/dashboard');
        $this->assertSame(now()->timestamp, session('auth.login_started_at'));
        $this->get('/dashboard')->assertOk();
    }

    public function test_remember_checkbox_does_not_issue_a_persistent_authentication_cookie(): void
    {
        User::factory()->create(['email' => 'student@example.com', 'password' => 'Password123456']);
        $this->post('/login', [
            'email' => 'student@example.com', 'password' => 'Password123456', 'remember' => 'on',
        ])->assertRedirect('/dashboard')->assertCookieMissing(Auth::guard('web')->getRecallerName());
        $this->assertAuthenticated('web');
    }

    public function test_expired_dashboard_session_returns_unauthorized_for_json_requests(): void
    {
        $this->freezeSecond();
        User::factory()->create(['email' => 'student@example.com', 'password' => 'Password123456']);
        $this->post('/login', ['email' => 'student@example.com', 'password' => 'Password123456']);
        $this->travel(60)->minutes();
        $this->getJson('/dashboard')->assertUnauthorized();
        $this->assertGuest('web');
    }
}
