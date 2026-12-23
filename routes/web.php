<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Middleware\EnsureWebLoginHasNotExpired;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::get('/', function () {
    return view('welcome');
});

// Halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ])->name('login.store');

    Route::get('/forgot-password', function () {
        return 'forgot password page';
    })->name('password.request');

    // Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    // ->name('password.email');
});

// Halaman yang membutuhkan autentikasi
Route::middleware(['auth', EnsureWebLoginHasNotExpired::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy',
    ])->name('logout');

});

Route::view('/api/documentation', 'api-documentation')
    ->name('api.documentation');

Route::get('/api/openapi.json', function (): BinaryFileResponse {
    return response()->file(resource_path('openapi.json'), [
        'Content-Type' => 'application/json',
    ]);
})->name('api.openapi');
