<?php

namespace Database\Factories;

use App\Models\Attempt;
use App\Models\AttemptSection;
use App\Models\TestSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttemptSection>
 */
class AttemptSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'attempt_id' => Attempt::factory(),
            'test_section_id' => TestSection::factory(),
            'raw_score' => null,
            'band_score' => null,
            'status' => 'pending',
        ];
    }
}
