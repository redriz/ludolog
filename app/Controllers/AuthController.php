<?php

namespace App\Controllers;

class AuthController
{
    public function showRegister(): void
    {
        require dirname(__DIR__) . '/Views/auth/register.php';
    }

    public function register(): void
    {
        var_dump($_POST);
    }
}