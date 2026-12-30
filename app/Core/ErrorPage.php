<?php

namespace App\Core;

class ErrorPage
{
    public static function show(int $code, string $title, string $message): void
    {
        http_response_code($code);
        require dirname(__DIR__) . '/Views/errors/error.php';
    }

    public static function notFound(string $message): void
    {
        self::show(404, 'Não encontrado', $message);
    }
}
