<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Student\AttemptController;
use App\Http\Controllers\Student\AttemptReviewController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\PackageController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\VoucherRedemptionController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/api/documentation', 'api-documentation')->name('api.documentation');

Route::get('/api/openapi.json', function (): BinaryFileResponse {
    return response()->file(resource_path('openapi.json'), [
        'Content-Type' => 'application/json',
    ]);
})->name('api.openapi');

Route::middleware('locale.id')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])
            ->middleware('throttle:auth-login')
            ->name('login.store');
    });

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware(['auth', 'auth.session', 'student'])->group(function () {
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
