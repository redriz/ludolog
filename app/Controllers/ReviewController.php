<?php

namespace App\Controllers;

use App\Models\Game;
use App\Models\Review;

class ReviewController
{
    private const STATUSES = ['want', 'playing', 'finished'];

    public function save(string $igdbId): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $game = Game::findByIgdbId((int) $igdbId);

        if (!$game) {
            http_response_code(404);
            echo 'Jogo não encontrado';
            return;
        }

        $status = $_POST['status'] ?? '';
        $rating = $_POST['rating'] ?? '';
        $body = trim($_POST['body'] ?? '');
        $errors = [];

        if (!in_array($status, self::STATUSES, true)) {
            $errors[] = 'Escolha um estado válido.';
        }

        $range = ['options' => ['min_range' => 1, 'max_range' => 10]];

        if ($rating !== '' && filter_var($rating, FILTER_VALIDATE_INT, $range) === false) {
            $errors[] = 'A nota deve ser de 1 a 10.';
        }

        if (mb_strlen($body) > 5000) {
            $errors[] = 'O texto pode ter no máximo 5000 caracteres.';
        }

        if ($errors) {
            $review = ['status' => $status, 'rating' => $rating, 'body' => $body];
            require dirname(__DIR__) . '/Views/games/show.php';
            return;
        }

        Review::save(
            (int) $_SESSION['user_id'],
            (int) $game['id'],
            $status,
            $rating === '' ? null : (int) $rating,
            $body === '' ? null : $body
        );

        header('Location: /games/' . $game['igdb_id']);
        exit;
    }
}
