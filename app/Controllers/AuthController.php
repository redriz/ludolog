<?php

namespace App\Controllers;

use App\Core\RememberLogin;
use App\Models\User;

class AuthController
{
    public function showRegister(): void
    {
        $this->requireGuest();

        require dirname(__DIR__) . '/Views/auth/register.php';
    }

    public function register(): void
    {
        $this->requireGuest();

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        $acceptedTerms = ($_POST['accept_terms'] ?? '') === '1';

        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $errors[] = 'O nome de utilizador deve ter de 3 a 30 letras sem acentos, números ou _.';
        }

        if (!User::isValidEmail($email)) {
            $errors[] = 'Introduza um e-mail válido.';
        }

        if (!User::isValidPassword($password)) {
            $errors[] = 'A palavra-passe precisa ter entre 8 e 16 caracteres, letras maiúsculas, minúsculas e um caráter especial.';
        }

        if ($password !== $confirm) {
            $errors[] = 'As palavras-passe devem coincidir.';
        }

        if (!$acceptedTerms) {
            $errors[] = 'Para criar conta tem de aceitar os termos e condições.';
        }

        if (!$errors && User::exists($username, $email)) {
            $errors[] = 'O nome de utilizador ou o e-mail já está registado.';
        }

        if ($errors) {
            require dirname(__DIR__) . '/Views/auth/register.php';
            return;
        }

        User::create($username, $email, $password);

        $this->startSession(User::findByEmail($email));
    }

    public function showLogin(): void
    {
        $this->requireGuest();

        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    public function login(): void
    {
        $this->requireGuest();

        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = ($_POST['remember'] ?? '') === '1';

        $user = User::findByLogin($login);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $disabled = User::findDisabledByLogin($login);
            $error = $disabled && password_verify($password, $disabled['password_hash'])
                ? 'Esta conta foi desativada pela administração.'
                : 'Os dados de acesso estão incorretos.';
            require dirname(__DIR__) . '/Views/auth/login.php';
            return;
        }

        if ($remember) {
            RememberLogin::start((int) $user['id']);
        }

        $this->startSession($user);
    }

    public function logout(): void
    {
        RememberLogin::stop();
        $_SESSION = [];
        session_regenerate_id(true);

        header('Location: /');
        exit;
    }

    private function startSession(array $user): never
    {
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        $destination = $_SESSION['return_to'] ?? '/';
        unset($_SESSION['return_to']);

        header('Location: ' . $destination);
        exit;
    }

    private function requireGuest(): void
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
    }
}