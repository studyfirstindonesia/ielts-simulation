<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedContent;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    protected function correctAnswerText(): Attribute
    {
        return Attribute::get(fn (): ?string => self::stringifyAnswer($this->answer_key));
    }

    private static function stringifyAnswer(mixed $value): ?string
    {
        if ($value === null || $value === []) {
            return null;
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        if (! is_array($value)) {
            return null;
        }

        foreach (['answer', 'answers', 'correct', 'value'] as $key) {
            if (array_key_exists($key, $value)) {
                return self::stringifyAnswer($value[$key]);
            }
        }

        if (array_is_list($value)) {
            return collect($value)
                ->map(fn (mixed $item): ?string => self::stringifyAnswer($item))
                ->filter()
                ->implode(' / ');
        }

        return collect($value)
            ->map(fn (mixed $item, string|int $key): string => $key.': '.self::stringifyAnswer($item))
            ->implode(', ');
    }
}
