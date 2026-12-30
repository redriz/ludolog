<?php

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Core\Mentions;
use App\Core\PreviousPage;
use App\Models\Comment;
use App\Models\Game;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Review;
use App\Models\ReviewMention;
use App\Models\User;

class ReviewController
{
    public function save(string $igdbId): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['return_to'] = '/games/' . (int) $igdbId;
            header('Location: /login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $game = Game::findByIgdbId((int) $igdbId);

        if (!$game) {
            ErrorPage::notFound('Jogo não encontrado.');
            return;
        }

        $status = $_POST['status'] ?? '';
        $rating = $_POST['rating'] ?? '';
        $body = trim(str_replace("\r\n", "\n", $_POST['body'] ?? ''));
        $reviewErrors = [];

        if (!in_array($status, array_keys(Review::STATUSES), true)) {
            $reviewErrors[] = 'Escolha um estado válido.';
        }

        $range = ['options' => ['min_range' => 1, 'max_range' => 10]];

        if (filter_var($rating, FILTER_VALIDATE_INT, $range) === false) {
            $reviewErrors[] = 'A nota deve ser de 1 a 10.';
        }

        if (mb_strlen($body) > 5000) {
            $reviewErrors[] = 'O texto pode ter no máximo 5000 caracteres.';
        }

        if ($reviewErrors) {
            $reviewForm = ['status' => $status, 'rating' => $rating, 'body' => $body];
            $review = Review::findByUserAndGame($userId, (int) $game['id']);
            $reviews = Review::findByGame((int) $game['id'], $userId);
            $likedReviews = Like::reviewIds($userId);
            require dirname(__DIR__) . '/Views/games/show.php';
            return;
        }

        Review::save(
            $userId,
            (int) $game['id'],
            $status,
            (int) $rating,
            $body === '' ? null : $body
        );

        $review = Review::findByUserAndGame($userId, (int) $game['id']);
        $this->updateMentions((int) $review['id'], $userId, $body);

        header('Location: ' . PreviousPage::path('/games/' . $game['igdb_id']) . '#review-' . $review['id']);
        exit;
    }

    private function updateMentions(int $reviewId, int $authorId, string $body): void
    {
        $mentions = ReviewMention::sync($reviewId, $authorId, $body);
        $review = Review::find($reviewId);

        foreach ($mentions['added'] as $mentionedId) {
            if (Review::isVisibleTo($review, $mentionedId)) {
                Notification::create($mentionedId, $authorId, 'review_mention', $reviewId);
            }
        }

        foreach ($mentions['removed'] as $mentionedId) {
            Notification::delete($mentionedId, $authorId, 'review_mention', $reviewId);
        }
    }

    public function show(string $id): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['return_to'] = '/reviews/' . (int) $id;
            header('Location: /login');
            exit;
        }

        $review = Review::find((int) $id);

        if (!$review || !Review::isVisibleTo($review, (int) $_SESSION['user_id'])) {
            ErrorPage::notFound('Resenha não encontrada.');
            return;
        }

        $comments = Comment::findByReview((int) $review['id']);
        $mentionedUsers = User::findByUsernames(Mentions::usernames(implode("\n", array_column($comments, 'body'))));
        $threads = [];
        $replies = [];

        foreach ($comments as $comment) {
            if ($comment['parent_id'] === null) {
                $threads[] = $comment;
            } else {
                $replies[$comment['parent_id']][] = $comment;
            }
        }

        $likedReviews = Like::reviewIds((int) $_SESSION['user_id']);
        $likedComments = Like::commentIds((int) $_SESSION['user_id']);
        $form = $_SESSION['comment_form'] ?? null;
        unset($_SESSION['comment_form']);

        require dirname(__DIR__) . '/Views/reviews/show.php';
    }

    public function delete(string $id): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $review = Review::find((int) $id);

        if (!$review || (int) $review['user_id'] !== (int) $_SESSION['user_id']) {
            ErrorPage::notFound('Resenha não encontrada.');
            return;
        }

        Review::delete((int) $review['id']);

        $gamePath = '/games/' . $review['igdb_id'];
        $path = PreviousPage::path($gamePath);

        header('Location: ' . (str_starts_with($path, '/reviews/') ? $gamePath : $path));
        exit;
    }
}
