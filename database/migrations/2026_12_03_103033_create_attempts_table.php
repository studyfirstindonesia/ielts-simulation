<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('user_package_id')->nullable()->constrained('user_packages')->restrictOnDelete();
            $table->foreignId('test_version_id')->constrained('test_versions')->restrictOnDelete();
            $table->enum('access_type', ['free', 'paid']);
            $table->string('guest_token', 64)->nullable()->unique();
            $table->enum('status', ['preparing', 'ongoing', 'submitted', 'graded'])->default('preparing');
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('finished_at')->nullable();
            $table->integer('violation_count')->default(0);
            $table->decimal('overall_band', 2, 1)->nullable();

            $table->index(['user_id', 'status']);
            $table->index('user_package_id');
            $table->index('test_version_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attempts');
    }
};
