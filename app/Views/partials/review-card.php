<?php $statusLabel = \App\Models\Review::STATUSES[$item['status']]; ?>
<article class="card bg-base-100 border border-base-300">
    <div class="card-body gap-3">
        <div class="flex items-center gap-3">
            <div class="avatar avatar-placeholder" aria-hidden="true">
                <div class="bg-base-300 w-10 rounded-full">
                    <span><?= htmlspecialchars(mb_strtoupper(mb_substr($item['username'], 0, 1))) ?></span>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold truncate"><?= htmlspecialchars($item['username']) ?></p>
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

        <div class="rating rating-sm rating-half" role="img"
             aria-label="Nota: <?= str_replace('.', ',', (string) ($item['rating'] / 2)) ?> de 5 estrelas">
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <div class="mask mask-star-2 <?= $i % 2 ? 'mask-half-1' : 'mask-half-2' ?> bg-warning"
                     <?= $i === (int) $item['rating'] ? 'aria-current="true"' : '' ?>></div>
            <?php endfor; ?>
        </div>

        <?php if ($item['body'] !== null): ?>
            <p class="whitespace-pre-line break-words leading-relaxed"><?= htmlspecialchars($item['body']) ?></p>
        <?php endif; ?>
    </div>
</article>
