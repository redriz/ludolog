<?php
$title = $game['title'];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="grid md:grid-cols-[16rem_1fr] gap-8">
    <div class="w-48 md:w-full mx-auto">
        <?php if ($game['cover_image_id']): ?>
            <img class="w-full rounded-box" alt="Capa de <?= htmlspecialchars($game['title']) ?>"
                 src="https://images.igdb.com/igdb/image/upload/t_cover_big/<?= htmlspecialchars($game['cover_image_id']) ?>.jpg">
        <?php else: ?>
            <div class="w-full aspect-[3/4] rounded-box bg-base-300 flex items-center justify-center text-base-content/70">Sem capa</div>
        <?php endif; ?>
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

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
