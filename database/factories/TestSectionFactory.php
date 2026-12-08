<?php

namespace Database\Factories;

use App\Models\TestSection;
use App\Models\TestVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestSection>
 */
class TestSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'test_version_id' => TestVersion::factory(),
            'skill' => 'reading',
            'order_no' => 1,
            'duration_min' => 20,
        ];
    }
}
