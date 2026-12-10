<?php

namespace App\Support;

use App\Models\SiteContent;

/** Social media pages, set under Contact → Social Media in the admin. */
class Social
{
    /** key => [name, link setting, shown setting, example link, card photo setting, card text setting] */
    public const PLATFORMS = [
        'facebook' => ['Facebook', 'social_facebook_url', 'social_facebook_show', 'https://www.facebook.com/yourpage', 'social_facebook_photo', 'social_facebook_post'],
        'instagram' => ['Instagram', 'social_instagram_url', 'social_instagram_show', 'https://www.instagram.com/yourname', 'social_instagram_photo', 'social_instagram_post'],
        'linkedin' => ['LinkedIn', 'social_linkedin_url', 'social_linkedin_show', 'https://www.linkedin.com/company/yourcompany', 'social_linkedin_photo', 'social_linkedin_post'],
        'x' => ['X (Twitter)', 'social_x_url', 'social_x_show', 'https://x.com/yourname', 'social_x_photo', 'social_x_post'],
        'youtube' => ['YouTube', 'social_youtube_url', 'social_youtube_show', 'https://www.youtube.com/@yourchannel', 'social_youtube_photo', 'social_youtube_post'],
        'tiktok' => ['TikTok', 'social_tiktok_url', 'social_tiktok_show', 'https://www.tiktok.com/@yourname', 'social_tiktok_photo', 'social_tiktok_post'],
        'whatsapp' => ['WhatsApp', 'social_whatsapp_url', 'social_whatsapp_show', 'https://wa.me/255700000000 or a channel link', 'social_whatsapp_photo', 'social_whatsapp_post'],
        'threads' => ['Threads', 'social_threads_url', 'social_threads_show', 'https://www.threads.net/@yourname', 'social_threads_photo', 'social_threads_post'],
        'telegram' => ['Telegram', 'social_telegram_url', 'social_telegram_show', 'https://t.me/yourchannel', 'social_telegram_photo', 'social_telegram_post'],
        'pinterest' => ['Pinterest', 'social_pinterest_url', 'social_pinterest_show', 'https://www.pinterest.com/yourname', 'social_pinterest_photo', 'social_pinterest_post'],
        'snapchat' => ['Snapchat', 'social_snapchat_url', 'social_snapchat_show', 'https://www.snapchat.com/add/yourname', 'social_snapchat_photo', 'social_snapchat_post'],
    ];

    /** Pages switched on and with a link: [key => [name, url]], in the order above. */
    public static function links(): array
    {
        $links = [];
        foreach (self::PLATFORMS as $key => [$name, $url, $show]) {
            $link = trim(SiteContent::text($url));
            if (SiteContent::enabled($show) && self::valid($link)) {
                $links[$key] = [$name, $link];
            }
        }

        return $links;
    }

    /**
     * News & Updates cards: [key => [name, url, photo URL, text]]. A platform without
     * its own card photo borrows one of the website's photos, so no card is empty.
     */
    public static function cards(): array
    {
        $links = self::links();
        if (! $links) {
            return [];
        }

        $spare = \App\Models\GalleryPhoto::where('status', 'published')->orderBy('sort_order')->orderBy('id')->pluck('image')
            ->merge(\App\Models\Slider::where('status', 'published')->orderBy('sort_order')->orderBy('id')->pluck('image'))
            ->map(fn ($path) => Photo::url($path, 640))->filter()->unique()->values();

        $cards = [];
        $i = 0;
        foreach ($links as $key => [$name, $url]) {
            [, , , , $photoKey, $textKey] = self::PLATFORMS[$key];
            $photo = Photo::url(SiteContent::text($photoKey), 640) ?? ($spare->isNotEmpty() ? $spare[$i++ % $spare->count()] : null);
            $cards[$key] = [$name, $url, $photo, trim(SiteContent::text($textKey))];
        }

        return $cards;
    }

    public static function valid(string $url): bool
    {
        return (bool) preg_match('~^https?://[^\s/$.?#][^\s]*$~i', $url) && filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
