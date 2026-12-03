<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_brute_force_is_limited_and_casing_does_not_bypass_limit(): void
    {
        $user = User::factory()->create(['email' => 'student@example.com']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'wrong-password'])
                ->assertUnauthorized();
        }

        $this->postJson('/api/v1/auth/login', ['email' => strtoupper($user->email), 'password' => 'password'])
            ->assertTooManyRequests()->assertHeader('Retry-After');
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->travel(61)->seconds();
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password'])->assertOk();
    }

    public function test_malformed_login_and_reset_email_inputs_return_validation_errors(): void
    {
        $this->postJson('/api/v1/auth/login', ['email' => ['student@example.com'], 'password' => ['password']])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
        $this->postJson('/api/v1/auth/login', ['email' => 'student@example.com', 'password' => str_repeat('x', 4097)])
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->postJson('/api/v1/auth/forgot-password', ['email' => ['student@example.com']])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_panel_session_cannot_replace_api_bearer_token(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user, 'web')->getJson('/api/v1/user')->assertUnauthorized();
    }

    public function test_password_change_revokes_all_tokens_sessions_and_outstanding_reset_codes(): void
    {
        $user = User::factory()->create(['password' => 'old-password-123']);
        $token = $user->createToken('current-device')->plainTextToken;
        $user->createToken('other-device');
        DB::table('sessions')->insert([
            'id' => 'existing-web-session', 'user_id' => $user->id, 'payload' => '', 'last_activity' => now()->timestamp,
        ]);
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email, 'token' => 'code:'.Hash::make('123456'), 'created_at' => now(),
        ]);

        $this->withToken($token)->putJson('/api/v1/account/password', [
            'current_password' => 'old-password-123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-password-123', $user->refresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/user')->assertUnauthorized();
    }

    public function test_current_password_guessing_is_rate_limited_per_user(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('device')->plainTextToken;
        $payload = [
            'current_password' => 'incorrect-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withToken($token)->putJson('/api/v1/account/password', $payload)->assertUnprocessable();
        }

        $this->withToken($token)->putJson('/api/v1/account/password', $payload)->assertTooManyRequests();
    }

    public function test_password_policy_rejects_short_multibyte_overflow_and_null_byte_passwords(): void
    {
        $user = User::factory()->create(['password' => 'old-password-123']);
        $token = $user->createToken('device')->plainTextToken;

        foreach (['shortpass1', str_repeat('a', 73), str_repeat('é', 40), "new-password\0-123"] as $password) {
            $this->withToken($token)->putJson('/api/v1/account/password', [
                'current_password' => 'old-password-123',
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertUnprocessable()->assertJsonValidationErrors('password');
        }

        $this->assertTrue(Hash::check('old-password-123', $user->refresh()->password));
    }

    public function test_logout_revokes_only_current_token_and_cannot_be_reused(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('current-device')->plainTextToken;
        $otherToken = $user->createToken('other-device')->plainTextToken;

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 1);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/user')->assertUnauthorized();
        $this->app['auth']->forgetGuards();
        $this->withToken($otherToken)->getJson('/api/v1/user')->assertOk();
    }

    public function test_authentication_responses_cannot_be_cached_and_do_not_expose_password_hashes(): void
    {
        $user = User::factory()->create(['password' => 'old-password-123']);
        $response = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'old-password-123'])
            ->assertOk()->assertJsonMissingPath('data.user.password')->assertJsonMissingPath('data.user.remember_token');

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->withToken($response->json('data.token'))->getJson('/api/v1/user')
            ->assertOk()->assertHeader('Pragma', 'no-cache');
    }

    public function test_login_email_is_case_insensitive_and_normalized(): void
    {
        $user = User::factory()->create(['email' => 'Student@Example.COM', 'password' => 'old-password-123']);

        $this->assertSame('student@example.com', $user->email);
        $this->postJson('/api/v1/auth/login', ['email' => ' STUDENT@EXAMPLE.COM ', 'password' => 'old-password-123'])
            ->assertOk()->assertJsonPath('data.user.id', $user->id);
    }
}
