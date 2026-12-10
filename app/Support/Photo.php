<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

/** Serves uploaded photos at sensible sizes. Originals are never changed. */
class Photo
{
    public const WIDTHS = [640, 1600];

    private const MAX_PIXELS = 60_000_000;

    /** URL of the resized copy, the original if there is none, or null if nothing was uploaded. */
    public static function url(?string $path, int $width = 640): ?string
    {
        $disk = Storage::disk('public');
        if (blank($path) || ! $disk->exists($path)) {
            return null;
        }

        $copy = self::copyPath($path, $width);
        $fresh = $disk->exists($copy) && $disk->lastModified($copy) >= $disk->lastModified($path);
        $use = $fresh ? $copy : $path;

        return asset('storage/'.implode('/', array_map('rawurlencode', explode('/', $use)))).'?v='.$disk->lastModified($use);
    }

    public static function resize(?string $path): bool
    {
        $disk = Storage::disk('public');
        if (blank($path) || ! $disk->exists($path) || ! function_exists('imagewebp')) {
            return false;
        }

        try {
            $info = @getimagesize($disk->path($path));
            if (! $info || $info[0] * $info[1] > self::MAX_PIXELS) {
                return false;
            }

            $limit = ini_get('memory_limit');
            if ($limit !== '-1') {
                ini_set('memory_limit', '768M');
            }
            $source = @imagecreatefromstring($disk->get($path));
            if (! $source) {
                return false;
            }
            imagepalettetotruecolor($source);

            foreach (self::WIDTHS as $width) {
                $image = $source;
                if (imagesx($source) > $width) {
                    $image = imagescale($source, $width);
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                }
                ob_start();
                $ok = imagewebp($image, null, 90);
                $bytes = ob_get_clean();
                if ($ok && $bytes !== '') {
                    $disk->put(self::copyPath($path, $width), $bytes);
                }
            }

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    /** @return list<string> */
    public static function copies(string $path): array
    {
        return array_map(fn (int $width) => self::copyPath($path, $width), self::WIDTHS);
    }

    private static function copyPath(string $path, int $width): string
    {
        return 'resized/'.$width.'/'.$path.'.webp';
    }
}
