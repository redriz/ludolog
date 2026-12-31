<?php

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\AvatarController;
use App\Controllers\BackgroundController;
use App\Controllers\CommentController;
use App\Controllers\FeedController;
use App\Controllers\FollowController;
use App\Controllers\GameController;
use App\Controllers\LikeController;
use App\Controllers\MentionController;
use App\Controllers\NotificationController;
use App\Controllers\PageController;
use App\Controllers\ProfileController;
use App\Controllers\RankingController;
use App\Controllers\ReviewController;
use App\Controllers\SearchController;
use App\Core\Csrf;
use App\Core\ErrorPage;
use App\Core\HeaderData;
use App\Core\RememberLogin;
use App\Core\Router;
use App\Models\User;
use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

date_default_timezone_set('Europe/Lisbon');

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    ErrorPage::show(500, 'Ocorreu um erro', 'Não foi possível concluir o pedido. Tente de novo daqui a pouco.');
});

Dotenv::createImmutable(dirname(__DIR__))->load();
session_start();

$isValidText = fn($value) => is_string($value) && mb_check_encoding($value, 'UTF-8');
$_GET = array_filter($_GET, $isValidText);
$_POST = array_filter($_POST, $isValidText);

RememberLogin::restore();

// $db = App\Core\Database::connection();
// echo 'Conectado ao MySQL ' . $db->query('SELECT VERSION()')->fetchColumn();

if (isset($_SESSION['user_id'])) {
    $currentUser = User::findById((int) $_SESSION['user_id']);

    if ($currentUser) {
        $_SESSION['username'] = $currentUser['username'];
        HeaderData::load($currentUser);
    } else {
        $_SESSION = [];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::isValid()) {
    http_response_code(403);
    require dirname(__DIR__) . '/app/Views/errors/expired.php';
    exit;
}

$router = new Router();
$router->add('GET', '/', [FeedController::class, 'index']);
$router->add('GET', '/feed/following', [FeedController::class, 'following']);
$router->add('GET', '/rankings', [RankingController::class, 'games']);
$router->add('GET', '/rankings/reviews', [RankingController::class, 'reviews']);

$router->add('GET', '/about', [PageController::class, 'about']);
$router->add('GET', '/terms', [PageController::class, 'terms']);

$router->add('GET', '/register', [AuthController::class, 'showRegister']);
$router->add('POST', '/register', [AuthController::class, 'register']);
$router->add('GET', '/login', [AuthController::class, 'showLogin']);
$router->add('POST', '/login', [AuthController::class, 'login']);
$router->add('POST', '/logout', [AuthController::class, 'logout']);

$router->add('GET', '/search/suggestions', [SearchController::class, 'suggestions']);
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
$router->add('GET', '/reviews/{id}/likes', [LikeController::class, 'reviewUsers']);
$router->add('GET', '/comments/{id}/likes', [LikeController::class, 'commentUsers']);

$router->add('GET', '/users/{username}', [ProfileController::class, 'show']);
$router->add('GET', '/users/{username}/followers', [FollowController::class, 'userFollowers']);
$router->add('GET', '/users/{username}/following', [FollowController::class, 'userFollowing']);
$router->add('POST', '/users/{username}/follow', [FollowController::class, 'toggle']);
$router->add('POST', '/users/{username}/accept', [FollowController::class, 'accept']);
$router->add('POST', '/users/{username}/remove', [FollowController::class, 'remove']);
$router->add('GET', '/followers', [FollowController::class, 'followers']);
$router->add('GET', '/following', [FollowController::class, 'following']);
$router->add('GET', '/follow-requests', [FollowController::class, 'requests']);

$router->add('GET', '/mentions', [MentionController::class, 'suggestions']);
$router->add('GET', '/notifications', [NotificationController::class, 'index']);
$router->add('POST', '/notifications/read', [NotificationController::class, 'markRead']);

$router->add('GET', '/games/{id}/backgrounds', [BackgroundController::class, 'options']);
$router->add('POST', '/background', [BackgroundController::class, 'update']);
$router->add('POST', '/background/delete', [BackgroundController::class, 'delete']);

$router->add('POST', '/avatar', [AvatarController::class, 'update']);
$router->add('POST', '/avatar/delete', [AvatarController::class, 'delete']);

$router->add('GET', '/admin', [AdminController::class, 'index']);
$router->add('GET', '/admin/users/{id}', [AdminController::class, 'showUser']);
$router->add('POST', '/admin/users/{id}', [AdminController::class, 'updateUser']);
$router->add('POST', '/admin/users/{id}/avatar/delete', [AdminController::class, 'deleteAvatar']);
$router->add('POST', '/admin/users/{id}/private', [AdminController::class, 'makePrivate']);
$router->add('POST', '/admin/users/{id}/public', [AdminController::class, 'makePublic']);
$router->add('POST', '/admin/users/{id}/disable', [AdminController::class, 'disableUser']);
$router->add('POST', '/admin/users/{id}/enable', [AdminController::class, 'enableUser']);
$router->add('POST', '/admin/users/{id}/delete', [AdminController::class, 'deleteUser']);
$router->add('POST', '/admin/reviews/{id}/delete', [AdminController::class, 'deleteReview']);
$router->add('POST', '/admin/comments/{id}/delete', [AdminController::class, 'deleteComment']);

$router->add('GET', '/settings', [ProfileController::class, 'showSettings']);
$router->add('POST', '/settings', [ProfileController::class, 'updateSettings']);
$router->add('POST', '/settings/password', [ProfileController::class, 'updatePassword']);
$router->add('POST', '/settings/delete', [ProfileController::class, 'deleteAccount']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);