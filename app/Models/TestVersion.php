<?php

namespace App\Models;

use App\Services\TestPublishValidator;
use DomainException;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TestVersion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['title', 'kind', 'access', 'status'];

    public const MODE_KINDS = [
        'practice' => 'mini',
        'simulation' => 'full',
    ];

    #[Scope]
    protected function availableForStudents(Builder $query): void
    {
        $query->where('status', 'published')->where('access', 'paid');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(TestSection::class)->orderBy('order_no');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function scopeFree(Builder $query): Builder
    {
        return $query->where('access', 'free');
    }

    protected static function booted(): void
    {
        static::saving(function (TestVersion $test) {
            if ($test->isDirty('status') && $test->status === 'published') {
                $problems = app(TestPublishValidator::class)->problems($test);

                if ($problems !== []) {
                    throw ValidationException::withMessages(['status' => $problems]);
                }
            }
        });

        static::updating(function (TestVersion $test) {
            $from = static::query()->whereKey($test->getKey())->value('status');

            if ($from === 'draft') {
                return;
            }

            if (array_diff(array_keys($test->getDirty()), ['status']) !== []) {
                throw new DomainException('Tes yang sudah diterbitkan tidak bisa diubah. Duplikat tes untuk membuat versi baru.');
            }

            $to = $test->status;
            $allowed = ($from === 'published' && $to === 'retired')
                || ($from === 'published' && $to === 'draft' && ! $test->hasAttempts());

            if ($to !== $from && ! $allowed) {
                throw new DomainException('Perubahan status ini tidak diizinkan.');
            }
        });

        static::deleting(function (TestVersion $test) {
            if ($reason = $test->deletionBlockedReason()) {
                throw new DomainException($reason);
            }
        });
    }

    public function hasAttempts(): bool
    {
        return DB::table('attempts')->where('test_version_id', $this->getKey())->exists();
    }

    public function isContentLocked(): bool
    {
        return $this->exists && ($this->status !== 'draft' || $this->hasAttempts());
    }

    /** @param array<string, mixed> $options */
    public function save(array $options = []): bool
    {
        return DB::transaction(function () use ($options): bool {
            if ($this->exists) {
                static::query()->whereKey($this->getKey())->lockForUpdate()->firstOrFail();
                Passage::query()->whereHas('questionGroups.testSection', fn (Builder $query): Builder => $query->where('test_version_id', $this->getKey()))
                    ->orderBy('id')->lockForUpdate()->get();
            }

            return parent::save($options);
        }, 3);
    }

    public function delete(): ?bool
    {
        return DB::transaction(function (): ?bool {
            static::query()->whereKey($this->getKey())->lockForUpdate()->firstOrFail();

            return parent::delete();
        }, 3);
    }

    public function duplicate(): TestVersion
    {
        return DB::transaction(function () {
            $copy = $this->replicate(['status']);
            $copy->title = $this->title.' (salinan)';
            $copy->status = 'draft';
            $copy->save();

            $sections = $this->sections()->with('questionGroups.passage', 'questionGroups.questions')->get();

            foreach ($sections as $section) {
                $newSection = $copy->sections()->create($section->only(['skill', 'order_no', 'duration_min']));

                foreach ($section->questionGroups as $group) {
                    $newPassage = $group->passage
                        ? Passage::create($group->passage->only(['title', 'content', 'source']))
                        : null;

                    $newGroup = $newSection->questionGroups()->create([
                        'passage_id' => $newPassage?->id,
                        'audio_id' => $group->audio_id,
                        'instruction' => $group->instruction,
                        'order_no' => $group->order_no,
                    ]);

                    foreach ($group->questions as $question) {
                        $newGroup->questions()->create(
                            $question->only(['type', 'body', 'options', 'answer_key', 'explanation', 'order_no'])
                        );
                    }
                }
            }

            return $copy;
        });
    }

    public function deletionBlockedReason(): ?string
    {
        return $this->hasAttempts()
            ? 'Tes ini sudah pernah dikerjakan, jadi tidak bisa dihapus agar riwayat dan hasil peserta tetap utuh. Arsipkan tes (retired) bila tidak ingin dipakai lagi.'
            : null;
    }

    public function isPractice(): bool
    {
        return $this->kind === self::MODE_KINDS['practice'];
    }

    public function usesAiReview(): bool
    {
        return $this->isPractice() || $this->access === 'free';
    }

    protected function kindLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->isPractice() ? 'Practice' : 'Simulation');
    }
}
