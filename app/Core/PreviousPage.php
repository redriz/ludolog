<?php

namespace App\Core;

class PreviousPage
{
    public static function path(string $fallback): string
    {
        $url = parse_url($_SERVER['HTTP_REFERER'] ?? '') ?: [];
        $path = $url['path'] ?? '';

        if (preg_match('#^/(admin/users/\d+|games/\d+|users/\w+(?:/followers|/following)?|reviews/\d+|feed/following|rankings|rankings/reviews|notifications|followers|following|follow-requests)?$#D', $path)) {
            parse_str($url['query'] ?? '', $query);
            $page = (int) ($query['pagina'] ?? 1);

            return $page > 1 ? "$path?pagina=$page" : $path;
        }

        return $fallback;
    }
}
