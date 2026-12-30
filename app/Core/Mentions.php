<?php

namespace App\Core;

class Mentions
{
    private const PATTERN = '/(?<![\w@])@(\w{3,30})(?!\w)/';

    public static function usernames(string $body): array
    {
        preg_match_all(self::PATTERN, $body, $matches);

        return array_values(array_unique(array_map('strtolower', $matches[1])));
    }

    public static function toHtml(string $body, array $users): string
    {
        return preg_replace_callback(self::PATTERN, function (array $match) use ($users): string {
            $user = $users[strtolower($match[1])] ?? null;

            if (!$user) {
                return $match[0];
            }

            return '<a href="/users/' . rawurlencode($user['username']) . '" class="relative pointer-events-auto font-semibold link link-hover text-accent">@'
                . htmlspecialchars($user['username']) . '</a>';
        }, htmlspecialchars($body));
    }
}
