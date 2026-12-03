<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentRoleMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_migration_preserves_existing_accounts_and_can_be_reversed(): void
    {
        $student = User::factory()->create();
        $superAdmin = User::factory()->superAdmin()->create();
        $originalPassword = $student->password;
        $migration = require database_path('migrations/2026_12_03_120000_rename_customer_role_to_student.php');
        $emailMigration = require database_path('migrations/2026_12_03_130000_enforce_case_insensitive_user_emails.php');

        $emailMigration->down();
        $migration->down();
        $this->assertSame('customer', $student->refresh()->role);
        $this->assertSame('super_admin', $superAdmin->refresh()->role);

        $migration->up();
        $emailMigration->up();
        $this->assertSame('student', $student->refresh()->role);
        $this->assertSame($originalPassword, $student->password);
        $this->assertSame('super_admin', $superAdmin->refresh()->role);
        $this->assertDatabaseCount('users', 2);
    }
}
