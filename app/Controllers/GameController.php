<?php

namespace App\Controllers;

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
}