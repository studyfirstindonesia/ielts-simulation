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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('order_id')->unique()->constrained('orders')->restrictOnDelete();
            $table->string('assigned_email', 255);
            $table->foreignId('redeemed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->integer('max_uses')->default(1);
            $table->integer('used_count')->default(0);
            $table->timestampTz('redeemed_at')->nullable();

            $table->index('redeemed_by');
        });

        DB::statement('ALTER TABLE vouchers ADD CONSTRAINT vouchers_usage_rule_check CHECK (used_count <= max_uses)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
