<?php

use App\Http\Middleware\EnsureUserIsStudent;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetIndonesianLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'student' => EnsureUserIsStudent::class,
            'locale.id' => SetIndonesianLocale::class,
        ]);

        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->redirectUsersTo(
            fn (Request $request) => $request->user()?->role === 'student'
                ? route('student.dashboard')
                : url('/admin'),
        );
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['code', 'digits', 'reset_token', 'token', 'data.password', 'data.password_confirmation']);
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
