<?php
$footerLinks = [
    'Explorar' => [
        '/' => 'Início',
        '/games/search' => 'Pesquisar',
        '/about' => 'Sobre',
    ],
    'Conta' => $loggedIn
        ? [
            '/users/' . rawurlencode($_SESSION['username'] ?? '') => 'O seu perfil',
            '/notifications' => 'Notificações',
            '/settings' => 'Definições',
        ]
        : [
            '/login' => 'Entrar',
            '/register' => 'Criar conta',
        ],
    'Legal' => [
        '/terms' => 'Termos e condições',
        '/terms#privacidade' => 'Política de privacidade',
    ],
];
?>
<footer class="bg-base-100 border-t border-base-300 text-sm">
    <div class="max-w-6xl mx-auto px-4 max-sm:px-8 py-10 grid grid-cols-2 gap-8 sm:grid-cols-[1fr_auto_auto_auto] sm:gap-12 lg:gap-20">
        <div class="max-sm:col-span-2">
            <a href="/" class="inline-flex items-center gap-3 text-3xl font-bold transition-colors hover:text-[var(--color-accent)] [&>svg]:h-14">
                <?php require dirname(__DIR__) . '/icons/logo.svg'; ?>
                <span class="logo-name">Ludolog</span>
            </a>
            <p class="mt-4 max-w-xs text-base-content/70">O seu diário de jogos: registe o que joga, dê a sua nota e leia as resenhas de outras pessoas.</p>
        </div>
        <?php foreach ($footerLinks as $heading => $links): ?>
            <nav aria-label="<?= $heading ?>">
                <h2 class="font-bold mb-3"><?= $heading ?></h2>
                <ul class="flex flex-col gap-2">
                    <?php foreach ($links as $path => $label): ?>
                        <li><a href="<?= $path ?>" class="whitespace-nowrap text-base-content/70 transition-colors hover:text-[var(--color-accent)]"><?= $label ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endforeach; ?>
    </div>
    <div class="border-t border-base-300">
        <div class="max-w-6xl mx-auto px-4 max-sm:px-8 py-4 flex flex-wrap items-center justify-between gap-x-8 gap-y-3 text-base-content/70">
            <p>Dados e capas dos jogos fornecidos por <a href="https://www.igdb.com" class="link" target="_blank" rel="noopener">IGDB</a>.</p>
            <p class="flex items-center gap-1.5">
                Criado por
                <a href="https://github.com/redriz" class="inline-flex items-center gap-1.5 font-semibold text-base-content transition-colors hover:text-[var(--color-accent)]"
                   target="_blank" rel="noopener" aria-label="Adonai Rodriguez no GitHub">
                    Adonai Rodriguez
                    <?php require dirname(__DIR__) . '/icons/github.svg'; ?>
                </a>
            </p>
        </div>
    </div>
</footer>
