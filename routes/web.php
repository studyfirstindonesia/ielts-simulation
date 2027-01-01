<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\WebPasswordResetController;
use App\Http\Controllers\Student\AttemptController;
use App\Http\Controllers\Student\AttemptReviewController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\PackageController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\VoucherRedemptionController;
use App\Http\Middleware\EnsureWebLoginHasNotExpired;
use App\Models\Package;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::get('/', function () {
    return view('welcome', ['packages' => Package::query()->availableInCatalog()->get()]);
});

Route::view('/api/documentation', 'api-documentation')->name('api.documentation');

Route::get('/api/openapi.json', function (): BinaryFileResponse {
    return response()->file(resource_path('openapi.json'), [
        'Content-Type' => 'application/json',
    ]);
})->name('api.openapi');

Route::middleware('locale.id')->group(function () {
    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])
            ->middleware('throttle:auth-login')
            ->name('login.store');
        Route::get('/forgot-password', [WebPasswordResetController::class, 'create'])->name('password.request');
        Route::middleware('throttle:10,1')->group(function () {
            Route::post('/forgot-password', [WebPasswordResetController::class, 'send'])
                ->middleware('throttle:password-reset-email')->name('password.email');
            Route::post('/forgot-password/verify', [WebPasswordResetController::class, 'verify'])->name('password.verify');
            Route::post('/forgot-password/reset', [WebPasswordResetController::class, 'reset'])->name('password.update');
        });
        Route::get('/forgot-password/verify', [WebPasswordResetController::class, 'codeForm'])->name('password.code');
        Route::get('/forgot-password/reset', [WebPasswordResetController::class, 'resetForm'])->name('password.reset.form');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth:web')
        ->name('logout');

    Route::middleware(['auth:web', 'auth.session', EnsureWebLoginHasNotExpired::class, 'student'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('student.dashboard');

        Route::post('/notifikasi/{notification}/buka', [NotificationController::class, 'open'])
            ->name('student.notifications.open');
        Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])
            ->name('student.notifications.read-all');

        Route::get('/voucher', [VoucherRedemptionController::class, 'create'])->name('student.voucher.create');
        Route::post('/voucher', [VoucherRedemptionController::class, 'store'])
            ->middleware('throttle:voucher-redeem')
            ->name('student.voucher.store');

        Route::get('/paket', [PackageController::class, 'index'])->name('student.packages.index');

        Route::get('/riwayat', [AttemptController::class, 'index'])->name('student.attempts.index');
        Route::get('/riwayat/{attempt}', [AttemptController::class, 'show'])->name('student.attempts.show');
        Route::get('/riwayat/{attempt}/laporan', [AttemptController::class, 'report'])->name('student.attempts.report');
        Route::get('/riwayat/{attempt}/pembahasan', AttemptReviewController::class)->name('student.attempts.review');

        Route::get('/sertifikat', [CertificateController::class, 'index'])->name('student.certificates.index');
        Route::get('/sertifikat/{certificate}/unduh', [CertificateController::class, 'download'])
            ->middleware('throttle:certificate-download')
            ->name('student.certificates.download');

        Route::get('/profil', [ProfileController::class, 'show'])->name('student.profile.show');
        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->middleware('throttle:password-update')
            ->name('student.profile.password.update');
    });
});
