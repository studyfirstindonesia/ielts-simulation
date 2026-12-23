<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $package = Package::factory()->create();

        return [
            'order_id' => Order::factory(),
            'package_id' => $package->id,
            'price' => $package->price,
            'active_days' => $package->active_days,
            'max_attempts' => $package->max_attempts,
        ];
    }
}
