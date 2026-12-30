<?php
$title = 'Rankings';
$activeFeed = 'rankings';
$tabs = [
    'games' => ['/rankings', 'Jogos mais bem avaliados'],
    'reviews' => ['/rankings/reviews', 'Resenhas com mais gostos'],
];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="lg:grid lg:gap-x-6 lg:grid-cols-[1fr_minmax(0,42rem)_1fr]">
    <?php require dirname(__DIR__) . '/partials/feed-nav.php'; ?>

    <div class="w-full max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-2">Rankings</h1>

        <nav class="grid grid-cols-2 mb-4 border-b border-base-300" aria-label="Tipo de ranking">
            <?php foreach ($tabs as $tab => [$path, $label]): ?>
                <a href="<?= $path ?>" class="grid place-items-center py-3 px-2 text-center font-semibold max-sm:text-sm border-b-2 -mb-px <?= $tab === $activeTab ? 'border-[var(--color-accent)]' : 'border-transparent text-base-content/70' ?>"
                   <?= $tab === $activeTab ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>

        <p class="text-sm text-base-content/70 mb-4"><?= $activeTab === 'games' ? 'Só contam as resenhas de perfis públicos.' : 'A resenha com mais gostos de cada pessoa. Só contam perfis públicos.' ?></p>

        <?php if ($activeTab === 'games'): ?>
            <?php if (!$games): ?>
                <p>Ainda não há jogos avaliados.</p>
            <?php else: ?>
                <ol class="card bg-base-100 border border-base-300">
                    <?php foreach ($games as $index => $game): ?>
                        <?php $score = rtrim(rtrim(number_format($game['score'] / 2, 2, ',', ''), '0'), ','); ?>
                        <li class="not-last:border-b border-base-300">
                            <a href="/games/<?= (int) $game['igdb_id'] ?>" class="group flex items-center gap-4 px-4 py-3 transition-colors hover:bg-[var(--color-base-200)]">
                                <span class="w-7 shrink-0 text-xl font-bold text-center <?= $index < 3 ? 'text-warning' : 'text-base-content/70' ?>"><?= $index + 1 ?></span>
                                <img src="<?= htmlspecialchars(\App\Models\Game::coverUrl($game['cover_image_id'])) ?>" alt="" class="w-12 aspect-[3/4] object-cover rounded-selector shrink-0">
                                <span class="flex-1 min-w-0 font-semibold break-words group-hover:underline"><?= htmlspecialchars($game['title']) ?></span>
                                <span class="shrink-0 text-right">
                                    <span class="flex items-center justify-end gap-1.5 text-lg font-bold" aria-label="Média de <?= $score ?> em 5">
                                        <span class="mask mask-pixel-star size-5 bg-warning"></span>
                                        <?= $score ?>
                                    </span>
                                    <span class="block text-sm text-base-content/70"><?= (int) $game['review_count'] ?> <?= (int) $game['review_count'] === 1 ? 'avaliação' : 'avaliações' ?></span>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        <?php elseif (!$reviews): ?>
            <p>Ainda não há resenhas com gostos.</p>
        <?php else: ?>
            <ol class="flex flex-col gap-6">
                <?php foreach ($reviews as $index => $item): ?>
                    <li>
                        <p class="mb-2 text-xl font-bold <?= $index < 3 ? 'text-warning' : 'text-base-content/70' ?>"><?= $index + 1 ?>.º</p>
                        <?php
                        $showGame = true;
                        require dirname(__DIR__) . '/partials/review-card.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>

    <?php require dirname(__DIR__) . '/partials/back-to-top.php'; ?>
</div>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

require dirname(__DIR__) . '/partials/footer.php';
?>
