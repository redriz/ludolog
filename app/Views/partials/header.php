<?php
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="pt-PT" data-theme="ludolog">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> · Ludolog</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet">
    <link href="/css/theme.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex flex-col bg-base-200">
    <header class="bg-base-100 border-b border-base-300">
        <nav class="navbar max-w-6xl mx-auto px-4 gap-2" aria-label="Menu principal">
            <div class="flex-1">
                <a href="/" class="text-xl font-bold">Ludolog</a>
            </div>
            <a href="/games/search" class="btn btn-ghost btn-sm">
                <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
                <span class="max-sm:sr-only">Pesquisar</span>
            </a>
            <?php if ($loggedIn): ?>
                <?php if (isset($_SESSION['username'])): ?>
                    <a href="/users/<?= rawurlencode($_SESSION['username']) ?>" class="btn btn-ghost btn-sm">Perfil</a>
                <?php endif; ?>
                <form action="/logout" method="post">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="btn btn-ghost btn-sm">Sair</button>
                </form>
            <?php else: ?>
                <a href="/login" class="btn btn-ghost btn-sm">Entrar</a>
                <a href="/register" class="btn btn-accent btn-sm">Criar conta</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
