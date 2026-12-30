<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Mentions;
use PDO;

class ReviewMention
{
    public static function sync(int $reviewId, int $authorId, string $body): array
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT user_id FROM review_mentions WHERE review_id = ?');
        $stmt->execute([$reviewId]);
        $currentIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $allowedIds = [];

        foreach (User::findByUsernames(array_slice(Mentions::usernames($body), 0, 20)) as $user) {
            $userId = (int) $user['id'];
            $isAllowed = in_array($userId, $currentIds, true)
                || Follow::status($authorId, $userId) === 'accepted'
                || Follow::status($userId, $authorId) === 'accepted';

            if ($userId !== $authorId && $isAllowed) {
                $allowedIds[] = $userId;
            }
        }

        $added = array_diff($allowedIds, $currentIds);
        $removed = array_diff($currentIds, $allowedIds);
        $insert = $db->prepare('INSERT IGNORE INTO review_mentions (review_id, user_id) VALUES (?, ?)');
        $delete = $db->prepare('DELETE FROM review_mentions WHERE review_id = ? AND user_id = ?');

        foreach ($added as $userId) {
            $insert->execute([$reviewId, $userId]);
        }

        foreach ($removed as $userId) {
            $delete->execute([$reviewId, $userId]);
        }

        return ['added' => $added, 'removed' => $removed];
    }

    public static function attach(array $reviews): array
    {
        if (!$reviews) {
            return [];
        }

        $marks = implode(', ', array_fill(0, count($reviews), '?'));
        $stmt = Database::connection()->prepare(
            "SELECT review_mentions.review_id, users.id, users.username
            FROM review_mentions
            JOIN users ON users.id = review_mentions.user_id
            WHERE review_mentions.review_id IN ($marks) AND users.deleted_at IS NULL"
        );
        $stmt->execute(array_column($reviews, 'id'));
        $mentions = [];

        foreach ($stmt->fetchAll() as $user) {
            $mentions[$user['review_id']][strtolower($user['username'])] = $user;
        }

        foreach ($reviews as &$review) {
            $review['mentions'] = $mentions[$review['id']] ?? [];
        }

        return $reviews;
    }
}
