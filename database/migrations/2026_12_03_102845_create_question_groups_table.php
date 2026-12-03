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
        Schema::create('question_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_section_id')->constrained('test_sections')->cascadeOnDelete();
            $table->foreignId('passage_id')->nullable()->constrained('passages')->restrictOnDelete();
            $table->foreignId('audio_id')->nullable()->constrained('audios')->restrictOnDelete();
            $table->text('instruction')->nullable();
            $table->integer('order_no');

            $table->unique(['test_section_id', 'order_no']);
            $table->index('passage_id');
            $table->index('audio_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_groups');
    }
};
