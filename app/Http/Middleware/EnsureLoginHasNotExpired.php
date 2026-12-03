<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLoginHasNotExpired
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Filament::auth();
        $startedAt = $request->session()->get('auth.login_started_at');

        if ($guard->viaRemember() || ($startedAt !== null && now()->timestamp >= (int) $startedAt + (int) config('session.lifetime') * 60)) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw new AuthenticationException('Unauthenticated.', ['web'], Filament::getLoginUrl());
        }

        if ($startedAt === null) {
            $request->session()->put('auth.login_started_at', now()->timestamp);
        }

        return $next($request);
    }
}
