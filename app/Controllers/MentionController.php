<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Avatar;
use App\Models\Review;
use App\Models\User;

class MentionController
{
    public function suggestions(): void
    {
        $userId = Auth::requireLogin('/');
        $context = $_GET['context'] ?? '';
        $term = mb_substr($_GET['q'] ?? '', 0, 30);
        $users = [];
        $results = [];

        if ($context === 'review') {
            $users = User::mentionSuggestions($userId, 0, $term, 4);
        } else {
            $review = Review::find((int) $context);

            if ($review && Review::isVisibleTo($review, $userId)) {
                $users = User::mentionSuggestions($userId, (int) $review['user_id'], $term);
            }
        }

        foreach ($users as $user) {
            $results[] = [
                'username' => $user['username'],
                'detail' => User::RELATIONS[$user['priority']],
                'avatar' => Avatar::url($user['avatar']),
            ];
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($results);
    }
}
