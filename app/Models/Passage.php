<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Passage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['title', 'content', 'source'];

    /** @param array<string, mixed> $options */
    public function save(array $options = []): bool
    {
        return $this->getConnection()->transaction(function () use ($options): bool {
            if ($this->exists) {
                TestVersion::query()->whereHas('sections.questionGroups', fn ($query) => $query->where('passage_id', $this->getKey()))
                    ->orderBy('id')->lockForUpdate()->get();
                static::query()->whereKey($this->getKey())->lockForUpdate()->firstOrFail();
            }

            return parent::save($options);
        }, 3);
    }

    public function questionGroups(): HasMany
    {
        return $this->hasMany(QuestionGroup::class);
    }

    public function isLocked(): bool
    {
        return $this->questionGroups()
            ->whereHas('testSection.testVersion', fn ($q) => $q->where('status', '!=', 'draft'))
            ->exists();
    }

    public function isInUse(): bool
    {
        return $this->questionGroups()->exists();
    }

    protected static function booted(): void
    {
        static::updating(function (Passage $passage) {
            if ($passage->isLocked()) {
                throw new DomainException('Passage ini dipakai tes yang sudah diterbitkan dan tidak bisa diubah.');
            }
        });

        static::deleting(function (Passage $passage) {
            if ($reason = $passage->deletionBlockedReason()) {
                throw new DomainException($reason);
            }
        });
    }

    public function deletionBlockedReason(): ?string
    {
        return $this->isInUse()
            ? 'Passage ini masih dipakai grup soal. Hapus atau ubah grup soal yang memakainya lebih dulu.'
            : null;
    }
}
