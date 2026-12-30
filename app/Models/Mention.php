<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Mentions;
use PDO;

class Mention
{
    public static function syncReview(int $reviewId, int $authorId, string $body): array
    {
        return self::sync('review_mentions', 'review_id', $reviewId, $body, fn(int $userId): bool => $userId !== $authorId
            && (Follow::status($authorId, $userId) === 'accepted' || Follow::status($userId, $authorId) === 'accepted'));
    }

    public static function syncComment(int $commentId, string $body): array
    {
        return self::sync('comment_mentions', 'comment_id', $commentId, $body, fn(int $userId): bool => true);
    }

    public static function attachToReviews(array $reviews): array
    {
        return self::attach('review_mentions', 'review_id', $reviews);
    }

    public static function attachToComments(array $comments): array
    {
        return self::attach('comment_mentions', 'comment_id', $comments);
    }

    private static function sync(string $table, string $column, int $id, string $body, callable $isAllowed): array
    {
        $db = Database::connection();
        $stmt = $db->prepare("SELECT username, user_id FROM $table WHERE $column = ?");
        $stmt->execute([$id]);
        $saved = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        $previousIds = array_unique($saved);

        $usernames = array_slice(Mentions::usernames($body), 0, 20);
        $newUsernames = array_diff($usernames, array_keys($saved));
        $removedUsernames = array_diff(array_keys($saved), $usernames);
        $insert = $db->prepare("INSERT IGNORE INTO $table ($column, user_id, username) VALUES (?, ?, ?)");
        $delete = $db->prepare("DELETE FROM $table WHERE $column = ? AND username = ?");

        foreach (User::findByUsernames(array_values($newUsernames)) as $username => $user) {
            $userId = (int) $user['id'];

            if (in_array($userId, $previousIds, true) || $isAllowed($userId)) {
                $insert->execute([$id, $userId, (string) $username]);
                $saved[$username] = $userId;
            }
        }

        foreach ($removedUsernames as $username) {
            $delete->execute([$id, (string) $username]);
            unset($saved[$username]);
        }

        $currentIds = array_unique($saved);

        return [
            'added' => array_diff($currentIds, $previousIds),
            'removed' => array_diff($previousIds, $currentIds),
        ];
    }

    private static function attach(string $table, string $column, array $items): array
    {
        if (!$items) {
            return [];
        }

        $marks = implode(', ', array_fill(0, count($items), '?'));
        $stmt = Database::connection()->prepare(
            "SELECT $table.$column AS item_id, $table.username AS mentioned_as, users.username
            FROM $table
            JOIN users ON users.id = $table.user_id
            WHERE $table.$column IN ($marks) AND users.deleted_at IS NULL"
        );
        $stmt->execute(array_column($items, 'id'));
        $mentions = [];

        foreach ($stmt->fetchAll() as $row) {
            $mentions[$row['item_id']][$row['mentioned_as']] = $row['username'];
        }

        foreach ($items as &$item) {
            $item['mentions'] = $mentions[$item['id']] ?? [];
        }

        return $items;
    }
}
