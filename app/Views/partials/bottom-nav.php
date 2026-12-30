<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$profilePath = '/users/' . rawurlencode($_SESSION['username'] ?? '');
$bottomLinks = $loggedIn
    ? [['/', 'house', 'Início'], ['/notifications', 'bell', 'Notificações'], [$profilePath, 'user', 'Perfil']]
    : [['/', 'house', 'Início'], ['/login', 'log-in', 'Entrar'], ['/register', 'user-plus', 'Criar conta']];
$unreadCount = \App\Core\HeaderData::$unreadCount;
?>
<nav class="sm:hidden fixed inset-x-0 bottom-0 z-30 grid grid-cols-3 h-16 bg-base-100 border-t border-base-300" aria-label="Menu inferior">
    <?php foreach ($bottomLinks as [$path, $icon, $label]): ?>
        <?php $hasUnread = $icon === 'bell' && $unreadCount > 0; ?>
        <a href="<?= $path ?>" class="grid place-items-center [&_svg]:size-6 <?= $currentPath === $path ? 'text-accent' : '' ?>"
           aria-label="<?= $label ?><?= $hasUnread ? ' (' . $unreadCount . ' por ler)' : '' ?>" <?= $currentPath === $path ? 'aria-current="page"' : '' ?>>
            <span class="relative">
                <?php if ($loggedIn && $icon === 'user'): ?>
                    <?= \App\Core\Avatar::html($_SESSION['username'] ?? '?', \App\Core\HeaderData::$avatar, 'size-7 text-sm text-base-content ' . ($currentPath === $path ? 'outline-[var(--color-accent)]!' : '')) ?>
                <?php else: ?>
                    <?php require dirname(__DIR__) . "/icons/$icon.svg"; ?>
                <?php endif; ?>
                <?php if ($hasUnread): ?>
                    <span class="absolute -top-1.5 -right-2 min-w-4 h-4 px-1 rounded-full bg-error text-error-content text-[0.625rem] leading-4 font-bold text-center"><?= $unreadCount > 99 ? '99+' : $unreadCount ?></span>
                <?php endif; ?>
            </span>
        </a>
    <?php endforeach; ?>
</nav>
