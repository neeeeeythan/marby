<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Resizes and compresses images on the server, then stores them on the public disk as WebP.
 */
class ImageOptimizer
{
    public const QUALITY = 82;

    /**
     * Store an admin upload.
     *
     * @return string Stored path on the public disk.
     */
    public static function store(UploadedFile $file, string $directory, int $maxSize = 1600): string
    {
        $path = trim($directory, '/').'/'.Str::lower(Str::ulid()).'.webp';

        try {
            self::save($file->get(), $path, $maxSize);

            return $path;
        } catch (Throwable $e) {
            // Unknown format or not enough memory: keep the original file rather than losing the upload.
            report($e);

            return $file->store(trim($directory, '/'), 'public');
        }
    }

    /**
     * Store a file from a local path under a fixed name (used by the legacy import).
     * Throws if the file is not a readable image.
     */
    public static function storeFromPath(string $source, string $path, int $maxSize = 1600): string
    {
        self::save((string) file_get_contents($source), $path, $maxSize);

        return $path;
    }

    private static function save(string $binary, string $path, int $maxSize): void
    {
        $image = ImageManager::usingDriver(Driver::class)
            ->decodeBinary($binary)
            ->orient()
            ->scaleDown($maxSize, $maxSize);

        Storage::disk('public')->put($path, (string) $image->encodeUsingFormat(Format::WEBP, quality: self::QUALITY));
    }
}
