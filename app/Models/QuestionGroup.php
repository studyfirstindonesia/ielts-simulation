<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionGroup extends Model
{
    use HasFactory;
    use ProtectsPublishedContent;

    public $timestamps = false;

    protected $fillable = ['test_section_id', 'passage_id', 'audio_id', 'instruction', 'order_no'];

    public function testSection(): BelongsTo
    {
        return $this->belongsTo(TestSection::class);
    }

    public function passage(): BelongsTo
    {
        return $this->belongsTo(Passage::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_no');
    }

    public function isContentLocked(): bool
    {
        return (bool) $this->owningTestVersion()?->isContentLocked();
    }

    public function owningTestVersion(): ?TestVersion
    {
        return $this->testSection()->first()?->owningTestVersion();
    }

    public function deletionBlockedReason(): ?string
    {
        return $this->isContentLocked()
            ? 'Grup soal ini milik tes yang sudah diterbitkan atau diarsipkan, jadi tidak bisa dihapus. Duplikat tesnya bila perlu perubahan.'
            : null;
    }
}
