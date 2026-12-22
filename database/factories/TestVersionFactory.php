<?php

namespace Database\Factories;

use App\Models\TestVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestVersion>
 */
class TestVersionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'kind' => 'mini',
            'access' => 'free',
            'status' => 'draft',
        ];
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

    public function practice(): static
    {
        return $this->state(fn (array $attributes) => ['kind' => 'mini']);
    }

    public function simulation(): static
    {
        return $this->state(fn (array $attributes) => ['kind' => 'full', 'access' => 'paid']);
    }
}
