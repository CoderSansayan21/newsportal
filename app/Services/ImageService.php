<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    private const DISK = 'public';

    /**
     * Upload-a WebP ah maathi, resize panni save pannum. Thumbnail kooda.
     * Return: storage path (e.g. articles/abc.webp)
     */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1200): string
    {
        $path = $directory.'/'.Str::uuid().'.webp';
        $source = $file->getRealPath();

        $full = Image::decode($source)->scaleDown(width: $maxWidth)->encodeUsingFileExtension('webp', quality: 80);
        $thumb = Image::decode($source)->cover(400, 225)->encodeUsingFileExtension('webp', quality: 75);

        Storage::disk(self::DISK)->put($path, (string) $full);
        Storage::disk(self::DISK)->put(self::thumbPath($path), (string) $thumb);

        return $path;
    }

    public function storeFavicon(UploadedFile $file): string
    {
        $extension = match ($file->getMimeType()) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'ico',
        };
        $path = 'branding/'.Str::uuid().'.'.$extension;

        Storage::disk(self::DISK)->putFileAs('branding', $file, basename($path));

        return $path;
    }

    /** Main image + thumbnail rendaiyum delete pannum. Null / external URL na onnum pannaadhu. */
    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk(self::DISK)->delete([$path, self::thumbPath($path)]);
    }

    public static function thumbPath(string $path): string
    {
        return dirname($path).'/thumbs/'.basename($path);
    }

    /** Browser ku URL. Seed data la external URL irukkum, adhai apdiye return pannum. */
    public static function url(?string $path, bool $thumb = false): ?string
    {
        return match (true) {
            ! $path => null,
            str_starts_with($path, 'http') => $path,
            default => Storage::disk(self::DISK)->url($thumb ? self::thumbPath($path) : $path),
        };
    }
}
