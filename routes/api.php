<?php

use App\Http\Controllers\Api\V1\AttemptController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PasswordResetController;
use App\Http\Controllers\Api\V1\TestController;
use App\Http\Middleware\PreventAuthResponseCaching;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(PreventAuthResponseCaching::class)->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'service' => 'ielts-simulation',
            'database' => DB::connection()->getPdo() ? 'connected' : 'disconnected',
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:auth-login');

    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/auth/forgot-password', [PasswordResetController::class, 'forgotPassword'])->middleware('throttle:password-reset-email');
        Route::post('/auth/verify-reset-code', [PasswordResetController::class, 'verifyCode']);
        Route::post('/auth/reset-password', [PasswordResetController::class, 'resetPassword']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'me']);
        Route::put('/account/password', [AuthController::class, 'updatePassword'])->middleware('throttle:password-update');

        // Tests
        Route::get('/tests', [TestController::class, 'index']);
        Route::get('/tests/{test}', [TestController::class, 'show']);

        // Attempts
        Route::post('/attempts', [AttemptController::class, 'store']);
        Route::get('/attempts/{attempt}', [AttemptController::class, 'show']);
        Route::post('/attempts/{attempt}/answers', [AttemptController::class, 'storeAnswer']);
        Route::post('/attempts/{attempt}/submit', [AttemptController::class, 'submit']);
        Route::get('/attempts/{attempt}/result', [AttemptController::class, 'result']);
    });
});
