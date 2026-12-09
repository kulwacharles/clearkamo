<?php

namespace App\Support;

use App\Models\SiteContent;

/** Social media pages, set under Contact → Social Media in the admin. */
class Social
{
    /** key => [name, link setting, shown setting, example link] */
    public const PLATFORMS = [
        'facebook' => ['Facebook', 'social_facebook_url', 'social_facebook_show', 'https://www.facebook.com/yourpage'],
        'instagram' => ['Instagram', 'social_instagram_url', 'social_instagram_show', 'https://www.instagram.com/yourname'],
        'linkedin' => ['LinkedIn', 'social_linkedin_url', 'social_linkedin_show', 'https://www.linkedin.com/company/yourcompany'],
        'x' => ['X (Twitter)', 'social_x_url', 'social_x_show', 'https://x.com/yourname'],
        'youtube' => ['YouTube', 'social_youtube_url', 'social_youtube_show', 'https://www.youtube.com/@yourchannel'],
        'tiktok' => ['TikTok', 'social_tiktok_url', 'social_tiktok_show', 'https://www.tiktok.com/@yourname'],
        'whatsapp' => ['WhatsApp', 'social_whatsapp_url', 'social_whatsapp_show', 'https://wa.me/255700000000 or a channel link'],
        'threads' => ['Threads', 'social_threads_url', 'social_threads_show', 'https://www.threads.net/@yourname'],
        'telegram' => ['Telegram', 'social_telegram_url', 'social_telegram_show', 'https://t.me/yourchannel'],
        'pinterest' => ['Pinterest', 'social_pinterest_url', 'social_pinterest_show', 'https://www.pinterest.com/yourname'],
        'snapchat' => ['Snapchat', 'social_snapchat_url', 'social_snapchat_show', 'https://www.snapchat.com/add/yourname'],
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

    public static function valid(string $url): bool
    {
        return (bool) preg_match('~^https?://[^\s/$.?#][^\s]*$~i', $url) && filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
