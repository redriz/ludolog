<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $action): void
    {
        $this->routes[] = [$method, $path, $action];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as [$routeMethod, $routePath, [$class, $function]]) {
            // transforma {id} em "qualquer texto sem barra"
            $pattern = '#^' . preg_replace('#\{\w+\}#', '([^/]+)', $routePath) . '$#';

            if ($method === $routeMethod && preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                (new $class())->$function(...$matches);
                return;
            }
        }

        http_response_code(404);
        echo 'Página não encontrada';
    }
}