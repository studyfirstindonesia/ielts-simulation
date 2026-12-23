<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class TestSection extends Model
{
    use HasFactory;
    use ProtectsPublishedContent;

    public $timestamps = false;

    protected $fillable = [
        'test_version_id',
        'skill',
        'order_no',
        'duration_min',
    ];

    public function testVersion(): BelongsTo
    {
        return $this->belongsTo(TestVersion::class);
    }

    public function questionGroups(): HasMany
    {
        return $this->hasMany(QuestionGroup::class)->orderBy('order_no');
    }

    public function hasAttempts(): bool
    {
        return DB::table('attempt_sections')->where('test_section_id', $this->getKey())->exists();
    }

    public function isContentLocked(): bool
    {
        return (bool) $this->owningTestVersion()?->isContentLocked();
    }

    public function owningTestVersion(): ?TestVersion
    {
        return $this->testVersion()->first();
    }

    public function criteriaLabels(): array
    {
        return match ($this->skill) {
            'writing' => [
                'Task Achievement / Response',
                'Coherence and Cohesion',
                'Lexical Resource',
                'Grammatical Range and Accuracy',
            ],
            'speaking' => [
                'Fluency and Coherence',
                'Lexical Resource',
                'Grammatical Range and Accuracy',
                'Pronunciation',
            ],
            default => [],
        };
    }
}
