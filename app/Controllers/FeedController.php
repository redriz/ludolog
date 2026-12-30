<?php

namespace App\Controllers;

use App\Models\Like;
use App\Models\Review;

class FeedController
{
    public function index(): void
    {
        unset($_SESSION['return_to']);

        $reviews = Review::recent();
        $likedReviews = Like::reviewIds((int) ($_SESSION['user_id'] ?? 0));

        require dirname(__DIR__) . '/Views/feed/index.php';
    }
}
