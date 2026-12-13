<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionGroup extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'test_section_id',
        'passage_id',
        'audio_id',
        'instruction',
        'order_no',
    ];

    public function testSection(): BelongsTo
    {
        return $this->belongsTo(TestSection::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_no');
    }
}