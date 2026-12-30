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
<body class="isolate min-h-screen flex flex-col bg-base-200">
    <header class="bg-base-100 border-b border-base-300">
        <nav class="navbar max-w-6xl mx-auto px-4 gap-2 sm:grid sm:grid-cols-[1fr_minmax(0,24rem)_1fr]" aria-label="Menu principal">
            <div class="max-sm:flex-1">
                <a href="/" class="text-xl font-bold">Ludolog</a>
            </div>
            <a href="/games/search" data-open-search aria-keyshortcuts="Control+K"
               class="flex items-center gap-2 h-9 px-3 sm:w-full rounded-field bg-base-200 border border-base-300 text-sm hover:brightness-125">
                <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
                <span class="max-sm:sr-only flex-1 text-base-content/70">Pesquisar jogos</span>
                <span class="hidden md:pointer-fine:flex gap-1" aria-hidden="true">
                    <kbd class="kbd kbd-xs">Ctrl</kbd>
                    <kbd class="kbd kbd-xs">K</kbd>
                </span>
            </a>
            <div class="flex items-center justify-end gap-2">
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
            </div>
        </nav>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
