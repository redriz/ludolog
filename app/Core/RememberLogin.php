<?php

namespace App\Core;

use App\Models\RememberToken;

class RememberLogin
{
    private const COOKIE = 'ludolog_remember';
    private const DAYS = 30;

    public static function start(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        RememberToken::create($userId, $token, self::DAYS);
        self::sendCookie($token, time() + self::DAYS * 86400);
    }

    public static function restore(): void
    {
        $token = self::token();

        if ($token === null || isset($_SESSION['user_id'])) {
            return;
        }

        $userId = RememberToken::findUserId($token);

        if ($userId === null) {
            self::sendCookie('', 1);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    public static function stop(): void
    {
        $token = self::token();

        if ($token !== null) {
            RememberToken::delete($token);
            self::sendCookie('', 1);
        }
    }

    public static function isActive(): bool
    {
        return self::token() !== null;
    }

    private static function token(): ?string
    {
        $token = $_COOKIE[self::COOKIE] ?? null;

        return is_string($token) && $token !== '' ? $token : null;
    }

    private static function sendCookie(string $value, int $expires): void
    {
        setcookie(self::COOKIE, $value, [
            'expires' => $expires,
            'path' => '/',
            'secure' => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
