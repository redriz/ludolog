<?php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }

    public static function isValid(): bool
    {
        $sent = $_POST['csrf_token'] ?? '';

        return is_string($sent) && hash_equals(self::token(), $sent);
    }
}
