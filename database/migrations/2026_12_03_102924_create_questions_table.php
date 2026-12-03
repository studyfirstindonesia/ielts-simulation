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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_group_id')->constrained('question_groups')->cascadeOnDelete();
            $table->enum('type', ['mcq', 'fill', 'matching', 'essay', 'speaking']);
            $table->text('body');
            $table->jsonb('answer_key')->nullable();
            $table->text('explanation')->nullable();
            $table->integer('order_no');

            $table->unique(['question_group_id', 'order_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
