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
        Schema::create('score_conversions', function (Blueprint $table) {
            $table->id();
            $table->enum('skill', ['listening', 'reading']);
            $table->integer('raw_score');
            $table->decimal('band_score', 2, 1);

            $table->unique(['skill', 'raw_score']);
        });

        DB::statement('ALTER TABLE score_conversions ADD CONSTRAINT score_conversions_raw_range_check CHECK (raw_score BETWEEN 0 AND 40)');
        DB::statement('ALTER TABLE score_conversions ADD CONSTRAINT score_conversions_band_range_check CHECK (band_score BETWEEN 0 AND 9)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('score_conversions');
    }
};
