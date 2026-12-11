<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['question_group_id', 'type', 'body', 'options', 'answer_key', 'explanation', 'order_no'];

    protected $casts = [
        'options' => 'array',
        'answer_key' => 'array',
    ];

    protected static function booted(): void
    {
        static::updating(function (Question $question): void {
            $testVersion = $question->questionGroup
                ?->testSection
                ?->testVersion;

            if ($testVersion?->isContentLocked()) {
                throw new \DomainException(
                    'Question dari test yang sudah dipublikasikan tidak dapat diubah.'
                );
            }
        });
    }

    public function questionGroup(): BelongsTo
    {
        return $this->belongsTo(QuestionGroup::class);
    }

    public function owningTestVersion(): ?TestVersion
    {
        return $this->questionGroup?->testSection?->testVersion;
    }
}
