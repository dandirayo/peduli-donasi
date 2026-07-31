<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    public static function storage(?string $path, string $fallback = 'images/noimage.png'): string
    {
        $cleanPath = trim((string) ($path ?: $fallback));

        if ($cleanPath === '') {
            $cleanPath = $fallback;
        }

        if (preg_match('/^https?:\/\//i', $cleanPath)) {
            return $cleanPath;
        }

        return Storage::url(str_replace('\\', '/', $cleanPath));
    }
}
