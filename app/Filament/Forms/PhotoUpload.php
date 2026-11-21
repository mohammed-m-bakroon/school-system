<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\FileUpload;

/**
 * Photo field for every panel form.
 *
 * Filament's `->image()` alone accepts any `image/*` type, which includes SVG.
 * An SVG can carry JavaScript, and uploads are served from /storage on the same
 * origin as /admin, so only raster formats that cannot run script are allowed.
 */
class PhotoUpload
{
    public const MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public static function make(string $directory, string $name = 'photo'): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->acceptedFileTypes(self::MIME_TYPES)
            ->disk('public')
            ->directory($directory)
            ->maxSize(2048)
            // Shrunk in the browser before upload: students download these
            // photos on every course list, often on a weak connection.
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('1200')
            ->automaticallyResizeImagesToHeight('1200')
            ->imageResizeUpscale(false);
    }
}
