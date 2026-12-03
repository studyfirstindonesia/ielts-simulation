<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->decimal('price', 12, 2);
            $table->integer('active_days');
            $table->integer('max_attempts');
            $table->index('order_id');
            $table->index('package_id');
        });

        DB::statement(<<<'SQL'
            INSERT INTO order_items (order_id, package_id, price, active_days, max_attempts)
            SELECT orders.id, orders.package_id, orders.amount, packages.active_days, packages.max_attempts
            FROM orders
            JOIN packages ON packages.id = orders.package_id
            SQL);

        Schema::table('user_packages', function (Blueprint $table) {
            $table->foreignId('order_item_id')->nullable()->unique()->constrained('order_items')->restrictOnDelete();
        });

        DB::statement(<<<'SQL'
            UPDATE user_packages
            SET order_item_id = order_items.id
            FROM vouchers, order_items
            WHERE vouchers.id = user_packages.voucher_id
              AND order_items.order_id = vouchers.order_id
              AND order_items.package_id = user_packages.package_id
            SQL);

        Schema::table('user_packages', function (Blueprint $table) {
            $table->unsignedBigInteger('order_item_id')->nullable(false)->change();
            $table->index('voucher_id');
            $table->dropUnique(['voucher_id']);
        });

        DB::statement('ALTER TABLE vouchers ADD CONSTRAINT vouchers_single_use_check CHECK (max_uses = 1 AND used_count BETWEEN 0 AND 1)');
        DB::statement(<<<'SQL'
            ALTER TABLE vouchers ADD CONSTRAINT vouchers_redemption_state_check CHECK (
                (used_count = 0 AND redeemed_by IS NULL AND redeemed_at IS NULL)
                OR (used_count = 1 AND redeemed_by IS NOT NULL AND redeemed_at IS NOT NULL)
            )
            SQL);

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
            $table->dropIndex(['package_id']);
            $table->dropColumn('package_id');
        });
    }

    public function down(): void
    {
        DB::statement(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (
                    SELECT orders.id
                    FROM orders
                    LEFT JOIN order_items ON order_items.order_id = orders.id
                    GROUP BY orders.id
                    HAVING COUNT(order_items.id) <> 1
                ) OR EXISTS (
                    SELECT voucher_id
                    FROM user_packages
                    GROUP BY voucher_id
                    HAVING COUNT(*) > 1
                ) THEN
                    RAISE EXCEPTION 'Cannot roll back multi-package orders without losing purchased items.';
                END IF;
            END;
            $$
            SQL);

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('package_id')->nullable();
        });

        DB::statement(<<<'SQL'
            UPDATE orders
            SET package_id = order_items.package_id
            FROM order_items
            WHERE order_items.order_id = orders.id
            SQL);

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('package_id')->nullable(false)->change();
            $table->foreign('package_id')->references('id')->on('packages')->restrictOnDelete();
            $table->index('package_id');
        });

        Schema::table('user_packages', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
            $table->dropUnique(['order_item_id']);
            $table->dropColumn('order_item_id');
            $table->unique('voucher_id');
            $table->dropIndex(['voucher_id']);
        });

        DB::statement('ALTER TABLE vouchers DROP CONSTRAINT vouchers_redemption_state_check');
        DB::statement('ALTER TABLE vouchers DROP CONSTRAINT vouchers_single_use_check');

        Schema::dropIfExists('order_items');
    }
};
