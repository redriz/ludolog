<?php
$title = 'Seguidores';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between gap-4 mb-4">
        <h1 class="text-2xl font-bold">Seguidores (<?= count($followers) ?>)</h1>
        <?php require dirname(__DIR__) . '/partials/follow-requests-link.php'; ?>
    </div>

    <?php if (!$followers): ?>
        <p class="text-base-content/70">Ainda ninguém segue o seu perfil.</p>
    <?php else: ?>
        <ul class="card bg-base-100 border border-base-300">
            <?php foreach ($followers as $follower): ?>
                <li class="flex items-center justify-between gap-4 px-4 py-3 not-last:border-b border-base-300">
                    <a href="/users/<?= rawurlencode($follower['username']) ?>" class="font-semibold truncate hover:underline"><?= htmlspecialchars($follower['username']) ?></a>
                    <form action="/users/<?= rawurlencode($follower['username']) ?>/remove" method="post">
                        <?= \App\Core\Csrf::field() ?>
                        <button type="submit" class="btn btn-ghost btn-xs">Remover</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
