<?php
$title = 'Seguidores';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Seguidores</h1>

    <?php if ($requests): ?>
        <h2 class="text-xl font-bold mb-3">Pedidos (<?= count($requests) ?>)</h2>
        <ul class="card bg-base-100 border border-base-300 mb-8">
            <?php foreach ($requests as $follower): ?>
                <li class="flex items-center justify-between gap-4 px-4 py-3 not-last:border-b border-base-300">
                    <a href="/users/<?= rawurlencode($follower['username']) ?>" class="font-semibold truncate hover:underline"><?= htmlspecialchars($follower['username']) ?></a>
                    <?php
                    $requester = $follower['username'];
                    require dirname(__DIR__) . '/partials/follow-request-actions.php';
                    ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2 class="text-xl font-bold mb-3">Quem segue o seu perfil (<?= count($followers) ?>)</h2>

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
