<?php

namespace App\Models;

use App\Core\Database;

class RememberToken
{
    public static function create(int $userId, string $token, int $days): void
    {
        $connection = Database::connection();
        $connection->exec('DELETE FROM remember_tokens WHERE expires_at <= NOW()');

        $stmt = $connection->prepare(
            'INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? DAY))'
        );
        $stmt->execute([$userId, hash('sha256', $token), $days]);
    }

    public static function findUserId(string $token): ?int
    {
        $stmt = Database::connection()->prepare(
            'SELECT users.id FROM remember_tokens
            JOIN users ON users.id = remember_tokens.user_id
            WHERE remember_tokens.token_hash = ? AND remember_tokens.expires_at > NOW() AND users.deleted_at IS NULL'
        );
        $stmt->execute([hash('sha256', $token)]);
        $userId = $stmt->fetchColumn();

        return $userId === false ? null : (int) $userId;
    }

    public static function delete(string $token): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM remember_tokens WHERE token_hash = ?');
        $stmt->execute([hash('sha256', $token)]);
    }

    public static function deleteByUser(int $userId): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM remember_tokens WHERE user_id = ?');
        $stmt->execute([$userId]);
    }
}
