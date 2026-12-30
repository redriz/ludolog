<?php
$title = 'Pedidos para seguir';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Pedidos para seguir (<?= count($requests) ?>)</h1>

    <?php if (!$requests): ?>
        <p class="text-base-content/70">Não tem pedidos por responder.</p>
    <?php else: ?>
        <ul class="card bg-base-100 border border-base-300">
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
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
