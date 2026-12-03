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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->string('customer_name', 100);
            $table->string('customer_email', 255);
            $table->string('customer_phone', 20);
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending', 'paid', 'cancelled', 'refunded']);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('paid_at')->nullable();

            $table->index('status');
            $table->index('user_id');
            $table->index('package_id');
            $table->index('customer_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
