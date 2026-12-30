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
            'INSERT INTO users (username, email, password_hash, terms_accepted_at) VALUES (?, ?, ?, NOW())'
        );
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false
            && !str_ends_with(strtolower($email), '@ludo.log');
    }

    public static function deactivate(int $id): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE users SET email = CONCAT('deleted-', id, '@ludo.log'), deleted_at = NOW() WHERE id = ?"
        );
        $stmt->execute([$id]);
    }

    public static function isValidPassword(string $password): bool
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9\s]).{8,16}$/u', $password) === 1;
    }

    public static function updatePassword(int $id, string $password): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function update(int $id, string $username, string $email, bool $isPrivate): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET username = ?, email = ?, is_private = ? WHERE id = ?'
        );
        $stmt->execute([$username, $email, (int) $isPrivate, $id]);
    }

    public static function search(string $term): array
    {
        $term = addcslashes($term, '%_\\');
        $stmt = Database::connection()->prepare(
            'SELECT username, is_private FROM users
            WHERE username LIKE ? AND deleted_at IS NULL
            ORDER BY username LIKE ? DESC, username
            LIMIT 12'
        );
        $stmt->execute(["%$term%", "$term%"]);

        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByUsername(string $username): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE username = ? AND deleted_at IS NULL');
        $stmt->execute([$username]);

        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = ? AND deleted_at IS NULL');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }
}