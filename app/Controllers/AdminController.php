<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\ErrorPage;
use App\Core\PreviousPage;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\Review;
use App\Models\User;
use App\Services\AvatarService;

class AdminController
{
    private const PER_PAGE = 30;

    public function index(): void
    {
        Auth::requireAdmin();

        $term = mb_substr(trim($_GET['q'] ?? ''), 0, 100);
        $page = min(100, max(1, (int) ($_GET['pagina'] ?? 1)));
        $limit = $page * self::PER_PAGE;
        $users = User::adminList($term, $limit + 1);
        $hasMore = count($users) > $limit;
        $users = array_slice($users, 0, $limit);

        require dirname(__DIR__) . '/Views/admin/index.php';
    }

    public function showUser(string $id): void
    {
        Auth::requireAdmin();
        $this->renderUser($this->requireUser((int) $id));
    }

    public function updateUser(string $id): void
    {
        Auth::requireAdmin();

        $account = $this->requireUser((int) $id);
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $errors = [];

        if (User::status($account) === 'deleted') {
            $errors[] = 'Não é possível editar uma conta eliminada.';
        }

        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $errors[] = 'O nome de utilizador deve ter de 3 a 30 letras sem acentos, números ou _.';
        }

        if (!User::isValidEmail($email)) {
            $errors[] = 'Introduza um e-mail válido.';
        }

        if (!$errors && User::exists($username, $email, (int) $account['id'])) {
            $errors[] = 'O nome de utilizador ou o e-mail já está registado.';
        }

        if ($errors) {
            $this->renderUser($account, $errors, ['username' => $username, 'email' => $email]);
            return;
        }

        if (!$this->hasAdminPassword()) {
            $this->renderUser($account, [], ['username' => $username, 'email' => $email], 'update-user');
            return;
        }

        User::updateIdentity((int) $account['id'], $username, $email);
        $this->redirectToUser((int) $account['id'], 'Dados guardados.');
    }

    public function deleteAvatar(string $id): void
    {
        Auth::requireAdmin();
        $account = $this->requireUser((int) $id);

        AvatarService::delete($account['avatar']);
        User::updateAvatar((int) $account['id'], null);
        $this->redirectToUser((int) $account['id'], 'Foto removida.');
    }

    public function makePrivate(string $id): void
    {
        $this->changePrivacy((int) $id, true);
    }

    public function makePublic(string $id): void
    {
        $this->changePrivacy((int) $id, false);
    }

    private function changePrivacy(int $id, bool $isPrivate): void
    {
        Auth::requireAdmin();
        $account = $this->requireUser($id);

        if (User::status($account) === 'deleted') {
            ErrorPage::show(403, 'Ação não permitida', 'Não é possível editar uma conta eliminada.');
            return;
        }

        User::setPrivate($id, $isPrivate);

        if (!$isPrivate) {
            Follow::acceptAll($id);
        }

        $this->redirectToUser($id, $isPrivate ? 'O perfil é agora privado.' : 'O perfil é agora público.');
    }

    public function disableUser(string $id): void
    {
        $account = $this->requireManageable((int) $id);

        if (User::status($account) === 'active') {
            User::disable((int) $account['id']);
        }

        $this->redirectToUser((int) $account['id'], 'Conta desativada.');
    }

    public function enableUser(string $id): void
    {
        $account = $this->requireManageable((int) $id);

        if (User::status($account) === 'disabled') {
            User::enable((int) $account['id']);
        }

        $this->redirectToUser((int) $account['id'], 'Conta reativada.');
    }

    public function deleteUser(string $id): void
    {
        $account = $this->requireManageable((int) $id);

        if (!$this->hasAdminPassword()) {
            $this->renderUser($account, passwordError: 'delete-user');
            return;
        }

        if (User::status($account) !== 'deleted') {
            AvatarService::delete($account['avatar']);
            User::deactivate((int) $account['id']);
        }
        $this->redirectToUser((int) $account['id'], 'Conta eliminada.');
    }

    public function deleteReview(string $id): void
    {
        Auth::requireAdmin();
        $review = Review::findAny((int) $id);

        if (!$review) {
            ErrorPage::notFound('Resenha não encontrada.');
            return;
        }

        Review::delete((int) $review['id']);
        User::removeGameBackground((int) $review['user_id'], (int) $review['game_id']);

        $gamePath = '/games/' . $review['igdb_id'];
        $path = PreviousPage::path($gamePath);

        header('Location: ' . (str_starts_with($path, '/reviews/') ? $gamePath : $path));
        exit;
    }

    public function deleteComment(string $id): void
    {
        Auth::requireAdmin();
        $comment = Comment::find((int) $id);

        if (!$comment) {
            ErrorPage::notFound('Comentário não encontrado.');
            return;
        }

        Comment::delete((int) $comment['id']);

        header('Location: ' . PreviousPage::path('/reviews/' . $comment['review_id']) . '#comments');
        exit;
    }

    private function hasAdminPassword(): bool
    {
        $admin = User::findById(Auth::requireAdmin());

        return $admin && password_verify($_POST['admin_password'] ?? '', $admin['password_hash']);
    }

    private function renderUser(array $account, array $errors = [], ?array $form = null, ?string $passwordError = null): void
    {
        $form ??= $account;
        $status = User::status($account);
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        $accountId = (int) $account['id'];
        $followers = Follow::followers($accountId, 'accepted');
        $following = array_filter(Follow::following($accountId), fn(array $person): bool => $person['status'] === 'accepted');
        $requestCount = count(Follow::followers($accountId, 'pending'));
        $page = min(100, max(1, (int) ($_GET['pagina'] ?? 1)));
        $limit = $page * self::PER_PAGE;
        $reviews = Review::findByUser($accountId, $limit + 1);
        $comments = Comment::findByUser($accountId, $limit + 1);
        $hasMore = max(count($reviews), count($comments)) > $limit;
        $reviews = array_slice($reviews, 0, $limit);
        $comments = array_slice($comments, 0, $limit);

        require dirname(__DIR__) . '/Views/admin/user.php';
    }

    private function requireUser(int $id): array
    {
        $account = User::findAny($id);

        if (!$account) {
            ErrorPage::notFound('Utilizador não encontrado.');
            exit;
        }

        return $account;
    }

    private function requireManageable(int $id): array
    {
        Auth::requireAdmin();
        $account = $this->requireUser($id);

        if ($account['is_admin']) {
            ErrorPage::show(403, 'Ação não permitida', 'As contas de administração não podem ser desativadas nem eliminadas aqui.');
            exit;
        }

        return $account;
    }

    private function redirectToUser(int $id, string $message): never
    {
        $_SESSION['success'] = $message;
        header('Location: /admin/users/' . $id);
        exit;
    }
}
