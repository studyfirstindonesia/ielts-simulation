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
        Schema::create('test_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_version_id')->constrained('test_versions')->cascadeOnDelete();
            $table->enum('skill', ['listening', 'reading', 'writing', 'speaking']);
            $table->integer('order_no');
            $table->integer('duration_min');

            $table->unique(['test_version_id', 'order_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_sections');
    }
};
