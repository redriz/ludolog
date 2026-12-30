<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Like
{
    public static function toggleReview(int $userId, int $reviewId): bool
    {
        $isLiked = self::toggle('review_likes', 'review_id', $userId, $reviewId);
        Ranking::refreshReviews();

        return $isLiked;
    }

    public static function toggleComment(int $userId, int $commentId): void
    {
        self::toggle('comment_likes', 'comment_id', $userId, $commentId);
    }

    public static function reviewIds(int $userId): array
    {
        return self::likedIds('review_likes', 'review_id', $userId);
    }

    public static function commentIds(int $userId): array
    {
        return self::likedIds('comment_likes', 'comment_id', $userId);
    }

    public static function reviewUsers(int $reviewId): array
    {
        return self::users('review_likes', 'review_id', $reviewId);
    }

    public static function commentUsers(int $commentId): array
    {
        return self::users('comment_likes', 'comment_id', $commentId);
    }

    private static function users(string $table, string $column, int $id): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT users.username, users.avatar, users.deleted_at
            FROM $table
            JOIN users ON users.id = $table.user_id
            WHERE $table.$column = ?
            ORDER BY users.deleted_at IS NOT NULL, users.username"
        );
        $stmt->execute([$id]);

        return $stmt->fetchAll();
    }

    private static function toggle(string $table, string $column, int $userId, int $id): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare("DELETE FROM $table WHERE user_id = ? AND $column = ?");
        $stmt->execute([$userId, $id]);

        if ($stmt->rowCount() > 0) {
            return false;
        }

        $stmt = $db->prepare("INSERT IGNORE INTO $table (user_id, $column) VALUES (?, ?)");
        $stmt->execute([$userId, $id]);

        return $stmt->rowCount() > 0;
    }

    private static function likedIds(string $table, string $column, int $userId): array
    {
        $stmt = Database::connection()->prepare("SELECT $column FROM $table WHERE user_id = ?");
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
