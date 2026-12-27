<?php

namespace App\Models;

use App\Core\Database;

class User
{
    public static function exists(string $username, string $email): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT id FROM users WHERE username = ? OR email = ?'
        );
        $stmt->execute([$username, $email]);

        return $stmt->fetch() !== false;
    }

    public static function create(string $username, string $email, string $password): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }
}