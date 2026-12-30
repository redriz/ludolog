<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Review;
use App\Models\User;

class MentionController
{
    public function suggestions(): void
    {
        $userId = Auth::requireLogin('/');
        $review = Review::find((int) ($_GET['review'] ?? 0));
        $results = [];

        if ($review && Review::isVisibleTo($review, $userId)) {
            $term = mb_substr($_GET['q'] ?? '', 0, 30);

            foreach (User::mentionSuggestions($userId, (int) $review['user_id'], $term) as $user) {
                $results[] = ['username' => $user['username'], 'detail' => User::RELATIONS[$user['priority']]];
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($results);
    }
}
