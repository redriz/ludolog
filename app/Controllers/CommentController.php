<?php

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Models\Comment;
use App\Models\Mention;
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

        $replyTo = (int) ($_POST['reply_to'] ?? 0);
        $target = $replyTo ? Comment::find($replyTo) : null;

        if ($replyTo && (!$target || (int) $target['review_id'] !== (int) $review['id'])) {
            ErrorPage::notFound('O comentário a que quer responder já não existe.');
            return;
        }

        $body = $this->validBody((int) $review['id'], 0, $replyTo);
        $parentId = $target ? (int) ($target['parent_id'] ?? $target['id']) : null;
        $commentId = Comment::create((int) $review['id'], $userId, $body, $parentId);
        $notifiedIds = [];

        if ($target) {
            $notifiedIds[] = (int) $target['user_id'];
            $this->notify($review, (int) $target['user_id'], $userId, 'comment_reply', $commentId);
        }

        $mentionedIds = Mention::syncComment($commentId, $body)['added'];
        $notifiedIds = $this->notifyMentions($review, $userId, $commentId, $mentionedIds, $notifiedIds);

        if (!in_array((int) $review['user_id'], $notifiedIds, true)) {
            $this->notify($review, (int) $review['user_id'], $userId, 'review_comment', $commentId);
        }

        $this->redirectToReview((int) $review['id'], $commentId);
    }

    public function update(string $id): void
    {
        $comment = $this->ownComment((int) $id);
        $body = $this->validBody((int) $comment['review_id'], (int) $comment['id']);
        Comment::update((int) $comment['id'], $body);

        $review = Review::find((int) $comment['review_id']);
        $mentionedIds = Mention::syncComment((int) $comment['id'], $body)['added'];

        if ($review) {
            $this->notifyMentions($review, (int) $comment['user_id'], (int) $comment['id'], $mentionedIds, []);
        }

        $this->redirectToReview((int) $comment['review_id'], (int) $comment['id']);
    }

    public function delete(string $id): void
    {
        $userId = $this->requireLogin();
        $comment = Comment::find((int) $id);
        $review = $comment ? Review::find((int) $comment['review_id']) : null;
        $isCommentAuthor = $comment && (int) $comment['user_id'] === $userId;
        $isReviewAuthor = $review && (int) $review['user_id'] === $userId;

        if (!$isCommentAuthor && !$isReviewAuthor) {
            ErrorPage::notFound('Comentário não encontrado.');
            return;
        }

        Comment::delete((int) $comment['id']);
        $this->redirectToReview((int) $comment['review_id']);
    }

    private function notifyMentions(array $review, int $userId, int $commentId, array $mentionedIds, array $notifiedIds): array
    {
        foreach ($mentionedIds as $mentionedId) {
            if (!in_array($mentionedId, $notifiedIds, true)) {
                $notifiedIds[] = $mentionedId;
                $this->notify($review, $mentionedId, $userId, 'comment_mention', $commentId);
            }
        }

        return $notifiedIds;
    }

    private function notify(array $review, int $recipientId, int $actorId, string $type, int $commentId): void
    {
        if (Review::isVisibleTo($review, $recipientId)) {
            Notification::create($recipientId, $actorId, $type, (int) $review['id'], $commentId);
        }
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

    private function validBody(int $reviewId, int $commentId = 0, int $replyTo = 0): string
    {
        $body = trim(str_replace("\r\n", "\n", $_POST['body'] ?? ''));

        if ($body === '' || mb_strlen($body) > 1000) {
            $_SESSION['comment_form'] = [
                'id' => $commentId,
                'reply_to' => $replyTo,
                'body' => $body,
                'error' => 'O comentário deve ter de 1 a 1000 caracteres.',
            ];
            $this->redirectToReview($reviewId, $commentId ?: $replyTo);
        }

        return $body;
    }

    private function redirectToReview(int $reviewId, int $commentId = 0): never
    {
        header('Location: /reviews/' . $reviewId . ($commentId ? '#comment-' . $commentId : '#comments'));
        exit;
    }
}
