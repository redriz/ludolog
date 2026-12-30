<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Notification
{
    public const MESSAGES = [
        'follow' => 'começou a seguir o seu perfil',
        'follow_request' => 'pediu para seguir o seu perfil',
        'follow_accepted' => 'aceitou o seu pedido para seguir',
        'review_like' => 'gostou da sua resenha de',
        'review_comment' => 'comentou a sua resenha de',
        'comment_reply' => 'respondeu ao seu comentário na resenha de',
        'comment_mention' => 'mencionou o seu perfil num comentário na resenha de',
        'review_mention' => 'mencionou o seu perfil numa resenha de',
    ];

    public static function create(int $userId, int $actorId, string $type, ?int $reviewId = null, ?int $commentId = null): void
    {
        if ($userId === $actorId) {
            return;
        }

        $stmt = Database::connection()->prepare(
            'INSERT INTO notifications (user_id, actor_id, type, review_id, comment_id) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $actorId, $type, $reviewId, $commentId]);
    }

    public static function delete(int $userId, int $actorId, string $type, ?int $reviewId = null): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM notifications WHERE user_id = ? AND actor_id = ? AND type = ? AND review_id <=> ?'
        );
        $stmt->execute([$userId, $actorId, $type, $reviewId]);
    }

    public static function acceptRequest(int $userId, int $actorId): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE notifications
            SET type = 'follow', read_at = COALESCE(read_at, NOW())
            WHERE user_id = ? AND actor_id = ? AND type = 'follow_request'"
        );
        $stmt->execute([$userId, $actorId]);
    }

    public static function latest(int $userId, int $limit): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT notifications.*, users.username, users.avatar, games.title,
                EXISTS (
                    SELECT 1 FROM follows
                    WHERE follows.follower_id = notifications.actor_id
                        AND follows.followed_id = notifications.user_id
                        AND follows.status = 'pending'
                ) AS is_pending
            FROM notifications
            JOIN users ON users.id = notifications.actor_id
            LEFT JOIN reviews ON reviews.id = notifications.review_id
            LEFT JOIN games ON games.id = reviews.game_id
            WHERE notifications.user_id = ? AND users.deleted_at IS NULL
            ORDER BY notifications.id DESC
            LIMIT ?"
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function countUnread(int $userId): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*)
            FROM notifications
            JOIN users ON users.id = notifications.actor_id
            WHERE notifications.user_id = ? AND notifications.read_at IS NULL AND users.deleted_at IS NULL'
        );
        $stmt->execute([$userId]);

        return (int) $stmt->fetchColumn();
    }

    public static function markAllRead(int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE notifications SET read_at = NOW() WHERE user_id = ? AND read_at IS NULL'
        );
        $stmt->execute([$userId]);
    }
}
