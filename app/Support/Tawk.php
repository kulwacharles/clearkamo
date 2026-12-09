<?php

namespace App\Support;

use App\Models\SiteContent;

/** Tawk.to live chat, set in Admin → Live Chat (or TAWK_* in .env). */
class Tawk
{
    /** Property and widget of a pasted Tawk.to link or script, or null. */
    public static function parse(?string $code): ?array
    {
        // A chat link, the widget code, or just "property/widget".
        return preg_match('~(?:embed\.tawk\.to/|tawk\.to/chat/|^\s*)([a-f0-9]{24})/([A-Za-z0-9]+)~', (string) $code, $match) ? [$match[1], $match[2]] : null;
    }

    public static function link(string $code): string
    {
        return ($ids = self::parse($code)) ? 'https://tawk.to/chat/'.implode('/', $ids) : '';
    }

    public static function ids(): ?array
    {
        if ($ids = self::parse(SiteContent::text('tawk_code'))) {
            return $ids;
        }

        return config('services.tawk.enabled') ? self::parse('tawk.to/chat/'.trim((string) config('services.tawk.property_id')).'/'.trim((string) config('services.tawk.widget_id'))) : null;
    }

    /** The chat visitors get: tawk, own or off. Our own chat stays until Tawk.to is connected. */
    public static function mode(): string
    {
        $mode = SiteContent::text('chat_mode');

        return $mode === 'tawk' && ! self::ids() ? 'own' : $mode;
    }
}
