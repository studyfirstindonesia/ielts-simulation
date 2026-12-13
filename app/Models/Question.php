<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'question_group_id',
        'type',
        'body',
        'answer_key',
        'explanation',
        'order_no',
    ];

    protected function casts(): array
    {
        return [
            'answer_key' => 'array',
        ];
    }

    public function questionGroup(): BelongsTo
    {
        return $this->belongsTo(QuestionGroup::class);
    }
}