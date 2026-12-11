<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Deletes the old image file when it is replaced or its record is deleted,
 * unless another record in the same table still uses that file.
 */
trait CleansUpImage
{
    protected static function bootCleansUpImage(): void
    {
        static::updated(function ($model) {
            if ($model->wasChanged('image')) {
                static::deleteImageIfUnused($model->getOriginal('image'));
            }
        });

        static::deleted(fn ($model) => static::deleteImageIfUnused($model->image));
    }

    protected static function deleteImageIfUnused(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'http')) {
            return;
        }

        if (static::query()->where('image', $path)->exists()) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
