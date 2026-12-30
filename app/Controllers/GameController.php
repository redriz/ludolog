<?php

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Models\Game;
use App\Models\Like;
use App\Models\Review;
use App\Services\IgdbService;
use RuntimeException;

class GameController
{
    public function search() : void
    {
        // var_dump(IgdbService::search($_GET['q'] ?? 'zelda'));
        unset($_SESSION['return_to']);

        $term = trim($_GET['q'] ?? '');
        $games = [];
        $apiError = false;

        try {
            if ($term !== '') {
                $games = IgdbService::search($term);
            }
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            http_response_code(503);
            $apiError = true;
        }

        require dirname(__DIR__) . '/Views/games/search.php';
    }

    public function suggestions(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $term = mb_substr(trim($_GET['q'] ?? ''), 0, 100);

        if (mb_strlen($term) < 2) {
            echo '[]';
            return;
        }

        try {
            $games = IgdbService::search($term);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            http_response_code(503);
            echo '[]';
            return;
        }

        $results = [];

        foreach ($games as $game) {
            $results[] = [
                'id' => $game['id'],
                'name' => $game['name'],
                'year' => isset($game['first_release_date']) ? gmdate('Y', $game['first_release_date']) : null,
                'cover' => Game::coverUrl($game['cover']['image_id'] ?? null, 't_cover_small'),
            ];
        }

        echo json_encode($results);
    }

    public function show(string $igdbId): void
    {
        if (!preg_match('/^[1-9]\d{0,8}$/D', $igdbId)) {
            ErrorPage::notFound('Jogo não encontrado.');
            return;
        }

        $id = (int) $igdbId;
        $game = Game::findByIgdbId($id);

        if (!$game) {
            try {
                $data = IgdbService::find($id);
            } catch (RuntimeException $e) {
                error_log($e->getMessage());
                ErrorPage::show(503, 'Serviço indisponível', 'Não foi possível obter os dados deste jogo. Tente de novo daqui a pouco.');
                return;
            }

            if (!$data) {
                ErrorPage::notFound('Jogo não encontrado.');
                return;
            }

            Game::create($data);
            $game = Game::findByIgdbId($id);
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);

        if (!$userId) {
            $_SESSION['return_to'] = '/games/' . $id;
        }

        $review = Review::findByUserAndGame($userId, (int) $game['id']);
        $reviews = Review::findByGame((int) $game['id'], $userId);
        $likedReviews = Like::reviewIds($userId);

        require dirname(__DIR__) . '/Views/games/show.php';
    }
}