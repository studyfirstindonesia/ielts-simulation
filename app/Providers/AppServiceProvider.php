<?php

namespace App\Providers;

use App\Models\Attempt;
use App\Policies\AttemptPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn (): Password => Password::min(12)->max(72));

        RateLimiter::for('auth-login', function (Request $request): array {
            $inputEmail = $request->input('email');
            $email = hash('sha256', is_string($inputEmail) ? strtolower(trim($inputEmail)) : 'invalid');

            return [
                Limit::perMinute(30)->by('ip:'.$request->ip()),
                Limit::perMinute(5)->by('login:'.$email.'|'.$request->ip()),
                Limit::perHour(30)->by('email:'.$email),
            ];
        });

        RateLimiter::for('password-reset-email', function (Request $request): Limit {
            $inputEmail = $request->input('email');

            return Limit::perHour(5)->by(hash('sha256', is_string($inputEmail) ? strtolower(trim($inputEmail)) : 'invalid'));
        });

        RateLimiter::for('password-update', fn (Request $request): Limit => Limit::perMinute(5)->by((string) $request->user()->getAuthIdentifier()));

        Event::listen(Login::class, function (Login $event): void {
            if ($event->guard === 'web') {
                session()->put('auth.login_started_at', now()->timestamp);
            }
        });

        Gate::policy(Attempt::class, AttemptPolicy::class);
    }
}
