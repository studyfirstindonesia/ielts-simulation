<?php

namespace Database\Factories;

use App\Models\Attempt;
use App\Models\TestVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attempt>
 */
class AttemptFactory extends Factory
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
            'user_package_id' => null,
            'test_version_id' => TestVersion::factory(),
            'access_type' => 'paid',
            'status' => 'preparing',
            'violation_count' => 0,
        ];
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ongoing',
            'started_at' => now()->subMinutes(20),
        ]);
    }

    public function graded(float $overallBand = 6.5): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'graded',
            'started_at' => now()->subHours(3),
            'finished_at' => now()->subHours(1),
            'overall_band' => $overallBand,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'draft']);
    }

    public function retired(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'retired']);
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => ['access' => 'free']);
    }
}
