<?php

use App\Controllers\AuthController;
use App\Controllers\CommentController;
use App\Controllers\FeedController;
use App\Controllers\GameController;
use App\Controllers\LikeController;
use App\Controllers\ProfileController;
use App\Controllers\ReviewController;
use App\Core\Csrf;
use App\Core\Router;
use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

Dotenv::createImmutable(dirname(__DIR__))->load();
session_start();

// $db = App\Core\Database::connection();
// echo 'Conectado ao MySQL ' . $db->query('SELECT VERSION()')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::isValid()) {
    http_response_code(403);
    require dirname(__DIR__) . '/app/Views/errors/expired.php';
    exit;
}

$router = new Router();
$router->add('GET', '/', [FeedController::class, 'index']);

$router->add('GET', '/register', [AuthController::class, 'showRegister']);
$router->add('POST', '/register', [AuthController::class, 'register']);
$router->add('GET', '/login', [AuthController::class, 'showLogin']);
$router->add('POST', '/login', [AuthController::class, 'login']);
$router->add('POST', '/logout', [AuthController::class, 'logout']);

$router->add('GET', '/games/search', [GameController::class, 'search']);
$router->add('GET', '/games/{id}', [GameController::class, 'show']);
$router->add('POST', '/games/{id}/review', [ReviewController::class, 'save']);
$router->add('GET', '/reviews/{id}', [ReviewController::class, 'show']);
$router->add('POST', '/reviews/{id}/delete', [ReviewController::class, 'delete']);

$router->add('POST', '/reviews/{id}/comments', [CommentController::class, 'store']);
$router->add('POST', '/comments/{id}/edit', [CommentController::class, 'update']);
$router->add('POST', '/comments/{id}/delete', [CommentController::class, 'delete']);

$router->add('POST', '/reviews/{id}/like', [LikeController::class, 'toggleReview']);
$router->add('POST', '/comments/{id}/like', [LikeController::class, 'toggleComment']);

$router->add('GET', '/users/{username}', [ProfileController::class, 'show']);
$router->add('GET', '/settings', [ProfileController::class, 'showSettings']);
$router->add('POST', '/settings', [ProfileController::class, 'updateSettings']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);