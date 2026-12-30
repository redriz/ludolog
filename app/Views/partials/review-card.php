<?php
$statusLabel = \App\Models\Review::STATUSES[$item['status']];
$showGame ??= false;
$isFullPage ??= false;
$isLong = $showGame && !$isFullPage && (mb_strlen($item['body'] ?? '') > 500 || substr_count($item['body'] ?? '', "\n") > 5);
?>
<article id="review-<?= (int) $item['id'] ?>" class="card bg-base-100 border border-base-300">
    <header class="flex items-center justify-between gap-4 px-4 sm:px-6 py-3 border-b border-base-300">
        <div class="flex items-center gap-3 min-w-0">
            <div class="avatar avatar-placeholder" aria-hidden="true">
                <div class="bg-base-300 w-10 rounded-full">
                    <span><?= htmlspecialchars(mb_strtoupper(mb_substr($item['username'], 0, 1))) ?></span>
                </div>
            </div>
            <div class="min-w-0">
                <a href="/users/<?= rawurlencode($item['username']) ?>" class="block font-semibold truncate hover:underline"><?= htmlspecialchars($item['username']) ?></a>
                <p class="text-sm text-base-content/70"><?= date('d/m/Y', strtotime($item['created_at'])) ?></p>
            </div>
        </div>
        <div class="max-w-1/2 sm:max-w-3/5 shrink-0 text-right">
            <p class="text-sm text-base-content/70"><?= htmlspecialchars($statusLabel) ?></p>
            <?php if ($showGame): ?>
                <a href="/games/<?= (int) $item['igdb_id'] ?>" class="sm:text-lg leading-tight font-bold line-clamp-2 break-words hover:underline"><?= htmlspecialchars($item['title']) ?></a>
            <?php endif; ?>
        </div>
    </header>

    <div class="flex items-start gap-4 sm:gap-5 px-4 sm:px-6 py-4">
        <?php if ($showGame): ?>
            <a href="/games/<?= (int) $item['igdb_id'] ?>" class="shrink-0 hover:opacity-80" tabindex="-1" aria-hidden="true">
                <img class="w-20 sm:w-28 aspect-[3/4] object-cover rounded-box" alt=""
                     src="<?= htmlspecialchars(\App\Models\Game::coverUrl($item['cover_image_id'])) ?>">
            </a>
        <?php endif; ?>

        <div class="flex-1 min-w-0">
            <div class="rating rating-half" role="img"
                 aria-label="Nota: <?= str_replace('.', ',', (string) ($item['rating'] / 2)) ?> de 5 estrelas">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <div class="mask mask-pixel-star w-3! h-6! <?= $i % 2 ? 'mask-half-1' : 'mask-half-2 not-last:mr-1' ?> bg-warning"
                         <?= $i === (int) $item['rating'] ? 'aria-current="true"' : '' ?>></div>
                <?php endfor; ?>
            </div>

            <?php if ($item['body'] !== null): ?>
                <p class="mt-1 whitespace-pre-line break-words leading-relaxed <?= $isLong ? 'line-clamp-6' : '' ?>"><?= htmlspecialchars($item['body']) ?></p>
            <?php endif; ?>

            <?php if ($isLong): ?>
                <a href="/games/<?= (int) $item['igdb_id'] ?>#review-<?= (int) $item['id'] ?>" class="link inline-block mt-2">Ler tudo</a>
            <?php endif; ?>
        </div>
    </div>

    <footer class="flex flex-wrap items-center gap-2 max-sm:gap-0 px-4 sm:px-6 py-2 border-t border-base-300">
        <?php
        $likeAction = '/reviews/' . (int) $item['id'] . '/like';
        $isLiked = in_array((int) $item['id'], $likedReviews, true);
        $likeCount = $item['like_count'];
        require __DIR__ . '/like-button.php';
        ?>
        <?php if (!$isFullPage): ?>
            <a href="/reviews/<?= (int) $item['id'] ?>#comments" class="btn btn-ghost btn-sm max-sm:px-2 whitespace-nowrap">
                <?php require dirname(__DIR__) . '/icons/message-circle.svg'; ?>
                Comentários<?= $loggedIn ? ' (' . (int) $item['comment_count'] . ')' : '' ?>
            </a>
        <?php endif; ?>
        <?php if ($isOwner): ?>
            <div class="flex ml-auto">
                <button type="button" class="btn btn-ghost btn-sm max-sm:px-2 tooltip inline-flex! sm:before:hidden! sm:after:hidden!" data-tip="Editar" data-open-review>
                    <?php require dirname(__DIR__) . '/icons/pencil.svg'; ?>
                    <span class="max-sm:sr-only">Editar</span>
                </button>
                <button type="button" class="btn btn-ghost btn-sm max-sm:px-2 text-error tooltip inline-flex! sm:before:hidden! sm:after:hidden!" data-tip="Apagar"
                        onclick="this.nextElementSibling.showModal()">
                    <?php require dirname(__DIR__) . '/icons/trash-2.svg'; ?>
                    <span class="max-sm:sr-only">Apagar</span>
                </button>
                <dialog class="modal" aria-label="Apagar resenha">
                    <div class="modal-box border border-base-300 max-w-md">
                        <h3 class="text-xl font-bold mb-2">Apagar a resenha?</h3>
                        <p>A resenha, os comentários e os gostos serão apagados. Não é possível recuperar.</p>
                        <div class="modal-action">
                            <form method="dialog">
                                <button type="submit" class="btn btn-ghost">Cancelar</button>
                            </form>
                            <form action="/reviews/<?= (int) $item['id'] ?>/delete" method="post">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" class="btn btn-error">Apagar</button>
                            </form>
                        </div>
                    </div>
                </dialog>
            </div>
        <?php endif; ?>
    </footer>
</article>
