<?php
$isFollowersTab = $activeTab === 'followers';
$title = $isFollowersTab ? 'Seguidores' : 'A seguir';
$basePath = '/';
$emptyText = $isFollowersTab ? 'Ainda ninguém segue o seu perfil.' : 'Ainda não segue ninguém.';

if ($profile) {
    $title .= ' · ' . $profile['username'];
    $basePath = '/users/' . rawurlencode($profile['username']) . '/';
    $emptyText = $isFollowersTab ? 'Ainda ninguém segue este perfil.' : 'Este perfil ainda não segue ninguém.';
}

$tabs = [
    'followers' => 'Seguidores (' . $followerCount . ')',
    'following' => 'A seguir (' . $followingCount . ')',
];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between gap-4 mb-4">
        <?php if ($profile): ?>
            <h1 class="min-w-0 text-2xl font-bold">
                <a href="/users/<?= rawurlencode($profile['username']) ?>" class="group flex items-center gap-3">
                    <?= \App\Core\Avatar::html($profile['username'], $profile['avatar'], 'size-10 text-base') ?>
                    <span class="truncate group-hover:underline"><?= htmlspecialchars($profile['username']) ?></span>
                </a>
            </h1>
        <?php else: ?>
            <h1 class="text-2xl font-bold"><?= $title ?></h1>
            <?php require dirname(__DIR__) . '/partials/follow-requests-link.php'; ?>
        <?php endif; ?>
    </div>

    <nav class="grid grid-cols-2 mb-4 border-b border-base-300" aria-label="Seguidores e quem segue">
        <?php foreach ($tabs as $tab => $label): ?>
            <a href="<?= $basePath . $tab ?>" class="py-3 text-center font-semibold border-b-2 -mb-px <?= $tab === $activeTab ? 'border-[var(--color-accent)]' : 'border-transparent text-base-content/70' ?>"
               <?= $tab === $activeTab ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$people): ?>
        <p class="text-base-content/70"><?= $emptyText ?></p>
    <?php else: ?>
        <label class="flex items-center gap-2 h-10 px-3 mb-4 rounded-field bg-base-100 border border-base-300 focus-within:border-[var(--color-accent)]">
            <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
            <input type="search" class="flex-1 min-w-0 bg-transparent border-0 outline-none" placeholder="Pesquisar nesta lista"
                   aria-label="Pesquisar nesta lista" autocomplete="off" spellcheck="false" data-filter-list="people">
        </label>

        <ul id="people" class="card bg-base-100 border border-base-300">
            <?php foreach ($people as $person): ?>
                <?php
                $isPending = $person['status'] === 'pending';
                $action = $isFollowersTab ? 'remove' : 'follow';
                $actionLabel = $isFollowersTab ? 'Remover' : ($isPending ? 'Cancelar pedido' : 'Deixar de seguir');

                if ($profile) {
                    $action = 'follow';
                    $actionLabel = match ($viewerStatuses[$person['id']] ?? null) {
                        'accepted' => 'Deixar de seguir',
                        'pending' => 'Cancelar pedido',
                        default => $person['is_private'] ? 'Pedir para seguir' : 'Seguir',
                    };
                }

                $showAction = !$profile || ($loggedIn && (int) $person['id'] !== $viewerId);
                ?>
                <li class="flex items-center justify-between gap-4 px-4 py-3 not-last:border-b border-base-300" data-filter-text="<?= htmlspecialchars(strtolower($person['username'])) ?>">
                    <a href="/users/<?= rawurlencode($person['username']) ?>" class="group flex items-center gap-3 min-w-0">
                        <?= \App\Core\Avatar::html($person['username'], $person['avatar']) ?>
                        <span class="min-w-0">
                            <span class="block font-semibold truncate group-hover:underline"><?= htmlspecialchars($person['username']) ?></span>
                            <?php if ($isPending): ?>
                                <span class="block text-sm text-base-content/70">Pedido enviado</span>
                            <?php endif; ?>
                        </span>
                    </a>
                    <?php if ($showAction): ?>
                        <form action="/users/<?= rawurlencode($person['username']) ?>/<?= $action ?>" method="post" class="shrink-0">
                            <?= \App\Core\Csrf::field() ?>
                            <button type="submit" class="btn btn-ghost btn-xs"><?= $actionLabel ?></button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p id="people-empty" class="text-base-content/70" role="status" hidden>Ninguém com esse nome nesta lista.</p>
        <script src="/js/filter-list.js"></script>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
