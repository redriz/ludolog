<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function showRegister(): void
    {
        require dirname(__DIR__) . '/Views/auth/register.php';
    }

    public function register(): void
    {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $errors[] = 'O ID deve ter de 3 a 30 letras, números ou _.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Insira um email válido.';
        }

        if (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9\s]).{8,16}$/u', $password) !== 1) {
            $errors[] = 'A palavra-passe precisa ter entre 8 e 16 caracteres, letras maiúsculas, minúsculas e um caráter especial.';
        }

        if ($password !== $confirm) {
            $errors[] = 'As palavras-passe devem coincidir.';
        }

        if (!$errors && User::exists($username, $email)) {
            $errors[] = 'Usuário ou e-mail já cadastrado.';
        }

        if ($errors) {
            require dirname(__DIR__) . '/Views/auth/register.php';
            return;
        }

        User::create($username, $email, $password);
        echo 'Conta criada!';
    }

    public function showLogin(): void
    {
        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'E-mail ou palavra-passe incorretos.';
            require dirname(__DIR__) . '/Views/auth/login.php';
            return;
        }


        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        echo 'Bem-vindo, ' . htmlspecialchars($user['username']);
    }
}