<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\QuestionGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question_group_id' => QuestionGroup::factory(),
            'type' => 'mcq',
            'body' => fake()->sentence().'?',
            'options' => [
                ['key' => 'A', 'text' => 'Option A'],
                ['key' => 'B', 'text' => 'Option B'],
                ['key' => 'C', 'text' => 'Option C'],
                ['key' => 'D', 'text' => 'Option D'],
            ],
            'answer_key' => ['answers' => ['B']],
            'explanation' => fake()->sentence(),
            'order_no' => 1,
        ];
    }

    public function fill(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'fill',
            'body' => 'The author was born in _____.',
            'options' => null,
            'answer_key' => ['answers' => ['London', 'london']],
        ]);
    }
}
