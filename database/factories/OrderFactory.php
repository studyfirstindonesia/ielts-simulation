<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_code' => 'ORD-'.Str::upper(Str::random(12)),
            'user_id' => null,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->unique()->safeEmail(),
            'customer_phone' => fake()->numerify('08##########'),
            'amount' => 150000,
            'status' => 'paid',
            'paid_at' => now(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Order $order): void {
            if (! $order->items()->exists()) {
                OrderItem::factory()->for($order)->create();
            }
        });
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'pending', 'paid_at' => null]);
    }
}
