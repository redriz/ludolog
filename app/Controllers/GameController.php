<?php

namespace App\Controllers;

use App\Models\Game;
use App\Models\Like;
use App\Models\Review;
use App\Services\IgdbService;

class GameController
{
    public function search() : void
    {
        // var_dump(IgdbService::search($_GET['q'] ?? 'zelda'));
        unset($_SESSION['return_to']);

        $term = trim($_GET['q'] ?? '');
        $games = $term === '' ? [] : IgdbService::search($term);

        require dirname(__DIR__) . '/Views/games/search.php';
    }

    public function show(string $igdbId): void
    {
        $id = (int) $igdbId;
        $game = Game::findByIgdbId($id);

        if (!$game) {
            $data = IgdbService::find($id);

            if (!$data) {
                http_response_code(404);
                echo 'Jogo não encontrado';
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