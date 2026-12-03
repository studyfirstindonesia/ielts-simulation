<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->foreignId('voucher_id')->unique()->constrained('vouchers')->restrictOnDelete();
            $table->integer('attempts_left');
            $table->timestampTz('expires_at');

            $table->index(['user_id', 'expires_at']);
            $table->index('package_id');
        });

        DB::statement('ALTER TABLE user_packages ADD CONSTRAINT user_packages_attempts_check CHECK (attempts_left >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_packages');
    }
};
