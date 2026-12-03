<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameRole('customer', 'student');
    }

    public function down(): void
    {
        $this->renameRole('student', 'customer');
    }

    private function renameRole(string $oldRole, string $newRole): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT users_role_check');
        } else {
            Schema::table('users', function (Blueprint $table) use ($oldRole, $newRole) {
                $table->enum('role', ['lead', $oldRole, $newRole, 'evaluator', 'admin', 'super_admin'])->change();
            });
        }

        DB::table('users')->where('role', $oldRole)->update(['role' => $newRole]);

        if (DB::getDriverName() === 'pgsql') {
            $role = $newRole === 'student' ? 'student' : 'customer';
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('lead', '{$role}', 'evaluator', 'admin', 'super_admin'))");
        } else {
            Schema::table('users', function (Blueprint $table) use ($newRole) {
                $table->enum('role', ['lead', $newRole, 'evaluator', 'admin', 'super_admin'])->change();
            });
        }
    }
};
