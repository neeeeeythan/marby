<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\Storage;

/** Copies a bundled sample image onto the public disk and returns its stored path. */
class SeedImage
{
    public static function store(string $file, string $folder): ?string
    {
        $source = database_path('seeders/images/'.$file);

        if (! is_file($source)) {
            return null;
        }

        $path = trim($folder, '/').'/'.$file;

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($source));
        }

        return $path;
    }
}
