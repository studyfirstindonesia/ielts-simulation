<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttemptSection extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'attempt_id',
        'test_section_id',
        'raw_score',
        'band_score',
        'status',
        'started_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'raw_score' => 'integer',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'band_score' => 'decimal:1',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    public function testSection(): BelongsTo
    {
        return $this->belongsTo(TestSection::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'pending' => 'Belum dikerjakan',
            'ongoing' => 'Sedang dikerjakan',
            'submitted' => in_array($this->testSection->skill, ['writing', 'speaking'], true)
                ? 'Menunggu evaluator'
                : 'Sedang dihitung',
            'graded' => 'Selesai dinilai',
            default => ucfirst((string) $this->status),
        });
    }

    protected function statusTone(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'graded' => 'green',
            'submitted' => 'amber',
            'ongoing' => 'blue',
            default => 'slate',
        });
    }

    public function displayedEvaluation(bool $usesAiReview): ?Evaluation
    {
        $human = $this->evaluations->firstWhere('source', 'human');

        if ($human !== null) {
            return $human;
        }

        return $usesAiReview ? $this->evaluations->firstWhere('source', 'ai') : null;
    }
}
