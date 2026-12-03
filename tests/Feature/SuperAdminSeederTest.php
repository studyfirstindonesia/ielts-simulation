<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SuperAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_seed_creates_only_one_super_admin_and_is_safe_to_repeat(): void
    {
        config(['superadmin' => [
            'name' => 'Launch Administrator',
            'email' => 'owner@example.com',
            'phone' => '081234567890',
            'password' => 'initial-password-123',
        ]]);

        $this->seed(DatabaseSeeder::class);

        $superAdmin = User::query()->sole();
        $originalPassword = $superAdmin->password;

        $this->assertSame('super_admin', $superAdmin->role);
        $this->assertSame('owner@example.com', $superAdmin->email);
        $this->assertTrue(Hash::check('initial-password-123', $originalPassword));

        config(['superadmin.password' => 'different-password-123']);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($originalPassword, $superAdmin->refresh()->password);
    }

    public function test_seeder_requires_explicit_initial_credentials(): void
    {
        config(['superadmin' => ['name' => 'Super Admin', 'email' => null, 'phone' => null, 'password' => null]]);

        try {
            $this->seed(DatabaseSeeder::class);
            $this->fail('Missing initial credentials must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
            $this->assertArrayHasKey('phone', $exception->errors());
            $this->assertArrayHasKey('password', $exception->errors());
        }

        $this->assertDatabaseCount('users', 0);
    }
}
