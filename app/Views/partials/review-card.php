<?php
$statusLabel = \App\Models\Review::STATUSES[$item['status']];
$showGame ??= false;
$isFullPage ??= false;
$isLong = $showGame && !$isFullPage && (mb_strlen($item['body'] ?? '') > 500 || substr_count($item['body'] ?? '', "\n") > 5);
?>
<article id="review-<?= (int) $item['id'] ?>" class="card bg-base-100 border border-base-300">
    <div class="card-body gap-3">
        <div class="flex items-center gap-3">
            <div class="avatar avatar-placeholder" aria-hidden="true">
                <div class="bg-base-300 w-10 rounded-full">
                    <span><?= htmlspecialchars(mb_strtoupper(mb_substr($item['username'], 0, 1))) ?></span>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <a href="/users/<?= rawurlencode($item['username']) ?>" class="block font-semibold truncate hover:underline"><?= htmlspecialchars($item['username']) ?></a>
                <p class="text-sm text-base-content/70">
                    <?= htmlspecialchars($statusLabel) ?> · <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                </p>
            </div>
            <?php if ($isOwner): ?>
                <div class="flex">
                    <button type="button" class="btn btn-ghost btn-sm" data-open-review>
                        <?php require dirname(__DIR__) . '/icons/pencil.svg'; ?>
                        <span class="max-sm:sr-only">Editar</span>
                    </button>
                    <button type="button" class="btn btn-ghost btn-sm text-error"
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
        </div>

        <?php if ($showGame): ?>
            <a href="/games/<?= (int) $item['igdb_id'] ?>" class="flex items-center gap-3 group">
                <?php if ($item['cover_image_id']): ?>
                    <img class="w-14 aspect-[3/4] object-cover rounded-field" alt=""
                         src="https://images.igdb.com/igdb/image/upload/t_cover_small/<?= htmlspecialchars($item['cover_image_id']) ?>.jpg">
                <?php endif; ?>
                <span class="text-lg font-bold group-hover:underline"><?= htmlspecialchars($item['title']) ?></span>
            </a>
        <?php endif; ?>

        <div class="rating rating-sm rating-half" role="img"
             aria-label="Nota: <?= str_replace('.', ',', (string) ($item['rating'] / 2)) ?> de 5 estrelas">
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <div class="mask mask-star-2 <?= $i % 2 ? 'mask-half-1' : 'mask-half-2' ?> bg-warning"
                     <?= $i === (int) $item['rating'] ? 'aria-current="true"' : '' ?>></div>
            <?php endfor; ?>
        </div>

        <?php if ($item['body'] !== null): ?>
            <p class="whitespace-pre-line break-words leading-relaxed <?= $isLong ? 'line-clamp-6' : '' ?>"><?= htmlspecialchars($item['body']) ?></p>
        <?php endif; ?>

        <?php if ($isLong): ?>
            <a href="/games/<?= (int) $item['igdb_id'] ?>#review-<?= (int) $item['id'] ?>" class="link self-start">Ler tudo</a>
        <?php endif; ?>

        <div class="flex items-center gap-2">
            <?php
            $likeAction = '/reviews/' . (int) $item['id'] . '/like';
            $isLiked = in_array((int) $item['id'], $likedReviews, true);
            $likeCount = $item['like_count'];
            require __DIR__ . '/like-button.php';
            ?>
            <?php if (!$isFullPage): ?>
                <a href="/reviews/<?= (int) $item['id'] ?>#comments" class="btn btn-ghost btn-sm">
                    Comentários<?= $loggedIn ? ' (' . (int) $item['comment_count'] . ')' : '' ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</article>
