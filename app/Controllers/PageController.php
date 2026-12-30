<?php

namespace App\Controllers;

class PageController
{
    public function about(): void
    {
        require dirname(__DIR__) . '/Views/pages/about.php';
    }

    public function terms(): void
    {
        require dirname(__DIR__) . '/Views/pages/terms.php';
    }
}
