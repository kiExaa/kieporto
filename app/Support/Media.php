<?php

namespace App\Support;

use App\Services\ImageUploader;
use Illuminate\Support\Facades\Storage;

class Media
{
    // asset() mengikuti alamat yang sedang dibuka (localhost, kieporto.test, atau domain hosting)
    public static function url(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }

    // Alamat thumbnail; kalau thumbnail tidak ada, pakai gambar utama
    public static function thumbUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $thumb = ImageUploader::thumbPath($path);

        return Storage::disk('public')->exists($thumb)
            ? asset('storage/' . $thumb)
            : asset('storage/' . $path);
    }
}