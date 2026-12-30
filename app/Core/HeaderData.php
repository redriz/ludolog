<?php

namespace App\Core;

use App\Models\Follow;
use App\Models\Notification;

class HeaderData
{
    public static array $notifications = [];
    public static int $unreadCount = 0;
    public static bool $isPrivate = false;
    public static bool $isAdmin = false;
    public static int $requestCount = 0;
    public static ?string $avatar = null;

    public static function load(array $user): void
    {
        $userId = (int) $user['id'];
        self::$notifications = Notification::latest($userId, 10);
        self::$unreadCount = Notification::countUnread($userId);
        self::$avatar = $user['avatar'];
        self::$isAdmin = (bool) $user['is_admin'];
        self::$isPrivate = (bool) $user['is_private'];
        self::$requestCount = self::$isPrivate ? count(Follow::followers($userId, 'pending')) : 0;
    }
}
