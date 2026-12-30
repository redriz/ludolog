<?php
$title = $user['username'];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <div class="avatar avatar-placeholder" aria-hidden="true">
            <div class="bg-base-300 w-16 rounded-full">
                <span class="text-2xl"><?= htmlspecialchars(mb_strtoupper(mb_substr($user['username'], 0, 1))) ?></span>
            </div>
        </div>
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold break-words"><?= htmlspecialchars($user['username']) ?></h1>
            <?php if ($isOwner): ?>
                <p class="text-sm text-base-content/70"><?= $user['is_private'] ? 'Perfil privado' : 'Perfil público' ?></p>
            <?php endif; ?>
        </div>
        <?php if ($isOwner): ?>
            <a href="/settings" class="btn btn-sm">Definições</a>
        <?php endif; ?>
    </div>

    <?php if (!$canView): ?>
        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="text-lg font-bold">Este perfil é privado</h2>
                <p>As resenhas de <?= htmlspecialchars($user['username']) ?> não estão visíveis para outras pessoas.</p>
            </div>
        </div>
    <?php else: ?>
        <h2 class="text-xl font-bold mb-4">Jogos e resenhas</h2>

        <?php if (!$reviews): ?>
            <p class="text-base-content/70">Ainda não há jogos neste perfil.</p>
        <?php endif; ?>

        <div class="flex flex-col gap-4">
            <?php
            $showGame = true;

            foreach ($reviews as $item) {
                require dirname(__DIR__) . '/partials/review-card.php';
            }
            ?>
        </div>

        <?php require dirname(__DIR__) . '/partials/show-more.php'; ?>
    <?php endif; ?>
</div>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

require dirname(__DIR__) . '/partials/footer.php';
?>
