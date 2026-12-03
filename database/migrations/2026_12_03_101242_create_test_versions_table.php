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
        Schema::create('test_versions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->enum('kind', ['full', 'mini']);
            $table->enum('access', ['free', 'paid']);
            $table->enum('status', ['draft', 'published', 'retired'])->default('draft');

            $table->index(['access', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_versions');
    }
};
