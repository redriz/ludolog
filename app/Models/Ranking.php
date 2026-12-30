<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Ranking
{
    public static function refresh(): void
    {
        self::refreshGames();
        self::refreshReviews();
    }

    public static function refreshGames(): void
    {
        $rows = Database::connection()->query(
            'SELECT games.id, games.rank_position,
                AVG(CASE WHEN users.is_private = 0 AND users.deleted_at IS NULL THEN reviews.rating END) AS score,
                MIN(reviews.created_at) AS first_review
            FROM games
            LEFT JOIN reviews ON reviews.game_id = games.id
            LEFT JOIN users ON users.id = reviews.user_id
            GROUP BY games.id
            ORDER BY score DESC, games.rank_position IS NULL, games.rank_position, first_review, games.id'
        )->fetchAll();

        self::savePositions($rows, 'UPDATE games SET rank_position = ? WHERE id = ?');
    }

    public static function refreshReviews(): void
    {
        $rows = Database::connection()->query(
            'SELECT reviews.id, reviews.rank_position,
                (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS score
            FROM reviews
            ORDER BY score DESC, reviews.rank_position IS NULL, reviews.rank_position, reviews.created_at, reviews.id'
        )->fetchAll();

        self::savePositions($rows, 'UPDATE reviews SET rank_position = ?, updated_at = updated_at WHERE id = ?');
    }

    public static function topGames(int $limit): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT games.igdb_id, games.title, games.cover_image_id,
                AVG(reviews.rating) AS score, COUNT(*) AS review_count
            FROM reviews
            JOIN users ON users.id = reviews.user_id
            JOIN games ON games.id = reviews.game_id
            WHERE users.is_private = 0 AND users.deleted_at IS NULL
            GROUP BY games.id
            ORDER BY score DESC, games.rank_position IS NULL, games.rank_position, games.id
            LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    private static function savePositions(array $rows, string $sql): void
    {
        $stmt = Database::connection()->prepare($sql);

        foreach ($rows as $index => $row) {
            $position = $index + 1;

            if ((int) $row['rank_position'] !== $position) {
                $stmt->execute([$position, $row['id']]);
            }
        }
    }
}
