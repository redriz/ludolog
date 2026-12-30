<?php

namespace App\Controllers;

use App\Models\Like;
use App\Models\Ranking;
use App\Models\Review;

class RankingController
{
    private const LIMIT = 20;

    public function games(): void
    {
        unset($_SESSION['return_to']);

        $activeTab = 'games';
        $games = Ranking::topGames(self::LIMIT);

        require dirname(__DIR__) . '/Views/feed/rankings.php';
    }

    public function reviews(): void
    {
        unset($_SESSION['return_to']);

        $activeTab = 'reviews';
        $reviews = Review::mostLiked(self::LIMIT);
        $likedReviews = Like::reviewIds((int) ($_SESSION['user_id'] ?? 0));

        require dirname(__DIR__) . '/Views/feed/rankings.php';
    }
}
