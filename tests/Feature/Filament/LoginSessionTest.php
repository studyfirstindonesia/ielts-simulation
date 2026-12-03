<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LoginSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_login_expires_after_one_hour_even_when_active(): void
    {
        $this->freezeSecond();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $user = User::factory()->superAdmin()->create(['password' => 'Secret123456']);

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'Secret123456'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($user, 'web');
        $startedAt = session('auth.login_started_at');
        $this->assertSame(now()->timestamp, $startedAt);

        $this->travel(59)->minutes();
        $this->get('/admin')->assertOk();
        $this->assertSame($startedAt, session('auth.login_started_at'));

        $this->travel(1)->minutes();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest('web');
    }

    public function test_panel_login_does_not_allow_remember_me_to_extend_login(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $user = User::factory()->superAdmin()->create(['password' => 'Secret123456']);
        $originalRememberToken = $user->remember_token;

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'Secret123456'])
            ->set('data.remember', true)
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertSame($originalRememberToken, $user->refresh()->remember_token);
    }

    public function test_panel_login_rejects_malformed_email_without_server_error(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(Login::class)
            ->set('data.email', ['admin@example.com'])
            ->set('data.password', 'invalid-password')
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest('web');
    }
}
