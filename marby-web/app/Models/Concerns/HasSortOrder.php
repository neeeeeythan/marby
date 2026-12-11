<?php

namespace App\Models\Concerns;

/** New records go to the end of the list unless a sort order was given. */
trait HasSortOrder
{
    protected static function bootHasSortOrder(): void
    {
        static::creating(function ($model) {
            if (blank($model->sort_order)) {
                $model->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });
    }
}
