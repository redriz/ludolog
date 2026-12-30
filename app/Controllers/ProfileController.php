<?php

namespace App\Controllers;

use App\Core\ErrorPage;
use App\Models\Follow;
use App\Models\Game;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use App\Services\AvatarService;

class ProfileController
{
    private const PER_PAGE = 15;

    public function show(string $username): void
    {
        unset($_SESSION['return_to']);

        $user = User::findByUsername($username);

        if (!$user) {
            ErrorPage::notFound('Utilizador não encontrado.');
            return;
        }

        $profileId = (int) $user['id'];
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);
        $isOwner = $profileId === $viewerId;
        $followStatus = Follow::status($viewerId, $profileId);
        $hasRequested = Follow::status($profileId, $viewerId) === 'pending';
        $canView = $isOwner || !$user['is_private'] || $followStatus === 'accepted';
        $followerCount = count(Follow::followers($profileId, 'accepted'));
        $followingCount = Follow::countFollowing($profileId);
        $requestCount = $isOwner ? count(Follow::followers($profileId, 'pending')) : 0;
        $page = min(100, max(1, (int) ($_GET['pagina'] ?? 1)));
        $limit = $page * self::PER_PAGE;
        $reviews = $canView ? Review::findByUser($profileId, $limit + 1) : [];
        $hasMore = count($reviews) > $limit;
        $reviews = array_slice($reviews, 0, $limit);
        $likedReviews = Like::reviewIds($viewerId);
        $reviewedGames = $isOwner ? Game::reviewedBy($profileId) : [];
        $backgroundGame = array_column($reviewedGames, 'igdb_id', 'id')[$user['background_game_id']] ?? '';

        require dirname(__DIR__) . '/Views/users/show.php';
    }

    public function showSettings(): void
    {
        $user = $this->currentUser();
        $form = $user;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        require dirname(__DIR__) . '/Views/users/settings.php';
    }

    public function updateSettings(): void
    {
        $user = $this->currentUser();
        $userId = (int) $user['id'];
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $isPrivate = isset($_POST['is_private']);
        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $errors[] = 'O nome de utilizador deve ter de 3 a 30 letras sem acentos, números ou _.';
        }

        if (!User::isValidEmail($email)) {
            $errors[] = 'Introduza um e-mail válido.';
        }

        if (!$errors && User::exists($username, $email, $userId)) {
            $errors[] = 'O nome de utilizador ou o e-mail já está registado.';
        }

        if ($errors) {
            $form = ['username' => $username, 'email' => $email, 'is_private' => $isPrivate];
            require dirname(__DIR__) . '/Views/users/settings.php';
            return;
        }

        $requests = $user['is_private'] && !$isPrivate ? Follow::followers($userId, 'pending') : [];

        if ($requests && ($_POST['accept_requests'] ?? '') !== '1') {
            $requestCount = count($requests);
            $form = ['username' => $username, 'email' => $email, 'is_private' => false];
            require dirname(__DIR__) . '/Views/users/settings.php';
            return;
        }

        User::update($userId, $username, $email, $isPrivate);

        foreach ($requests as $follower) {
            $followerId = (int) $follower['id'];

            if (Follow::accept($followerId, $userId)) {
                Notification::acceptRequest($userId, $followerId);
                Notification::create($followerId, $userId, 'follow_accepted');
            }
        }

        $_SESSION['username'] = $username;
        $_SESSION['success'] = 'Definições guardadas.';
        header('Location: /settings');
        exit;
    }

    public function updatePassword(): void
    {
        $user = $this->currentUser();
        $current = $_POST['current_password'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        $passwordErrors = [];

        if (!password_verify($current, $user['password_hash'])) {
            $passwordErrors[] = 'A palavra-passe atual está incorreta.';
        }

        if (!User::isValidPassword($password)) {
            $passwordErrors[] = 'A nova palavra-passe precisa de ter entre 8 e 16 caracteres, com maiúsculas, minúsculas e um caráter especial.';
        }

        if ($password !== $confirm) {
            $passwordErrors[] = 'As palavras-passe novas devem coincidir.';
        }

        if (!$passwordErrors && $password === $current) {
            $passwordErrors[] = 'A nova palavra-passe deve ser diferente da atual.';
        }

        if ($passwordErrors) {
            $form = $user;
            require dirname(__DIR__) . '/Views/users/settings.php';
            return;
        }

        User::updatePassword((int) $user['id'], $password);
        session_regenerate_id(true);

        $_SESSION['success'] = 'Palavra-passe alterada.';
        header('Location: /settings');
        exit;
    }

    public function deleteAccount(): void
    {
        $user = $this->currentUser();

        if (!password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            $deleteError = 'A palavra-passe está incorreta.';
            $form = $user;
            require dirname(__DIR__) . '/Views/users/settings.php';
            return;
        }

        AvatarService::delete($user['avatar']);
        User::deactivate((int) $user['id']);

        $_SESSION = ['success' => 'A sua conta foi eliminada.'];
        session_regenerate_id(true);
        header('Location: /login');
        exit;
    }

    private function currentUser(): array
    {
        $user = User::findById((int) ($_SESSION['user_id'] ?? 0));

        if (!$user) {
            $_SESSION = ['return_to' => '/settings'];
            header('Location: /login');
            exit;
        }

        return $user;
    }
}
