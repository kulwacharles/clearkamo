<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/** Escapes text and marks the searched words in it. */
class Highlight
{
    public static function mark(?string $text, string $term): HtmlString
    {
        $term = trim($term);
        if ($term === '') {
            return new HtmlString(e($text));
        }
        $parts = preg_split('/('.preg_quote($term, '/').')/iu', (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [(string) $text];

        return new HtmlString(implode('', array_map(fn (string $part, int $i) => $i % 2 ? '<mark>'.e($part).'</mark>' : e($part), $parts, array_keys($parts))));
    }
}
