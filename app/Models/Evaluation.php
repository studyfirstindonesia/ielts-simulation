<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['attempt_section_id', 'evaluator_id', 'source', 'score_c1', 'score_c2', 'score_c3', 'score_c4', 'band_score', 'feedback', 'deadline'];

    public function attemptSection(): BelongsTo
    {
        return $this->belongsTo(AttemptSection::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    protected function casts(): array
    {
        return [
            'score_c1' => 'decimal:1',
            'score_c2' => 'decimal:1',
            'score_c3' => 'decimal:1',
            'score_c4' => 'decimal:1',
            'band_score' => 'decimal:1',
            'deadline' => 'datetime',
        ];
    }
}
