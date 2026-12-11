<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Key-value site settings. Read them through App\Support\Settings, which caches them.
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }
}
