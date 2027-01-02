<?php

namespace App\Services;

use GdImage;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageUploader
{
    private const DISK = 'public';

    /**
     * Proses gambar upload lalu simpan. Mengembalikan path relatif untuk disimpan di database.
     * Kalau $thumbWidth diisi, versi kecilnya disimpan di <folder>/thumbs/<nama-file-sama>.
     */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600, ?int $thumbWidth = null): string
    {
        // Foto HP besar butuh memori saat diproses
        @ini_set('memory_limit', '256M');

        $image = $this->load($file);
        $image = $this->fixOrientation($image, $file);

        // Nama acak: nama asli dari pengguna tidak pernah dipakai
        $name = strtolower((string) Str::ulid());
        $directory = trim($directory, '/');

        [$binary, $extension] = $this->encode($this->shrink($image, $maxWidth));
        $path = $directory . '/' . $name . '.' . $extension;
        $this->disk()->put($path, $binary);

        if ($thumbWidth) {
            // Thumbnail dibuat dari gambar asli, bukan dari versi yang sudah diperkecil
            [$thumbBinary] = $this->encode($this->shrink($image, $thumbWidth));
            $this->disk()->put(self::thumbPath($path), $thumbBinary);
        }

        return $path;
    }

    // Menghapus gambar beserta thumbnail-nya (kalau ada)
    public function delete(?string $path): void
    {
        if ($path) {
            $this->disk()->delete([$path, self::thumbPath($path)]);
        }
    }

    // projects/abc.webp  ->  projects/thumbs/abc.webp
    public static function thumbPath(string $path): string
    {
        return dirname($path) . '/thumbs/' . basename($path);
    }

    private function load(UploadedFile $file): GdImage
    {
        $path = $file->getRealPath();
        $info = @getimagesize($path);

        $image = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default        => false,
        };

        if (! $image) {
            throw new RuntimeException('File gambar tidak bisa dibaca. Gunakan JPG, PNG, atau WebP.');
        }

        // WebP tidak mendukung gambar berpalet (sebagian PNG), jadi ubah ke warna penuh
        imagepalettetotruecolor($image);

        return $image;
    }

    private function fixOrientation(GdImage $image, UploadedFile $file): GdImage
    {
        // Foto dari HP menyimpan arah rotasi di data EXIF; tanpa ini foto bisa tampil miring
        if (! function_exists('exif_read_data') || $file->getMimeType() !== 'image/jpeg') {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());

        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        return imagerotate($image, $angle, 0) ?: $image;
    }

    private function shrink(GdImage $image, int $maxWidth): GdImage
    {
        // Hanya memperkecil, tidak pernah memperbesar
        if (imagesx($image) <= $maxWidth) {
            return $image;
        }

        return imagescale($image, $maxWidth, -1, IMG_BICUBIC) ?: $image;
    }

    private function encode(GdImage $image): array
    {
        // Pertahankan transparansi (untuk PNG)
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($image, null, 82);
            $extension = 'webp';
        } else {
            imagejpeg($image, null, 85);
            $extension = 'jpg';
        }
        $binary = ob_get_clean();

        return [$binary, $extension];
    }

    private function disk(): FilesystemAdapter
    {
        return Storage::disk(self::DISK);
    }
}