<?php

namespace Database\Factories;

use App\Models\OrderItem;
use App\Models\User;
use App\Models\UserPackage;
use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserPackage>
 */
class UserPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_item_id' => OrderItem::factory(),
            'package_id' => fn (array $attributes): int => OrderItem::query()->findOrFail($attributes['order_item_id'])->package_id,
            'voucher_id' => fn (array $attributes): int => Voucher::factory()->create([
                'order_id' => OrderItem::query()->findOrFail($attributes['order_item_id'])->order_id,
            ])->id,
            'attempts_left' => 3,
            'expires_at' => now()->addDays(30),
        ];
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => ['expires_at' => now()->subDay()]);
    }

    public function withoutAttemptsLeft(): static
    {
        return $this->state(fn (array $attributes) => ['attempts_left' => 0]);
    }
}
