<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Follow
{
    public static function status(int $followerId, int $followedId): ?string
    {
        $stmt = Database::connection()->prepare(
            'SELECT status FROM follows WHERE follower_id = ? AND followed_id = ?'
        );
        $stmt->execute([$followerId, $followedId]);

        return $stmt->fetchColumn() ?: null;
    }

    public static function create(int $followerId, int $followedId, string $status): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT IGNORE INTO follows (follower_id, followed_id, status) VALUES (?, ?, ?)'
        );
        $stmt->execute([$followerId, $followedId, $status]);
    }

    public static function delete(int $followerId, int $followedId): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM follows WHERE follower_id = ? AND followed_id = ?'
        );
        $stmt->execute([$followerId, $followedId]);
    }

    public static function accept(int $followerId, int $followedId): bool
    {
        $stmt = Database::connection()->prepare(
            "UPDATE follows SET status = 'accepted' WHERE follower_id = ? AND followed_id = ? AND status = 'pending'"
        );
        $stmt->execute([$followerId, $followedId]);

        return $stmt->rowCount() === 1;
    }

    public static function acceptAll(int $userId): void
    {
        foreach (self::followers($userId, 'pending') as $follower) {
            $followerId = (int) $follower['id'];

            if (self::accept($followerId, $userId)) {
                Notification::acceptRequest($userId, $followerId);
                Notification::create($followerId, $userId, 'follow_accepted');
            }
        }
    }

    public static function followers(int $userId, string $status): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT users.id, users.username, users.avatar, users.is_private, follows.status
            FROM follows
            JOIN users ON users.id = follows.follower_id
            WHERE follows.followed_id = ? AND follows.status = ? AND users.deleted_at IS NULL
            ORDER BY follows.created_at DESC, users.username'
        );
        $stmt->execute([$userId, $status]);

        return $stmt->fetchAll();
    }

    public static function following(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT users.id, users.username, users.avatar, users.is_private, follows.status
            FROM follows
            JOIN users ON users.id = follows.followed_id
            WHERE follows.follower_id = ? AND users.deleted_at IS NULL
            ORDER BY follows.status = 'pending', follows.created_at DESC, users.username"
        );
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public static function statusesBy(int $followerId): array
    {
        $stmt = Database::connection()->prepare('SELECT followed_id, status FROM follows WHERE follower_id = ?');
        $stmt->execute([$followerId]);

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function countFollowing(int $userId): int
    {
        $stmt = Database::connection()->prepare(
            "SELECT COUNT(*)
            FROM follows
            JOIN users ON users.id = follows.followed_id
            WHERE follows.follower_id = ? AND follows.status = 'accepted' AND users.deleted_at IS NULL"
        );
        $stmt->execute([$userId]);

        return (int) $stmt->fetchColumn();
    }
}
