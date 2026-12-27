<?php

namespace App\Controllers;

class AuthController
{
    public function showRegister(): void
    {
        require dirname(__DIR__) . '/Views/auth/register.php';
    }
}