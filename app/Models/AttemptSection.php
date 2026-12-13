<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptSection extends Model
{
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
}