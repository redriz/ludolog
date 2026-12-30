<?php

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Review;

class LikeController
{
    public function toggleReview(string $id): void
    {
        $reviewId = (int) $id;
        $userId = $this->requireLogin($reviewId);
        $this->requireVisibleReview($reviewId, $userId);

        Like::toggleReview($userId, $reviewId);

        header('Location: ' . $this->previousPage($reviewId) . '#review-' . $reviewId);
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

    private function requireLogin(int $reviewId): int
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['return_to'] = '/reviews/' . $reviewId;
            header('Location: /login');
            exit;
        }

        return (int) $_SESSION['user_id'];
    }

    private function requireVisibleReview(int $reviewId, int $userId): void
    {
        $review = Review::find($reviewId);

        if (!$review || !Review::isVisibleTo($review, $userId)) {
            ErrorPage::notFound('Conteúdo não encontrado.');
            exit;
        }
    }

    private function previousPage(int $reviewId): string
    {
        $path = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH) ?: '';

        if (preg_match('#^/(games/\d+|users/\w+|reviews/\d+)?$#D', $path)) {
            return $path;
        }

        return '/reviews/' . $reviewId;
    }
}
