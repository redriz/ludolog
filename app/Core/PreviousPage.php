<?php

namespace App\Core;

class PreviousPage
{
    public static function path(string $fallback): string
    {
        $path = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?: '';

        if (preg_match('#^/(games/\d+|users/\w+|reviews/\d+)?$#D', $path)) {
            return $path;
        }

        return $fallback;
    }
}
