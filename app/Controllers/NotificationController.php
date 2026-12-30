<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\HeaderData;
use App\Models\Notification;

class NotificationController
{
    private const PER_PAGE = 30;

    public function index(): void
    {
        $userId = Auth::requireLogin('/notifications');
        $page = min(100, max(1, (int) ($_GET['pagina'] ?? 1)));
        $limit = $page * self::PER_PAGE;
        $notifications = Notification::latest($userId, $limit + 1);
        $hasMore = count($notifications) > $limit;
        $notifications = array_slice($notifications, 0, $limit);

        Notification::markAllRead($userId);
        HeaderData::$unreadCount = 0;

        require dirname(__DIR__) . '/Views/notifications/index.php';
    }

    public function markRead(): void
    {
        Notification::markAllRead(Auth::requireLogin('/notifications'));
        http_response_code(204);
    }
}
