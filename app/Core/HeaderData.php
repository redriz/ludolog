<?php

namespace App\Core;

use App\Models\Notification;

class HeaderData
{
    public static array $notifications = [];
    public static int $unreadCount = 0;

    public static function load(int $userId): void
    {
        self::$notifications = Notification::latest($userId, 10);
        self::$unreadCount = Notification::countUnread($userId);
    }
}
