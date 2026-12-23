<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Voucher>
 */
class VoucherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => Str::upper(Str::random(10)),
            'order_id' => Order::factory(),
            'assigned_email' => fake()->safeEmail(),
            'redeemed_by' => null,
            'max_uses' => 1,
            'used_count' => 0,
            'redeemed_at' => null,
        ];
    }

    public function redeemedBy(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'assigned_email' => $user->email,
            'redeemed_by' => $user->id,
            'used_count' => 1,
            'redeemed_at' => now(),
        ]);
    }
}
