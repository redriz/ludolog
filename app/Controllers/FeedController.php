<?php

namespace App\Controllers;

use App\Models\Like;
use App\Models\Review;

class FeedController
{
    private const PER_PAGE = 30;

    public function index(): void
    {
        unset($_SESSION['return_to']);

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $page = min(100, max(1, (int) ($_GET['pagina'] ?? 1)));
        $limit = $page * self::PER_PAGE;
        $reviews = Review::recent($userId, $limit + 1);
        $hasMore = count($reviews) > $limit;
        $reviews = array_slice($reviews, 0, $limit);
        $likedReviews = Like::reviewIds($userId);

        require dirname(__DIR__) . '/Views/feed/index.php';
    }
}
