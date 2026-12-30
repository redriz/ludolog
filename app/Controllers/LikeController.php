<?php

namespace App\Controllers;

use App\Core\Avatar;
use App\Core\ErrorPage;
use App\Core\PreviousPage;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Review;

class LikeController
{
    public function toggleReview(string $id): void
    {
        $reviewId = (int) $id;
        $userId = $this->requireLogin($reviewId);
        $review = $this->requireVisibleReview($reviewId, $userId);
        $ownerId = (int) $review['user_id'];

        if (Like::toggleReview($userId, $reviewId)) {
            Notification::create($ownerId, $userId, 'review_like', $reviewId);
        } else {
            Notification::delete($ownerId, $userId, 'review_like', $reviewId);
        }

        header('Location: ' . PreviousPage::path('/reviews/' . $reviewId) . '#review-' . $reviewId);
        exit;
    }

    public function toggleComment(string $id): void
    {
        $comment = Comment::find((int) $id);
        $reviewId = (int) ($comment['review_id'] ?? 0);
        $userId = $this->requireLogin($reviewId);
        $this->requireVisibleReview($reviewId, $userId);

        Like::toggleComment($userId, (int) $comment['id']);

        header('Location: /reviews/' . $reviewId . '#comment-' . $comment['id']);
        exit;
    }

    public function reviewUsers(string $id): void
    {
        $this->requireVisibleReview((int) $id, (int) ($_SESSION['user_id'] ?? 0));
        $this->sendUsers(Like::reviewUsers((int) $id));
    }

    public function commentUsers(string $id): void
    {
        $comment = Comment::find((int) $id);
        $reviewId = (int) ($comment['review_id'] ?? 0);
        $this->requireVisibleReview($reviewId, $this->requireLogin($reviewId));
        $this->sendUsers(Like::commentUsers((int) $id));
    }

    private function sendUsers(array $users): void
    {
        $results = [];

        foreach ($users as $user) {
            $isDeleted = $user['deleted_at'] !== null;
            $results[] = [
                'username' => $isDeleted ? 'Conta indisponível' : $user['username'],
                'url' => $isDeleted ? null : '/users/' . rawurlencode($user['username']),
                'avatar' => $isDeleted ? null : Avatar::url($user['avatar']),
            ];
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($results);
    }

    private function requireLogin(int $reviewId): int
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['return_to'] = '/reviews/' . $reviewId;
            header('Location: /login');
            exit;
        }

        return (int) $_SESSION['user_id'];
    }

    private function requireVisibleReview(int $reviewId, int $userId): array
    {
        $review = Review::find($reviewId);

        if (!$review || !Review::isVisibleTo($review, $userId)) {
            ErrorPage::notFound('Conteúdo não encontrado.');
            exit;
        }

        return $review;
    }
}
