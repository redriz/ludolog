<?php

namespace App\Models;

use App\Core\Database;

class Review
{
    public static function findByUserAndGame(int $userId, int $gameId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM reviews WHERE user_id = ? AND game_id = ?'
        );
        $stmt->execute([$userId, $gameId]);

        return $stmt->fetch() ?: null;
    }

    public static function save(int $userId, int $gameId, string $status, ?int $rating, ?string $body): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO reviews (user_id, game_id, status, rating, body)
            VALUES (:user_id, :game_id, :status, :rating, :body) AS new
            ON DUPLICATE KEY UPDATE status = new.status, rating = new.rating, body = new.body'
        );
        $stmt->execute([
            'user_id' => $userId,
            'game_id' => $gameId,
            'status' => $status,
            'rating' => $rating,
            'body' => $body,
        ]);
    }
}
