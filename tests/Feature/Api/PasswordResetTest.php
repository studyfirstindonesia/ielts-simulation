<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Notifications\PasswordResetCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    private function requestCode(User $user): string
    {
        $this->postJson('/api/v1/auth/forgot-password', ['email' => $user->email])
            ->assertOk()->assertJsonMissingPath('data.code');

        $notification = Notification::sent($user, PasswordResetCode::class)->last();

        $this->assertNotNull($notification);

        return $notification->code;
    }

    private function verifyCode(User $user, string $code): string
    {
        return $this->postJson('/api/v1/auth/verify-reset-code', [
            'email' => $user->email,
            'code' => $code,
        ])->assertOk()->json('data.reset_token');
    }

    /**
     * @return array<string, string>
     */
    private function resetPayload(User $user, string $token): array
    {
        return [
            'email' => $user->email,
            'reset_token' => $token,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ];
    }

    public function test_email_code_verification_then_password_reset_revokes_sessions_and_tokens(): void
    {
        $user = User::factory()->create(['password' => 'old-password-123']);
        $user->createToken('existing-device');
        DB::table('sessions')->insert([
            'id' => 'existing-session',
            'user_id' => $user->id,
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);
        $code = $this->requestCode($user);

        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $code);
        $record = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        $this->assertNotSame($code, $record->token);
        $this->assertTrue(Hash::check($code, substr($record->token, 5)));

        $token = $this->verifyCode($user, $code);
        $this->postJson('/api/v1/auth/reset-password', $this->resetPayload($user, $token))->assertOk();

        $this->assertTrue(Hash::check('new-password-123', $user->refresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseMissing('sessions', ['id' => 'existing-session']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);

        $this->postJson('/api/v1/auth/reset-password', $this->resetPayload($user, $token))
            ->assertUnprocessable()->assertJsonValidationErrors('reset_token');
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'old-password-123'])->assertUnauthorized();
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'new-password-123'])->assertOk();
    }

    public function test_unknown_email_and_passwordless_lead_have_same_response_without_creating_accounts(): void
    {
        $lead = User::factory()->lead()->create();
        $registeredResponse = $this->postJson('/api/v1/auth/forgot-password', ['email' => $lead->email])->assertOk();
        $unknownResponse = $this->postJson('/api/v1/auth/forgot-password', ['email' => 'unknown@example.com'])->assertOk();

        $this->assertSame($registeredResponse->json(), $unknownResponse->json());
        Notification::assertNothingSent();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_resend_waits_one_minute_and_invalidates_previous_code(): void
    {
        $user = User::factory()->create();
        $oldCode = $this->requestCode($user);
        $oldHash = DB::table('password_reset_tokens')->where('email', $user->email)->value('token');
        $this->postJson('/api/v1/auth/forgot-password', ['email' => $user->email])->assertOk();
        Notification::assertSentToTimes($user, PasswordResetCode::class, 1);
        $this->assertSame($oldHash, DB::table('password_reset_tokens')->where('email', $user->email)->value('token'));

        $this->travel(61)->seconds();
        $newCode = $this->requestCode($user);
        Notification::assertSentToTimes($user, PasswordResetCode::class, 2);
        $this->assertNotSame($oldHash, DB::table('password_reset_tokens')->where('email', $user->email)->value('token'));
        $this->postJson('/api/v1/auth/verify-reset-code', ['email' => $user->email, 'code' => $oldCode])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->verifyCode($user, $newCode);
    }

    public function test_wrong_code_is_limited_to_five_attempts_even_after_resend(): void
    {
        $user = User::factory()->create();
        $code = $this->requestCode($user);
        $wrongCode = $code === '000000' ? '111111' : '000000';

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/v1/auth/verify-reset-code', ['email' => $user->email, 'code' => $wrongCode])
                ->assertUnprocessable()->assertJsonValidationErrors('code');
        }

        $this->travel(61)->seconds();
        $newCode = $this->requestCode($user);
        $this->postJson('/api/v1/auth/verify-reset-code', ['email' => $user->email, 'code' => $newCode])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->assertTrue(str_starts_with(DB::table('password_reset_tokens')->where('email', $user->email)->value('token'), 'code:'));
    }

    public function test_expired_code_and_expired_reset_token_are_rejected(): void
    {
        $user = User::factory()->create();
        $code = $this->requestCode($user);
        $this->travel(10)->minutes();
        $this->postJson('/api/v1/auth/verify-reset-code', ['email' => $user->email, 'code' => $code])
            ->assertUnprocessable()->assertJsonValidationErrors('code');

        $token = $this->verifyCode($user, $this->requestCode($user));
        $this->travel(10)->minutes();
        $this->postJson('/api/v1/auth/reset-password', $this->resetPayload($user, $token))
            ->assertUnprocessable()->assertJsonValidationErrors('reset_token');
    }

    public function test_verification_is_required_and_code_cannot_be_reused_or_used_for_another_email(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $code = $this->requestCode($user);

        $this->postJson('/api/v1/auth/reset-password', $this->resetPayload($user, str_pad($code, 64, 'x')))
            ->assertUnprocessable()->assertJsonValidationErrors('reset_token');
        $this->postJson('/api/v1/auth/verify-reset-code', ['email' => $otherUser->email, 'code' => $code])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
        $token = $this->verifyCode($user, $code);
        $this->postJson('/api/v1/auth/verify-reset-code', ['email' => $user->email, 'code' => $code])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
        $this->postJson('/api/v1/auth/reset-password', $this->resetPayload($otherUser, $token))
            ->assertUnprocessable()->assertJsonValidationErrors('reset_token');
    }

    public function test_new_password_requires_confirmation_and_minimum_length(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;
        $token = $this->verifyCode($user, $this->requestCode($user));
        $payload = $this->resetPayload($user, $token);
        $payload['password_confirmation'] = 'different-password';
        $this->postJson('/api/v1/auth/reset-password', $payload)
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $payload['password'] = $payload['password_confirmation'] = 'short';
        $this->postJson('/api/v1/auth/reset-password', $payload)
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->assertSame($originalPassword, $user->refresh()->password);
    }

    public function test_new_code_request_invalidates_a_previously_verified_reset_token(): void
    {
        $user = User::factory()->create();
        $token = $this->verifyCode($user, $this->requestCode($user));
        $this->travel(61)->seconds();
        $this->requestCode($user);

        $this->postJson('/api/v1/auth/reset-password', $this->resetPayload($user, $token))
            ->assertUnprocessable()->assertJsonValidationErrors('reset_token');
    }

    public function test_reset_endpoints_validate_input_and_throttle_requests(): void
    {
        $this->postJson('/api/v1/auth/forgot-password', [])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->postJson('/api/v1/auth/verify-reset-code', ['email' => 'invalid', 'code' => '12345'])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'code']);
        $this->postJson('/api/v1/auth/reset-password', [])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'reset_token', 'password']);

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->postJson('/api/v1/auth/forgot-password', ['email' => 'unknown@example.com']);
        }

        $this->postJson('/api/v1/auth/forgot-password', ['email' => 'unknown@example.com'])->assertTooManyRequests();
        Notification::assertNothingSent();
    }

    public function test_code_delivery_failure_does_not_disclose_whether_email_exists(): void
    {
        $user = User::factory()->create();
        $mock = \Mockery::mock(ChannelManager::class);
        $mock->shouldReceive('send')->once()->andThrow(new RuntimeException('Mail unavailable'));
        Notification::swap($mock);

        $knownResponse = $this->postJson('/api/v1/auth/forgot-password', ['email' => $user->email])->assertOk();
        $unknownResponse = $this->postJson('/api/v1/auth/forgot-password', ['email' => 'unknown@example.com'])->assertOk();

        $this->assertSame($knownResponse->json(), $unknownResponse->json());
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_queued_notification_does_not_send_expired_replaced_or_consumed_codes(): void
    {
        $user = User::factory()->create();
        $oldCode = $this->requestCode($user);
        $oldNotification = new PasswordResetCode($oldCode);
        $this->assertTrue($oldNotification->shouldSend($user, 'mail'));

        $this->travel(61)->seconds();
        $newCode = $this->requestCode($user);
        $this->assertFalse($oldNotification->shouldSend($user, 'mail'));
        $newNotification = new PasswordResetCode($newCode);
        $this->assertTrue($newNotification->shouldSend($user, 'mail'));

        $this->verifyCode($user, $newCode);
        $this->assertFalse($newNotification->shouldSend($user, 'mail'));

        $this->travel(61)->seconds();
        $expiringCode = $this->requestCode($user);
        $this->travel(10)->minutes();
        $this->assertFalse((new PasswordResetCode($expiringCode))->shouldSend($user, 'mail'));
    }

    public function test_reset_email_casing_is_consistent_across_all_three_steps(): void
    {
        $user = User::factory()->create(['email' => 'student@example.com']);
        $this->postJson('/api/v1/auth/forgot-password', ['email' => 'STUDENT@EXAMPLE.COM'])->assertOk();
        $code = Notification::sent($user, PasswordResetCode::class)->last()->code;
        $token = $this->postJson('/api/v1/auth/verify-reset-code', [
            'email' => 'Student@Example.com', 'code' => $code,
        ])->assertOk()->json('data.reset_token');
        $payload = $this->resetPayload($user, $token);
        $payload['email'] = 'STUDENT@EXAMPLE.COM';

        $this->postJson('/api/v1/auth/reset-password', $payload)->assertOk();
        $this->assertTrue(Hash::check('new-password-123', $user->refresh()->password));
    }

    public function test_reset_email_throttling_applies_across_ip_addresses(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.'.($attempt + 1)])
                ->postJson('/api/v1/auth/forgot-password', ['email' => 'unknown@example.com'])->assertOk();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.100'])
            ->postJson('/api/v1/auth/forgot-password', ['email' => 'UNKNOWN@EXAMPLE.COM'])->assertTooManyRequests();
    }
}
