<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attempt_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $table->foreignId('test_section_id')->constrained('test_sections')->restrictOnDelete();
            $table->integer('raw_score')->nullable();
            $table->decimal('band_score', 2, 1)->nullable();
            $table->enum('status', ['pending', 'ongoing', 'submitted', 'graded'])->default('pending');
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('submitted_at')->nullable();

            $table->unique(['attempt_id', 'test_section_id']);
            $table->index('test_section_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attempt_sections');
    }
};
