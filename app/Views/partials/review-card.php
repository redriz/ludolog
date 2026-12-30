<?php
$statusLabel = \App\Models\Review::STATUSES[$item['status']];
$showGame ??= false;
$isFullPage ??= false;
$isAuthor = (int) $item['user_id'] === (int) ($_SESSION['user_id'] ?? 0);
$canDelete = $isAuthor || \App\Core\Auth::isAdmin();
$isLong = $showGame && !$isFullPage && (mb_strlen($item['body'] ?? '') > 500 || substr_count($item['body'] ?? '', "\n") > 5);
?>
<article id="review-<?= (int) $item['id'] ?>" class="card bg-base-100 border border-base-300">
    <header class="flex items-center justify-between gap-4 px-4 sm:px-6 py-3 border-b border-base-300">
        <div class="flex items-center gap-3 min-w-0">
            <?= \App\Core\Avatar::html($item['username'], $item['avatar']) ?>
            <div class="min-w-0">
                <a href="/users/<?= rawurlencode($item['username']) ?>" class="block font-semibold truncate hover:underline"><?= htmlspecialchars($item['username']) ?></a>
                <?= \App\Core\TimeAgo::html($item['created_at']) ?>
            </div>
        </div>
        <div class="flex items-center gap-2 max-w-1/2 sm:max-w-3/5 shrink-0">
            <div class="min-w-0 text-right">
                <p class="text-sm text-base-content/70"><?= htmlspecialchars($statusLabel) ?></p>
                <?php if ($showGame): ?>
                    <a href="/games/<?= (int) $item['igdb_id'] ?>" class="sm:text-lg leading-tight font-bold line-clamp-2 break-words hover:underline"><?= htmlspecialchars($item['title']) ?></a>
                <?php endif; ?>
            </div>
            <?php if ($canDelete): ?>
                <details class="dropdown dropdown-end -mr-2 sm:-mr-3">
                    <summary class="btn btn-ghost btn-sm btn-square tooltip inline-flex!" data-tip="Opções" aria-label="Opções da resenha">
                        <?php require dirname(__DIR__) . '/icons/ellipsis-vertical.svg'; ?>
                    </summary>
                    <ul class="menu dropdown-content z-20 mt-2 w-40 p-2 rounded-box bg-base-100 border border-base-300">
                        <?php if ($isAuthor): ?>
                            <li>
                                <button type="button" class="cursor-pointer" data-open-review
                                        data-action="/games/<?= (int) ($item['igdb_id'] ?? $game['igdb_id']) ?>/review" data-title="Editar resenha"
                                        data-game="<?= htmlspecialchars($item['title'] ?? $game['title']) ?>" data-status="<?= $item['status'] ?>"
                                        data-rating="<?= (int) $item['rating'] ?>" data-body="<?= htmlspecialchars($item['body'] ?? '') ?>">
                                    <?php require dirname(__DIR__) . '/icons/pencil.svg'; ?>
                                    Editar
                                </button>
                            </li>
                        <?php endif; ?>
                        <li>
                            <button type="button" onclick="document.getElementById('delete-review-<?= (int) $item['id'] ?>').showModal()"
                                    class="cursor-pointer hover:bg-[var(--color-error)]/15! hover:text-[var(--color-error)]! focus-visible:bg-[var(--color-error)]/15! focus-visible:text-[var(--color-error)]!">
                                <?php require dirname(__DIR__) . '/icons/trash-2.svg'; ?>
                                Apagar
                            </button>
                        </li>
                    </ul>
                </details>
            <?php endif; ?>
        </div>
    </header>

    <div class="relative flex items-start gap-4 sm:gap-5 px-4 sm:px-6 py-4 <?= $isFullPage ? '' : 'transition-colors hover:bg-[var(--color-base-200)]' ?>">
        <?php if (!$isFullPage): ?>
            <a href="/reviews/<?= (int) $item['id'] ?>" class="absolute inset-0"
               aria-label="Abrir a resenha de <?= htmlspecialchars($item['username']) ?>"></a>
        <?php endif; ?>

        <?php if ($showGame): ?>
            <a href="/games/<?= (int) $item['igdb_id'] ?>" class="relative shrink-0 transition-opacity hover:opacity-80" tabindex="-1" aria-hidden="true">
                <img class="w-20 sm:w-28 aspect-[3/4] object-cover rounded-box" alt=""
                     src="<?= htmlspecialchars(\App\Models\Game::coverUrl($item['cover_image_id'])) ?>">
            </a>
        <?php endif; ?>

        <div class="flex-1 min-w-0 <?= $isFullPage ? '' : 'pointer-events-none' ?>">
            <div class="rating rating-half" role="img"
                 aria-label="Nota: <?= str_replace('.', ',', (string) ($item['rating'] / 2)) ?> de 5 estrelas">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <div class="mask mask-pixel-star w-3! h-6! <?= $i % 2 ? 'mask-half-1' : 'mask-half-2 not-last:mr-1' ?> bg-warning"
                         <?= $i === (int) $item['rating'] ? 'aria-current="true"' : '' ?>></div>
                <?php endfor; ?>
            </div>

            <?php if ($item['body'] !== null): ?>
                <p class="mt-1 whitespace-pre-line break-words leading-relaxed <?= $isLong ? 'line-clamp-6' : '' ?>"><?= \App\Core\Mentions::toHtml($item['body'], $item['mentions']) ?></p>
            <?php endif; ?>

            <?php if ($isLong): ?>
                <a href="<?= $loggedIn ? '/reviews/' . (int) $item['id'] : '/games/' . (int) $item['igdb_id'] . '#review-' . (int) $item['id'] ?>"
                   class="link relative pointer-events-auto inline-block mt-2">Ler tudo</a>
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
                Comentários<?= $item['comment_count'] > 0 ? ' (' . (int) $item['comment_count'] . ')' : '' ?>
            </a>
        <?php endif; ?>
    </footer>

    <?php if ($canDelete): ?>
        <dialog id="delete-review-<?= (int) $item['id'] ?>" class="modal" aria-label="Apagar resenha">
            <div class="modal-box border border-base-300 max-w-md">
                <h3 class="text-xl font-bold mb-2">Apagar a resenha?</h3>
                <p><?= $isAuthor ? '' : 'A resenha é de ' . htmlspecialchars($item['username']) . '. ' ?>A resenha, os comentários e os gostos serão apagados. Não é possível recuperar.</p>
                <div class="modal-action">
                    <form method="dialog">
                        <button type="submit" class="btn btn-ghost">Cancelar</button>
                    </form>
                    <form action="<?= $isAuthor ? '' : '/admin' ?>/reviews/<?= (int) $item['id'] ?>/delete" method="post">
                        <?= \App\Core\Csrf::field() ?>
                        <button type="submit" class="btn btn-error">Apagar</button>
                    </form>
                </div>
            </div>
        </dialog>
    <?php endif; ?>
</article>
