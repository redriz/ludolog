<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public const RELATIONS = [
        1 => 'Seguem-se mutuamente',
        2 => 'Autor da resenha',
        3 => 'Segue este perfil',
        4 => 'Segue o seu perfil',
        5 => 'Perfil público',
        6 => 'Perfil privado',
    ];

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
            "UPDATE users SET email = CONCAT('deleted-', id, '@ludo.log'), avatar = NULL, deleted_at = NOW() WHERE id = ?"
        );
        $stmt->execute([$id]);
        RememberToken::deleteByUser($id);
        Ranking::refreshGames();
    }

    public static function status(array $user): string
    {
        if ($user['deleted_at'] === null) {
            return 'active';
        }

        return str_ends_with($user['email'], '@ludo.log') ? 'deleted' : 'disabled';
    }

    public static function disable(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET deleted_at = NOW() WHERE id = ?');
        $stmt->execute([$id]);
        RememberToken::deleteByUser($id);
        Ranking::refreshGames();
    }

    public static function enable(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET deleted_at = NULL WHERE id = ?');
        $stmt->execute([$id]);
        Ranking::refreshGames();
    }

    public static function setPrivate(int $id, bool $isPrivate): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET is_private = ? WHERE id = ?');
        $stmt->execute([(int) $isPrivate, $id]);
        Ranking::refreshGames();
    }

    public static function updateIdentity(int $id, string $username, string $email): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET username = ?, email = ? WHERE id = ?');
        $stmt->execute([$username, $email, $id]);
    }

    public static function adminList(string $term, int $limit): array
    {
        $term = '%' . addcslashes($term, '%_\\') . '%';
        $stmt = Database::connection()->prepare(
            'SELECT users.id, users.username, users.email, users.avatar, users.is_admin, users.deleted_at,
                (SELECT COUNT(*) FROM reviews WHERE reviews.user_id = users.id) AS review_count,
                (SELECT COUNT(*) FROM comments WHERE comments.user_id = users.id) AS comment_count
            FROM users
            WHERE users.username LIKE ? OR users.email LIKE ?
            ORDER BY users.created_at DESC, users.id DESC
            LIMIT ?'
        );
        $stmt->bindValue(1, $term);
        $stmt->bindValue(2, $term);
        $stmt->bindValue(3, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function findAny(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findDisabledByLogin(string $login): ?array
    {
        $column = str_contains($login, '@') ? 'email' : 'username';
        $stmt = Database::connection()->prepare("SELECT * FROM users WHERE $column = ? AND deleted_at IS NOT NULL");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        return $user && self::status($user) === 'disabled' ? $user : null;
    }

    public static function isValidPassword(string $password): bool
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9\s]).{8,16}$/u', $password) === 1;
    }

    public static function updatePassword(int $id, string $password): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
        RememberToken::deleteByUser($id);
    }

    public static function update(int $id, string $username, string $email, bool $isPrivate): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET username = ?, email = ?, is_private = ? WHERE id = ?'
        );
        $stmt->execute([$username, $email, (int) $isPrivate, $id]);
        Ranking::refreshGames();
    }

    public static function updateAvatar(int $id, ?string $filename): void
    {
        $stmt = Database::connection()->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        $stmt->execute([$filename, $id]);
    }

    public static function updateBackground(int $id, ?int $gameId, ?string $imageId): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET background_game_id = ?, background_image_id = ? WHERE id = ?'
        );
        $stmt->execute([$gameId, $imageId, $id]);
    }

    public static function removeGameBackground(int $id, int $gameId): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET background_game_id = NULL, background_image_id = NULL WHERE id = ? AND background_game_id = ?'
        );
        $stmt->execute([$id, $gameId]);
    }

    public static function search(string $term): array
    {
        $term = addcslashes($term, '%_\\');
        $stmt = Database::connection()->prepare(
            'SELECT username, avatar, is_private FROM users
            WHERE username LIKE ? AND deleted_at IS NULL
            ORDER BY username LIKE ? DESC, username
            LIMIT 12'
        );
        $stmt->execute(["%$term%", "$term%"]);

        return $stmt->fetchAll();
    }

    public static function mentionSuggestions(int $userId, int $authorId, string $term, int $maxPriority = 5): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT users.username, users.avatar,
                CASE
                    WHEN following.status IS NOT NULL AND follower.status IS NOT NULL THEN 1
                    WHEN users.id = :author_id THEN 2
                    WHEN following.status IS NOT NULL THEN 3
                    WHEN follower.status IS NOT NULL THEN 4
                    WHEN users.is_private = 0 THEN 5
                    ELSE 6
                END AS priority
            FROM users
            LEFT JOIN follows AS following
                ON following.follower_id = :user_id AND following.followed_id = users.id AND following.status = 'accepted'
            LEFT JOIN follows AS follower
                ON follower.follower_id = users.id AND follower.followed_id = :same_user_id AND follower.status = 'accepted'
            WHERE users.username LIKE :term AND users.id <> :own_id AND users.deleted_at IS NULL
            HAVING priority <= :max_priority OR (:allow_exact = 1 AND username = :exact_term)
            ORDER BY priority, username
            LIMIT 6"
        );
        $stmt->execute([
            'author_id' => $authorId,
            'user_id' => $userId,
            'same_user_id' => $userId,
            'own_id' => $userId,
            'term' => addcslashes($term, '%_\\') . '%',
            'exact_term' => $term,
            'max_priority' => $maxPriority,
            'allow_exact' => $maxPriority === 5 ? 1 : 0,
        ]);

        return $stmt->fetchAll();
    }

    public static function findByUsernames(array $usernames): array
    {
        if (!$usernames) {
            return [];
        }

        $marks = implode(', ', array_fill(0, count($usernames), '?'));
        $stmt = Database::connection()->prepare(
            "SELECT id, username FROM users WHERE username IN ($marks) AND deleted_at IS NULL"
        );
        $stmt->execute($usernames);
        $users = [];

        foreach ($stmt->fetchAll() as $user) {
            $users[strtolower($user['username'])] = $user;
        }

        return $users;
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

    public static function findByLogin(string $login): ?array
    {
        return str_contains($login, '@') ? self::findByEmail($login) : self::findByUsername($login);
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = ? AND deleted_at IS NULL');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }
}