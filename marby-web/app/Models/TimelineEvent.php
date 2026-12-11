<?php

namespace App\Models;

use App\Models\Concerns\CleansUpImage;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TimelineEvent extends Model
{
    use CleansUpImage, HasImageUrl, HasSortOrder;

    protected $fillable = ['year', 'title', 'description', 'image', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('year');
    }
}
