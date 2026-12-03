<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE UNIQUE INDEX users_email_case_insensitive_unique ON users (lower(email))');
        DB::statement('UPDATE users SET email = lower(email)');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX users_email_case_insensitive_unique');
    }
};
