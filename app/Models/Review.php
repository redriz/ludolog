<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Review
{
    public const STATUSES = [
        'want' => 'Quero jogar',
        'playing' => 'A jogar',
        'finished' => 'Terminado',
    ];

    public static function isVisibleTo(array $review, int $userId): bool
    {
        $ownerId = (int) $review['user_id'];

        return !$review['is_private']
            || $ownerId === $userId
            || Follow::status($userId, $ownerId) === 'accepted';
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar, users.is_private, games.igdb_id, games.title, games.cover_image_id,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            JOIN games ON games.id = reviews.game_id
            WHERE reviews.id = ? AND users.deleted_at IS NULL'
        );
        $stmt->execute([$id]);

        return Mention::attachToReviews($stmt->fetchAll())[0] ?? null;
    }

    public static function findAny(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.id, reviews.user_id, reviews.game_id, games.igdb_id
            FROM reviews
            JOIN games ON games.id = reviews.game_id
            WHERE reviews.id = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByUserAndGame(int $userId, int $gameId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar,
                (SELECT COUNT(*) FROM comments WHERE comments.review_id = reviews.id) AS comment_count,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            WHERE reviews.user_id = ? AND reviews.game_id = ?'
        );
        $stmt->execute([$userId, $gameId]);

        return Mention::attachToReviews($stmt->fetchAll())[0] ?? null;
    }

    public static function findByGame(int $gameId, int $viewerId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar,
                (SELECT COUNT(*) FROM comments WHERE comments.review_id = reviews.id) AS comment_count,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            WHERE reviews.game_id = ?
                AND reviews.user_id <> ?
                AND reviews.body IS NOT NULL
                AND (users.is_private = 0 OR EXISTS (
                    SELECT 1 FROM follows
                    WHERE follows.follower_id = ? AND follows.followed_id = users.id AND follows.status = \'accepted\'
                ))
                AND users.deleted_at IS NULL
            ORDER BY reviews.created_at DESC, reviews.id DESC'
        );
        $stmt->execute([$gameId, $viewerId, $viewerId]);

        return Mention::attachToReviews($stmt->fetchAll());
    }

    public static function recent(int $viewerId, int $limit): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar, games.igdb_id, games.title, games.cover_image_id,
                (SELECT COUNT(*) FROM comments WHERE comments.review_id = reviews.id) AS comment_count,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            JOIN games ON games.id = reviews.game_id
            WHERE reviews.body IS NOT NULL
                AND (users.is_private = 0 OR users.id = ? OR EXISTS (
                    SELECT 1 FROM follows
                    WHERE follows.follower_id = ? AND follows.followed_id = users.id AND follows.status = \'accepted\'
                ))
                AND users.deleted_at IS NULL
            ORDER BY reviews.created_at DESC, reviews.id DESC
            LIMIT ?'
        );
        $stmt->bindValue(1, $viewerId, PDO::PARAM_INT);
        $stmt->bindValue(2, $viewerId, PDO::PARAM_INT);
        $stmt->bindValue(3, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return Mention::attachToReviews($stmt->fetchAll());
    }

    public static function fromFollowing(int $viewerId, int $limit): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar, games.igdb_id, games.title, games.cover_image_id,
                (SELECT COUNT(*) FROM comments WHERE comments.review_id = reviews.id) AS comment_count,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            JOIN games ON games.id = reviews.game_id
            JOIN follows ON follows.followed_id = users.id AND follows.follower_id = ? AND follows.status = \'accepted\'
            WHERE reviews.body IS NOT NULL AND users.deleted_at IS NULL
            ORDER BY reviews.created_at DESC, reviews.id DESC
            LIMIT ?'
        );
        $stmt->bindValue(1, $viewerId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return Mention::attachToReviews($stmt->fetchAll());
    }

    public static function mostLiked(int $limit): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar, games.igdb_id, games.title, games.cover_image_id,
                (SELECT COUNT(*) FROM comments WHERE comments.review_id = reviews.id) AS comment_count,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            JOIN games ON games.id = reviews.game_id
            WHERE users.is_private = 0 AND users.deleted_at IS NULL
                AND reviews.id IN (
                    SELECT ranked.id FROM (
                        SELECT candidates.id, ROW_NUMBER() OVER (
                            PARTITION BY candidates.user_id
                            ORDER BY candidates.likes DESC, candidates.rank_position IS NULL, candidates.rank_position, candidates.id
                        ) AS place
                        FROM (
                            SELECT reviews.id, reviews.user_id, reviews.rank_position,
                                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS likes
                            FROM reviews
                        ) AS candidates
                    ) AS ranked
                    WHERE ranked.place = 1
                )
            HAVING like_count > 0
            ORDER BY like_count DESC, reviews.rank_position IS NULL, reviews.rank_position, reviews.id
            LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return Mention::attachToReviews($stmt->fetchAll());
    }

    public static function findByUser(int $userId, int $limit): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT reviews.*, users.username, users.avatar, games.igdb_id, games.title, games.cover_image_id,
                (SELECT COUNT(*) FROM comments WHERE comments.review_id = reviews.id) AS comment_count,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS like_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            JOIN games ON games.id = reviews.game_id
            WHERE reviews.user_id = ?
            ORDER BY reviews.created_at DESC, reviews.id DESC
            LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return Mention::attachToReviews($stmt->fetchAll());
    }

    public static function save(int $userId, int $gameId, string $status, int $rating, ?string $body): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO reviews (user_id, game_id, status, rating, body)
            VALUES (:user_id, :game_id, :status, :rating, :body)
            ON DUPLICATE KEY UPDATE status = :new_status, rating = :new_rating, body = :new_body'
        );
        $stmt->execute([
            'user_id' => $userId,
            'game_id' => $gameId,
            'status' => $status,
            'rating' => $rating,
            'body' => $body,
            'new_status' => $status,
            'new_rating' => $rating,
            'new_body' => $body,
        ]);
        Ranking::refresh();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM reviews WHERE id = ?');
        $stmt->execute([$id]);
        Ranking::refresh();
    }
}
