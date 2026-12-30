<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Comment
{
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM comments WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByReview(int $reviewId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT comments.*, users.username, users.avatar, users.deleted_at,
                (SELECT COUNT(*) FROM comment_likes WHERE comment_likes.comment_id = comments.id) AS like_count
            FROM comments
            JOIN users ON users.id = comments.user_id
            WHERE comments.review_id = ?
            ORDER BY comments.created_at, comments.id'
        );
        $stmt->execute([$reviewId]);

        return Mention::attachToComments($stmt->fetchAll());
    }

    public static function findByUser(int $userId, int $limit): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT comments.id, comments.body, comments.created_at, games.title, users.username AS review_author
            FROM comments
            JOIN reviews ON reviews.id = comments.review_id
            JOIN games ON games.id = reviews.game_id
            JOIN users ON users.id = reviews.user_id
            WHERE comments.user_id = ?
            ORDER BY comments.created_at DESC, comments.id DESC
            LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function create(int $reviewId, int $userId, string $body, ?int $parentId = null): int
    {
        $db = Database::connection();
        $stmt = $db->prepare(
            'INSERT INTO comments (review_id, user_id, body, parent_id) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$reviewId, $userId, $body, $parentId]);

        return (int) $db->lastInsertId();
    }

    public static function update(int $id, string $body): void
    {
        $stmt = Database::connection()->prepare('UPDATE comments SET body = ? WHERE id = ?');
        $stmt->execute([$body, $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM comments WHERE id = ?');
        $stmt->execute([$id]);
    }
}
