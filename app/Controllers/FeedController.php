<?php

namespace App\Controllers;

use App\Models\Review;

class FeedController
{
    public function index(): void
    {
        unset($_SESSION['return_to']);

        $reviews = Review::recent();

        require dirname(__DIR__) . '/Views/feed/index.php';
    }
}
