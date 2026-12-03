<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_is_unavailable(): void
    {
        foreach (['/register', '/admin/register', '/api/v1/auth/register', '/api/v1/register'] as $path) {
            $this->getJson($path)->assertNotFound();
            $this->postJson($path, [
                'name' => 'Self Registered User',
                'email' => 'public@example.com',
                'phone' => '081234567890',
                'password' => 'secret1234',
                'password_confirmation' => 'secret1234',
                'role' => 'admin',
            ])->assertNotFound();
        }

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_does_not_register_unknown_users(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'unknown@example.com',
            'password' => 'secret1234',
        ])->assertUnauthorized();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
            'device_name' => 'postman-test',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['id', 'name', 'email', 'phone', 'role', 'email_verified_at', 'created_at', 'updated_at'],
                ],
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Authenticated.',
                'data' => [
                    'token_type' => 'Bearer',
                    'user' => [
                        'id' => $user->id,
                        'email' => 'peserta@example.com',
                        'phone' => $user->phone,
                        'role' => 'student',
                    ],
                ],
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'peserta@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_token_expires_after_one_hour_even_when_used(): void
    {
        $this->freezeSecond();
        $user = User::factory()->create(['password' => 'secret1234']);
        $expiresAt = now()->addHour();
        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret1234',
        ])->assertOk()->assertJsonPath('data.expires_at', $expiresAt->toIso8601String());
        $token = $login->json('data.token');

        $this->assertTrue($user->tokens()->sole()->expires_at->equalTo($expiresAt));

        $this->travel(59)->minutes();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/user')->assertOk();

        $this->travel(1)->minutes();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/user')->assertUnauthorized();
    }

    public function test_existing_tokens_without_explicit_expiry_also_expire_after_one_hour(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('existing-device')->plainTextToken;

        $this->travel(61)->minutes();
        $this->withToken($token)->getJson('/api/v1/user')->assertUnauthorized();
    }

    public function test_login_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/auth/login', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_lead_without_password_cannot_login(): void
    {
        $lead = User::factory()->lead()->create();

        $this->postJson('/api/v1/auth/login', [
            'email' => $lead->email,
            'password' => 'secret1234',
        ])->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_unauthenticated_user_cannot_access_profile(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_fetch_profile(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/user');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                ],
            ]);
    }

    public function test_authenticated_user_can_logout_and_revoke_current_token(): void
    {
        $user = User::factory()->create([
            'password' => 'secret1234',
        ]);

        $token = $user->createToken('test-device')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/logout');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Logged out successfully.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_authenticated_user_can_update_password(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password-123',
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/v1/account/password', [
            'current_password' => 'old-password-123',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Password updated successfully.',
            ]);

        $user->refresh();
        $this->assertTrue(Hash::check('new-password-456', $user->password));
    }

    public function test_update_password_fails_when_current_password_is_incorrect(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password-123',
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/v1/account/password', [
            'current_password' => 'wrong-current-password',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['current_password']);
    }

    public function test_only_staff_roles_can_access_admin_panel(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $lead = User::factory()->lead()->create();
        $admin = User::factory()->admin()->create();
        $superAdmin = User::factory()->superAdmin()->create();
        $evaluator = User::factory()->evaluator()->create();

        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($lead)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($superAdmin)->get('/admin')->assertOk();
        $this->actingAs($evaluator)->get('/admin')->assertOk();
    }
}
