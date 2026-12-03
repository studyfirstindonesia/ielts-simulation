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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_section_id')->constrained('attempt_sections')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->enum('source', ['ai', 'human']);
            $table->decimal('score_c1', 2, 1)->nullable();
            $table->decimal('score_c2', 2, 1)->nullable();
            $table->decimal('score_c3', 2, 1)->nullable();
            $table->decimal('score_c4', 2, 1)->nullable();
            $table->decimal('band_score', 2, 1)->nullable();
            $table->text('feedback')->nullable();
            $table->timestampTz('deadline')->nullable();

            $table->index('attempt_section_id');
            $table->index(['evaluator_id', 'deadline']);
        });

        DB::statement("ALTER TABLE evaluations ADD CONSTRAINT evaluations_source_rule_check CHECK (source = 'human' OR evaluator_id IS NULL)");
        DB::statement('ALTER TABLE evaluations ADD CONSTRAINT evaluations_band_range_check CHECK (score_c1 BETWEEN 0 AND 9 AND score_c2 BETWEEN 0 AND 9 AND score_c3 BETWEEN 0 AND 9 AND score_c4 BETWEEN 0 AND 9 AND band_score BETWEEN 0 AND 9)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
