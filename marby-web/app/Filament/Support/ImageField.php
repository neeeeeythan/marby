<?php

namespace App\Filament\Support;

use App\Support\ImageOptimizer;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/** Image upload field used across the admin: public disk, resized and compressed on save. */
class ImageField
{
    public static function make(string $name, string $directory, int $maxSize = 1600): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(10240)
            ->imageEditor()
            ->helperText('JPG, PNG or WebP, up to 10 MB. Large photos are resized and compressed automatically.')
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageOptimizer::store($file, $directory, $maxSize));
    }
}
