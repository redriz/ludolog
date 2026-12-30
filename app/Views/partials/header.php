<?php
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="pt-PT" data-theme="ludolog">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> · Ludolog</title>
    <link href="/img/favicon.svg?v=3" rel="icon" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet">
    <link href="/css/theme.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="isolate min-h-screen flex flex-col bg-base-200 max-sm:pb-16">
    <header id="site-header"
            class="sticky top-0 z-30 bg-base-100 border-b border-base-300 transition-transform duration-150 max-sm:data-hidden:-translate-y-full max-sm:data-hidden:duration-300 motion-reduce:transition-none">
        <nav class="navbar max-w-6xl mx-auto px-4 gap-4 sm:gap-2 sm:grid sm:grid-cols-[1fr_minmax(0,24rem)_1fr]" aria-label="Menu principal">
            <div class="flex">
                <a href="/" class="inline-flex items-center gap-2 text-xl font-bold transition-colors hover:text-[var(--color-accent)]">
                    <?php require dirname(__DIR__) . '/icons/logo.svg'; ?>
                    <span class="logo-name">Ludolog</span>
                </a>
            </div>
            <?php if (empty($hideSearchBar)): ?>
                <a href="/games/search" data-open-search aria-keyshortcuts="Control+K"
                   class="flex items-center gap-2 h-9 px-3 min-w-0 max-sm:flex-1 sm:w-full rounded-field bg-base-200 border border-base-300 text-sm hover:brightness-125">
                    <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
                    <span class="flex-1 truncate text-base-content/70">Pesquisar jogos e utilizadores</span>
                    <span class="hidden md:pointer-fine:flex gap-1" aria-hidden="true">
                        <kbd class="kbd kbd-xs">Ctrl</kbd>
                        <kbd class="kbd kbd-xs">K</kbd>
                    </span>
                </a>
            <?php endif; ?>
            <div class="flex items-center justify-end gap-2 sm:col-start-3 max-sm:hidden">
                <?php if ($loggedIn): ?>
                    <?php $menuName = $_SESSION['username'] ?? 'Conta'; ?>
                    <details id="user-menu" class="dropdown dropdown-end">
                        <summary class="btn btn-ghost btn-sm h-10 px-2 gap-2" aria-label="Menu de <?= htmlspecialchars($menuName) ?>">
                            <?= \App\Core\Avatar::html($menuName, \App\Core\HeaderData::$avatar, 'size-7 text-sm') ?>
                            <span class="max-w-32 truncate"><?= htmlspecialchars($menuName) ?></span>
                        </summary>
                        <ul class="menu dropdown-content z-20 mt-2 w-48 p-2 rounded-box bg-base-100 border border-base-300">
                            <?php if (isset($_SESSION['username'])): ?>
                                <li>
                                    <a href="/users/<?= rawurlencode($_SESSION['username']) ?>">
                                        <?php require dirname(__DIR__) . '/icons/user.svg'; ?>
                                        Ver perfil
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a href="/settings">
                                    <?php require dirname(__DIR__) . '/icons/settings.svg'; ?>
                                    Definições
                                </a>
                            </li>
                            <?php if (\App\Core\Auth::isAdmin()): ?>
                                <li>
                                    <a href="/admin">
                                        <?php require dirname(__DIR__) . '/icons/shield.svg'; ?>
                                        Administração
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <button type="submit" form="logout-form"
                                        class="hover:bg-[var(--color-error)]/15! hover:text-[var(--color-error)]! focus-visible:bg-[var(--color-error)]/15! focus-visible:text-[var(--color-error)]!">
                                    <?php require dirname(__DIR__) . '/icons/log-out.svg'; ?>
                                    Sair
                                </button>
                            </li>
                        </ul>
                    </details>
                    <?php require __DIR__ . '/notifications-menu.php'; ?>
                    <form id="logout-form" action="/logout" method="post" hidden>
                        <?= \App\Core\Csrf::field() ?>
                    </form>
                <?php else: ?>
                    <a href="/login" class="btn btn-ghost btn-sm">Entrar</a>
                    <a href="/register" class="btn btn-accent btn-sm">Criar conta</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
