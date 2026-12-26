<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function diskName(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return (string) $file->storePublicly($directory, [
            'disk' => self::diskName(),
        ]);
    }

    public static function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(self::diskName())->url($path);
    }

    public static function delete(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        Storage::disk(self::diskName())->delete($path);
    }
}
