<?php
$title = $game['title'];
require dirname(__DIR__) . '/partials/header.php';
?>

<?php if ($game['background_image_id']): ?>
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none" aria-hidden="true">
        <img class="w-full h-full object-cover scale-110 blur-md opacity-25" alt=""
             src="<?= htmlspecialchars(\App\Models\Game::coverUrl($game['background_image_id'], 't_1080p')) ?>">
        <div class="absolute inset-0 bg-linear-to-b from-transparent to-[var(--color-base-200)] to-90%"></div>
    </div>
<?php endif; ?>

<div class="grid md:grid-cols-[16rem_1fr] gap-8">
    <div class="w-48 md:w-full mx-auto">
        <img class="w-full aspect-[3/4] object-cover rounded-box" alt="Capa de <?= htmlspecialchars($game['title']) ?>"
             src="<?= htmlspecialchars(\App\Models\Game::coverUrl($game['cover_image_id'])) ?>">
    </div>

    <div>
        <h1 class="text-3xl font-bold mb-3"><?= htmlspecialchars($game['title']) ?></h1>

        <div class="flex flex-wrap gap-2 mb-6">
            <?php foreach (array_filter(explode(', ', $game['platforms'] ?? '')) as $platform): ?>
                <span class="badge badge-neutral h-auto"><?= htmlspecialchars($platform) ?></span>
            <?php endforeach; ?>
        </div>

        <p class="max-w-prose leading-relaxed mb-6"><?= nl2br(htmlspecialchars($game['summary'] ?? 'Sem sinopse.')) ?></p>

        <dl class="grid sm:grid-cols-[8rem_1fr] gap-x-4 gap-y-1">
            <dt class="text-base-content/70">Estúdio</dt>
            <dd class="mb-2"><?= htmlspecialchars($game['developer'] ?: 'Sem informação') ?></dd>

            <dt class="text-base-content/70">Editora</dt>
            <dd class="mb-2"><?= htmlspecialchars($game['publisher'] ?: 'Sem informação') ?></dd>

            <dt class="text-base-content/70">Lançamento</dt>
            <dd class="mb-2"><?= $game['release_date'] ? date('d/m/Y', strtotime($game['release_date'])) : 'Sem informação' ?></dd>
        </dl>
    </div>
</div>

<section class="max-w-2xl mt-12">
    <div class="flex items-center justify-between gap-4 mb-4">
        <h2 class="text-xl font-bold">Resenhas</h2>

        <?php if (!$loggedIn): ?>
            <a href="/login" class="btn btn-sm">Entrar para escrever</a>
        <?php elseif (!$review): ?>
            <button type="button" class="btn btn-accent btn-sm" data-open-review
                    data-action="/games/<?= (int) $game['igdb_id'] ?>/review" data-title="Escrever resenha"
                    data-game="<?= htmlspecialchars($game['title']) ?>" data-status="" data-rating="1" data-body="">Escrever resenha</button>
        <?php endif; ?>
    </div>

    <div class="flex flex-col gap-4">
        <?php
        if ($review) {
            $item = $review;
            require dirname(__DIR__) . '/partials/review-card.php';
        }

        foreach ($reviews as $item) {
            require dirname(__DIR__) . '/partials/review-card.php';
        }
        ?>

        <?php if (!$review && !$reviews): ?>
            <p class="text-base-content/70">Ainda não há resenhas deste jogo.</p>
        <?php endif; ?>
    </div>
</section>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

require dirname(__DIR__) . '/partials/footer.php';
?>
