<?php

namespace Database\Factories;

use App\Models\AttemptSection;
use App\Models\Evaluation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evaluation>
 */
class EvaluationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'attempt_section_id' => AttemptSection::factory(),
            'evaluator_id' => null,
            'source' => 'ai',
            'score_c1' => 6.0,
            'score_c2' => 6.5,
            'score_c3' => 6.0,
            'score_c4' => 6.5,
            'band_score' => 6.5,
            'feedback' => 'Feedback otomatis.',
        ];
    }

    public function human(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => 'human',
            'evaluator_id' => User::factory()->evaluator(),
            'feedback' => 'Feedback evaluator.',
        ]);
    }
}
