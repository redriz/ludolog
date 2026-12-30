<?php

namespace App\Core;

class Auth
{
    public static function requireLogin(string $returnTo): int
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['return_to'] = $returnTo;
            header('Location: /login');
            exit;
        }

        return (int) $_SESSION['user_id'];
    }
}
