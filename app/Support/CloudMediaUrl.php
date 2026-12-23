<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class CloudMediaUrl
{
    public static function url(string $disk, ?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if ($disk !== 'r2') {
            return Storage::disk($disk)->url($path);
        }

        $publicUrl = rtrim((string) config('filesystems.disks.r2.url'), '/');
        $endpoint = rtrim((string) config('filesystems.disks.r2.endpoint'), '/');

        if ($publicUrl !== '' && $publicUrl !== $endpoint
            && ! str_contains($publicUrl, 'r2.cloudflarestorage.com')) {
            return $publicUrl.'/'.$path;
        }

        return Storage::disk('r2')->temporaryUrl($path, now()->addHours(24));
    }
}
