<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreConversion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'skill',
        'raw_score',
        'band_score',
    ];

    protected function casts(): array
    {
        return [
            'band_score' => 'decimal:1',
        ];
    }
}
