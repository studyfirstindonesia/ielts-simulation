<?php

namespace Database\Factories;

use App\Models\Passage;
use App\Models\QuestionGroup;
use App\Models\TestSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuestionGroup>
 */
class QuestionGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'test_section_id' => TestSection::factory(),
            'passage_id' => Passage::factory(),
            'audio_id' => null,
            'instruction' => 'Choose the correct letter, A, B, C or D.',
            'order_no' => 1,
        ];
    }
}
