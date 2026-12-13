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
}
