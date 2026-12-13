<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;
    use ProtectsPublishedContent;

    public $timestamps = false;

    protected $fillable = ['question_group_id', 'type', 'body', 'options', 'answer_key', 'explanation', 'order_no'];

    protected $casts = [
        'options' => 'array',
        'answer_key' => 'array',
    ];

    public function questionGroup(): BelongsTo
    {
        return $this->belongsTo(QuestionGroup::class);
    }

    public function owningTestVersion(): ?TestVersion
    {
        return $this->questionGroup()->first()?->owningTestVersion();
    }
}
