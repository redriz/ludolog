<?php

namespace App\Core;

class Avatar
{
    public static function url(?string $filename): ?string
    {
        return $filename === null ? null : '/uploads/avatars/' . rawurlencode($filename);
    }

    public static function html(string $name, ?string $filename, string $class = 'size-10'): string
    {
        $url = self::url($filename);

        if ($url !== null) {
            return '<img src="' . htmlspecialchars($url) . '" alt="" draggable="false" class="avatar-picture ' . $class
                . ' shrink-0 rounded-full object-cover bg-base-300">';
        }

        $letter = htmlspecialchars(mb_strtoupper(mb_substr($name, 0, 1)));

        return '<span class="avatar-picture ' . $class . ' shrink-0 rounded-full grid place-items-center bg-base-300" aria-hidden="true">'
            . $letter . '</span>';
    }
}
