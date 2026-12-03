<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\UpdatePasswordRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Timebox;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Preserve password verification work for unknown and passwordless accounts.
     */
    private const DummyPasswordHash = '$2y$12$FokiCWnrWMY.bp0Nuk.kpex78N8k/nfHmy4jwcHfwzn6U/0or71YW';

    /**
     * Authenticate a user and issue a Sanctum personal access token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        return app(Timebox::class)->call(fn (): JsonResponse => DB::transaction(function () use ($request): JsonResponse {
            $user = User::query()
                ->where('email', $request->validated('email'))
                ->lockForUpdate()
                ->first();
            $passwordHash = $user?->password ?? self::DummyPasswordHash;
            $passwordMatches = Hash::check($request->validated('password'), $passwordHash);

            if (! $user || $user->password === null || ! $passwordMatches) {
                return $this->errorResponse('Invalid credentials.', 401);
            }

            $deviceName = $request->validated('device_name') ?? 'api-client';
            $expiresAt = now()->addMinutes((int) config('sanctum.expiration'));
            $token = $user->createToken($deviceName, ['*'], $expiresAt)->plainTextToken;

            return $this->successResponse([
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt->toIso8601String(),
                'user' => UserResource::make($user),
            ], 'Authenticated.');
        }), 200_000);
    }

    /**
     * Revoke the authenticated user's current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return $this->successResponse(null, 'Logged out successfully.');
    }

    /**
     * Return the currently authenticated user's profile.
     */
    public function me(Request $request): JsonResponse
    {
        return $this->successResponse([
            'user' => UserResource::make($request->user()),
        ]);
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        DB::transaction(function () use ($request): void {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->getAuthIdentifier());

            if (! Hash::check($request->validated('current_password'), $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'Password saat ini tidak sesuai.']);
            }

            $user->update(['password' => $request->validated('password')]);
        });

        return $this->successResponse(null, 'Password updated successfully.');
    }
}
