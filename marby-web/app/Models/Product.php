<?php

namespace App\Models;

use App\Models\Concerns\CleansUpImage;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use CleansUpImage, HasImageUrl, HasSortOrder;

    protected $fillable = [
        'category_id', 'name', 'slug', 'unit', 'description', 'ingredients',
        'price', 'show_price', 'image', 'sort_order', 'is_active', 'legacy_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'show_price' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'legacy_id' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Price as shown to visitors, or null when it should stay hidden. */
    public function displayPrice(): ?string
    {
        if (! $this->show_price || $this->price === null) {
            return null;
        }

        return '₱'.number_format((float) $this->price, 2);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
