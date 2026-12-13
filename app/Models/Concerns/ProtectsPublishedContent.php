<?php

namespace App\Models\Concerns;

use App\Models\TestVersion;
use DomainException;
use Illuminate\Database\Eloquent\Model;

trait ProtectsPublishedContent
{
    abstract public function owningTestVersion(): ?TestVersion;

    public static function bootProtectsPublishedContent(): void
    {
        foreach (['creating', 'updating', 'deleting'] as $event) {
            static::$event(function (Model $model): void {
                $owners = [$model->owningTestVersion()];

                if ($model->exists) {
                    $owners[] = $model->newInstance([], true)
                        ->setRawAttributes($model->getRawOriginal())
                        ->owningTestVersion();
                }

                foreach ($owners as $owner) {
                    if ($owner?->isContentLocked()) {
                        throw new DomainException(
                            'Konten tes yang sudah diterbitkan tidak bisa diubah. Duplikat tes untuk membuat versi baru.'
                        );
                    }
                }
            });
        }
    }

    /** @param array<string, mixed> $options */
    public function save(array $options = []): bool
    {
        return $this->getConnection()->transaction(function () use ($options): bool {
            $this->lockOwningTestVersions();

            return parent::save($options);
        }, 3);
    }

    public function delete(): ?bool
    {
        return $this->getConnection()->transaction(function (): ?bool {
            $this->lockOwningTestVersions();

            return parent::delete();
        }, 3);
    }

    private function lockOwningTestVersions(): void
    {
        $ids = [$this->owningTestVersion()?->getKey()];

        if ($this->exists) {
            $ids[] = $this->newInstance([], true)->setRawAttributes($this->getRawOriginal())
                ->owningTestVersion()?->getKey();
        }

        TestVersion::query()->whereKey(array_filter($ids))->orderBy('id')->lockForUpdate()->get();
    }
}
