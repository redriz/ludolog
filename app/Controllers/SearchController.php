<?php

namespace App\Controllers;

use App\Core\Avatar;
use App\Models\Game;
use App\Models\User;
use App\Services\IgdbService;
use RuntimeException;

class SearchController
{
    public function suggestions(): void
    {
        $term = mb_substr(trim($_GET['q'] ?? ''), 0, 100);
        $results = ['games' => [], 'users' => [], 'gamesError' => false];

        if (mb_strlen($term) >= 2) {
            $results['users'] = $this->users($term);

            try {
                $results['games'] = $this->games($term);
            } catch (RuntimeException $e) {
                error_log($e->getMessage());
                $results['gamesError'] = true;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($results);
    }

    private function users(string $term): array
    {
        $results = [];

        foreach (User::search($term) as $user) {
            $results[] = [
                'url' => '/users/' . rawurlencode($user['username']),
                'name' => $user['username'],
                'detail' => $user['is_private'] ? 'Perfil privado' : 'Perfil público',
                'avatar' => Avatar::url($user['avatar']),
            ];
        }

        return $results;
    }

    private function games(string $term): array
    {
        $results = [];

        foreach (IgdbService::search($term) as $game) {
            $results[] = [
                'url' => '/games/' . $game['id'],
                'name' => $game['name'],
                'detail' => isset($game['first_release_date']) ? gmdate('Y', $game['first_release_date']) : 'Sem data',
                'image' => Game::coverUrl($game['cover']['image_id'] ?? null, 't_cover_small'),
            ];
        }

        return $results;
    }
}
