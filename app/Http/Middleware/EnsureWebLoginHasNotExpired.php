<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureWebLoginHasNotExpired
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('web');
        $startedAt = $request->session()->get('auth.login_started_at');

        if ($guard->viaRemember() || ($startedAt !== null && now()->timestamp >= (int) $startedAt + 3600)) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw new AuthenticationException('Unauthenticated.', ['web'], route('login'));
        }

        if ($startedAt === null) {
            $request->session()->put('auth.login_started_at', now()->timestamp);
        }

        return $next($request);
    }
}
