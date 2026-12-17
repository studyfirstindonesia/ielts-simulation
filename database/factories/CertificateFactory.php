<?php

namespace Database\Factories;

use App\Models\Attempt;
use App\Models\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'attempt_id' => Attempt::factory()->graded(),
            'serial_no' => 'IELTS-'.now()->format('Y').'-'.fake()->unique()->numerify('######'),
            'pdf_path' => 'certificates/'.Str::uuid().'.pdf',
            'issued_at' => now(),
            'revoked_at' => null,
        ];
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => ['revoked_at' => now()]);
    }
}
