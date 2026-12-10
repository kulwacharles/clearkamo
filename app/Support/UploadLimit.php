<?php

namespace App\Support;

/** The largest file this server accepts in one upload, in bytes (PHP and Livewire limits). */
class UploadLimit
{
    public static function bytes(): int
    {
        $limits = [
            self::toBytes((string) ini_get('upload_max_filesize')),
            self::toBytes((string) ini_get('post_max_size')),
            self::livewireMax(),
        ];

        return min(array_filter($limits, fn (int $bytes) => $bytes > 0) ?: [2 * 1024 * 1024]);
    }

    public static function toBytes(string $value): int
    {
        $value = trim($value);
        if ($value === '' || $value === '0') {
            return 0;
        }
        $number = (float) $value;

        return (int) match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }

    private static function livewireMax(): int
    {
        foreach ((array) config('livewire.temporary_file_upload.rules', []) as $rule) {
            if (is_string($rule) && str_starts_with($rule, 'max:')) {
                return (int) substr($rule, 4) * 1024;
            }
        }

        return 0;
    }
}
