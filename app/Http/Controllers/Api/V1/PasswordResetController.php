<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ForgotPasswordRequest;
use App\Http\Requests\Api\V1\ResetPasswordRequest;
use App\Http\Requests\Api\V1\VerifyResetCodeRequest;
use App\Models\User;
use App\Notifications\PasswordResetCode;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Timebox;
use Illuminate\Validation\ValidationException;
use Throwable;

class PasswordResetController extends Controller
{
    private const ExpiresInSeconds = 600;

    private const ResendAfterSeconds = 60;

    private const MaxCodeAttempts = 5;

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        return app(Timebox::class)->call(fn (): JsonResponse => $this->sendCode($request), 200_000);
    }

    private function sendCode(ForgotPasswordRequest $request): JsonResponse
    {
        $email = $request->validated('email');

        $notification = DB::transaction(function () use ($email): ?array {
            $user = User::query()->where('email', $email)->whereNotNull('password')->lockForUpdate()->first();

            if (! $user) {
                return null;
            }

            $existing = DB::table('password_reset_tokens')->where('email', $email)->first();

            if ($existing && Carbon::parse($existing->created_at)->addSeconds(self::ResendAfterSeconds)->isFuture()) {
                return null;
            }

            do {
                $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            } while ($existing && str_starts_with($existing->token, 'code:') && Hash::check($code, substr($existing->token, 5)));
            $hashedCode = 'code:'.Hash::make($code);

            DB::table('password_reset_tokens')->updateOrInsert(['email' => $email], [
                'token' => $hashedCode,
                'created_at' => now(),
            ]);

            return ['user' => $user, 'code' => $code, 'hash' => $hashedCode];
        });

        if ($notification) {
            try {
                $notification['user']->notify(new PasswordResetCode($notification['code']));
            } catch (Throwable $exception) {
                DB::table('password_reset_tokens')->where('email', $email)->where('token', $notification['hash'])->delete();

                report($exception);
            }
        }

        return $this->successResponse(null, 'Jika email terdaftar dan memiliki password, kode reset akan dikirim.');
    }

    public function verifyCode(VerifyResetCodeRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $attemptKey = 'password-reset-code:'.hash('sha256', $email);

        $resetToken = DB::transaction(function () use ($request, $email, $attemptKey): string {
            $user = User::query()->where('email', $email)->whereNotNull('password')->lockForUpdate()->first();
            $record = DB::table('password_reset_tokens')->where('email', $email)->lockForUpdate()->first();

            if (RateLimiter::tooManyAttempts($attemptKey, self::MaxCodeAttempts)) {
                throw ValidationException::withMessages(['code' => 'Batas percobaan tercapai. Silakan coba lagi nanti.']);
            }

            RateLimiter::hit($attemptKey, self::ExpiresInSeconds);

            if (! $user || ! $this->matchesToken($record, 'code:', $request->validated('code'))) {
                throw ValidationException::withMessages(['code' => 'Kode tidak valid atau sudah kedaluwarsa.']);
            }

            $token = Str::random(64);

            DB::table('password_reset_tokens')->where('email', $email)->update([
                'token' => 'reset:'.Hash::make($token),
                'created_at' => now(),
            ]);

            return $token;
        });

        return $this->successResponse(['reset_token' => $resetToken], 'Kode berhasil diverifikasi.');
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $email = $request->validated('email');

        DB::transaction(function () use ($request, $email): void {
            $user = User::query()->where('email', $email)->whereNotNull('password')->lockForUpdate()->first();
            $record = DB::table('password_reset_tokens')->where('email', $email)->lockForUpdate()->first();

            if (! $user || ! $this->matchesToken($record, 'reset:', $request->validated('reset_token'))) {
                throw ValidationException::withMessages(['reset_token' => 'Token reset tidak valid atau sudah kedaluwarsa.']);
            }

            $user->forceFill([
                'password' => $request->validated('password'),
                'remember_token' => Str::random(60),
            ])->save();

            $user->tokens()->delete();
            DB::table('sessions')->where('user_id', $user->getKey())->delete();
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            RateLimiter::clear('password-reset-code:'.hash('sha256', $email));

            event(new PasswordReset($user));
        });

        return $this->successResponse(null, 'Password berhasil direset. Silakan login kembali.');
    }

    private function matchesToken(?object $record, string $prefix, string $token): bool
    {
        return $record
            && $record->created_at
            && Carbon::parse($record->created_at)->addSeconds(self::ExpiresInSeconds)->isFuture()
            && str_starts_with($record->token, $prefix)
            && Hash::check($token, substr($record->token, strlen($prefix)));
    }
}
