<?php

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\Review;

class CommentController
{
    public function store(string $reviewId): void
    {
        $userId = $this->requireLogin();
        $review = Review::find((int) $reviewId);

        if (!$review || !Review::isVisibleTo($review, $userId)) {
            ErrorPage::notFound('Resenha não encontrada.');
            return;
        }

        $body = $this->validBody((int) $review['id']);
        $commentId = Comment::create((int) $review['id'], $userId, $body);
        Notification::create((int) $review['user_id'], $userId, 'review_comment', (int) $review['id'], $commentId);
        $this->redirectToReview((int) $review['id']);
    }

    public function update(string $id): void
    {
        $comment = $this->ownComment((int) $id);
        $body = $this->validBody((int) $comment['review_id'], (int) $comment['id']);
        Comment::update((int) $comment['id'], $body);
        $this->redirectToReview((int) $comment['review_id']);
    }

    public function delete(string $id): void
    {
        $comment = $this->ownComment((int) $id);
        Comment::delete((int) $comment['id']);
        $this->redirectToReview((int) $comment['review_id']);
    }

    private function requireLogin(): int
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        return (int) $_SESSION['user_id'];
    }

    private function ownComment(int $id): array
    {
        $userId = $this->requireLogin();
        $comment = Comment::find($id);

        if (!$comment || (int) $comment['user_id'] !== $userId) {
            ErrorPage::notFound('Comentário não encontrado.');
            exit;
        }

        return $comment;
    }

    private function validBody(int $reviewId, int $commentId = 0): string
    {
        $body = trim(str_replace("\r\n", "\n", $_POST['body'] ?? ''));

        if ($body === '' || mb_strlen($body) > 1000) {
            $_SESSION['comment_form'] = [
                'id' => $commentId,
                'body' => $body,
                'error' => 'O comentário deve ter de 1 a 1000 caracteres.',
            ];
            $this->redirectToReview($reviewId);
        }

        return $body;
    }

    private function redirectToReview(int $reviewId): never
    {
        header('Location: /reviews/' . $reviewId . '#comments');
        exit;
    }
}
