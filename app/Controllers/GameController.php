<?php

namespace App\Controllers;

use App\Models\Game;
use App\Services\IgdbService;

class GameController
{
    public function search() : void
    {
        // var_dump(IgdbService::search($_GET['q'] ?? 'zelda'));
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

        require dirname(__DIR__) . '/Views/games/show.php';
    }
}