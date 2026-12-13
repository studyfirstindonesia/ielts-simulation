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
            static::$event(function (Model $model) {
                if ($model->owningTestVersion()?->isContentLocked()) {
                    throw new DomainException(
                        'Konten tes yang sudah diterbitkan tidak bisa diubah. Duplikat tes untuk membuat versi baru.'
                    );
                }
            });
        }
    }
}
