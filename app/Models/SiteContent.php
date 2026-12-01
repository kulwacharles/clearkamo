<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Texts managed in the admin menu screens, with defaults from config/clearkamo.php. */
class SiteContent extends Model
{
    protected $fillable = ['key', 'value'];

    /** @return array<string, array{0: string, 1: string, 2: string, 3?: bool}> */
    public static function fields(): array
    {
        return array_merge(...array_map(fn (array $groups) => array_merge(...array_values($groups)), array_values(config('clearkamo.content'))));
    }

    public static function values(): array
    {
        if (! app()->bound('site-content.values')) {
            $defaults = array_map(fn (array $field) => $field[2], static::fields());
            $saved = static::query()->pluck('value', 'key')->map(fn ($value) => (string) $value)->all();
            app()->instance('site-content.values', array_merge($defaults, array_intersect_key($saved, $defaults)));
        }

        return app('site-content.values');
    }

    /** @param array<string, string|int> $replace values for words such as :count */
    public static function text(string $key, array $replace = []): string
    {
        $text = static::values()[$key] ?? '';

        return $replace ? strtr($text, array_combine(array_map(fn ($word) => ':'.$word, array_keys($replace)), array_map('strval', $replace))) : $text;
    }

    public static function lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', static::text($key)))));
    }

    /** Choices for an admin select, keeping values already in use that were later taken off the list. */
    public static function choices(string $key, ?string ...$inUse): array
    {
        return array_values(array_unique([...static::lines($key), ...array_filter($inUse, 'filled')]));
    }

    /** Lines written as "Name | Value". */
    public static function pairs(string $key): array
    {
        return array_map(fn (string $line) => array_pad(array_map('trim', explode('|', $line, 2)), 2, ''), static::lines($key));
    }

    public static function enabled(string $key): bool
    {
        return static::text($key) === '1';
    }

    public static function number(string $key): int
    {
        return max(1, (int) static::text($key));
    }

    public static function put(array $values): void
    {
        foreach (array_intersect_key($values, static::fields()) as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => is_bool($value) ? (string) (int) $value : trim((string) $value)]);
        }
        app()->forgetInstance('site-content.values');
    }
}
