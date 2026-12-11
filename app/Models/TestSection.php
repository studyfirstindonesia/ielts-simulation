<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class TestSection extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'test_version_id',
        'skill',
        'order_no',
        'duration_min',
    ];

    protected static function booted(): void
    {
        static::updating(function (TestSection $section): void {
            $status = TestVersion::query()
                ->whereKey($section->test_version_id)
                ->value('status');

            if ($status === 'published') {
                throw new DomainException(
                    'Section dari test yang sudah dipublikasikan tidak dapat diubah.'
                );
            }
        });
    }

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
        return DB::table('attempts')->where('test_version_id', $this->getKey())->exists();
    }

    public function isContentLocked(): bool
    {
        return $this->exists && $this->status !== 'draft';
    }

    public function owningTestVersion(): ?TestVersion
    {
        return $this->testVersion;
    }
}
