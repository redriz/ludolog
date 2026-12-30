<?php

namespace App\Models;

use App\Core\Database;

class User
{
    public static function exists(string $username, string $email, int $exceptId = 0): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ?'
        );
        $stmt->execute([$username, $email, $exceptId]);

        return $stmt->fetch() !== false;
    }

    public static function create(string $username, string $email, string $password): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function update(int $id, string $username, string $email, bool $isPrivate): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET username = ?, email = ?, is_private = ? WHERE id = ?'
        );
        $stmt->execute([$username, $email, (int) $isPrivate, $id]);
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByUsername(string $username): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);

        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }
}