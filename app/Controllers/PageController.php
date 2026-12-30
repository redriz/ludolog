<?php

namespace App\Controllers;

class PageController
{
    public function terms(): void
    {
        require dirname(__DIR__) . '/Views/pages/terms.php';
    }
}
