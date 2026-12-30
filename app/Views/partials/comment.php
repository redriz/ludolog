<?php
$commentId = (int) $comment['id'];
$hasError = $form && $form['id'] === $commentId;
$isDeleted = $comment['deleted_at'] !== null;
$isAuthor = (int) $comment['user_id'] === (int) $_SESSION['user_id'];
$isModerator = $isAuthor || (int) $review['user_id'] === (int) $_SESSION['user_id'];
$canDelete = $isModerator || \App\Core\Auth::isAdmin();
?>
<article id="comment-<?= $commentId ?>" class="p-4 -mx-4 rounded-box transition-colors hover:bg-[var(--color-base-300)]/50">
    <div class="flex items-center gap-3 mb-2">
        <?= \App\Core\Avatar::html($isDeleted ? '?' : $comment['username'], $isDeleted ? null : $comment['avatar'], 'size-8 text-sm') ?>
        <div class="flex-1 min-w-0">
            <?php if ($isDeleted): ?>
                <p class="font-semibold text-base-content/70">Conta indisponível</p>
            <?php else: ?>
                <a href="/users/<?= rawurlencode($comment['username']) ?>" class="block font-semibold truncate hover:underline"><?= htmlspecialchars($comment['username']) ?></a>
            <?php endif; ?>
            <?= \App\Core\TimeAgo::html($comment['created_at']) ?>
        </div>

        <?php if ($canDelete): ?>
            <details class="dropdown dropdown-end self-start">
                <summary class="btn btn-ghost btn-sm btn-square tooltip tooltip-left inline-flex!" data-tip="Opções" aria-label="Opções do comentário">
                    <?php require dirname(__DIR__) . '/icons/ellipsis-vertical.svg'; ?>
                </summary>
                <ul class="menu dropdown-content z-20 mt-2 w-40 p-2 rounded-box bg-base-100 border border-base-300">
                    <?php if ($isAuthor): ?>
                        <li>
                            <button type="button" class="cursor-pointer" onclick="document.getElementById('edit-comment-<?= $commentId ?>').showModal()">
                                <?php require dirname(__DIR__) . '/icons/pencil.svg'; ?>
                                Editar
                            </button>
                        </li>
                    <?php endif; ?>
                    <li>
                        <button type="button" onclick="document.getElementById('delete-comment-<?= $commentId ?>').showModal()"
                                class="cursor-pointer hover:bg-[var(--color-error)]/15! hover:text-[var(--color-error)]! focus-visible:bg-[var(--color-error)]/15! focus-visible:text-[var(--color-error)]!">
                            <?php require dirname(__DIR__) . '/icons/trash-2.svg'; ?>
                            Apagar
                        </button>
                    </li>
                </ul>
            </details>
        <?php endif; ?>
    </div>

    <p class="whitespace-pre-line break-words leading-relaxed"><?= \App\Core\Mentions::toHtml($comment['body'], $comment['mentions']) ?></p>

    <div class="flex flex-wrap items-start gap-x-2 mt-2 pl-3 max-sm:pl-2">
        <?php
        $likeAction = '/comments/' . $commentId . '/like';
        $isLiked = in_array($commentId, $likedComments, true);
        $likeCount = $comment['like_count'];
        require __DIR__ . '/like-button.php';
        ?>
        <button type="button" class="btn btn-ghost btn-sm max-sm:px-2" data-reply="reply-<?= $commentId ?>"
                aria-controls="reply-<?= $commentId ?>">
            <?php require dirname(__DIR__) . '/icons/reply.svg'; ?>
            Responder
        </button>
    </div>

    <?php require __DIR__ . '/reply-form.php'; ?>

    <?php if ($isAuthor): ?>
        <dialog id="edit-comment-<?= $commentId ?>" class="modal" aria-label="Editar comentário">
            <div class="modal-box overflow-visible border border-base-300">
                <h3 class="text-xl font-bold mb-4">Editar comentário</h3>
                <?php if ($hasError): ?>
                    <div role="alert" class="alert alert-error alert-soft mb-4"><?= htmlspecialchars($form['error']) ?></div>
                <?php endif; ?>
                <form action="/comments/<?= $commentId ?>/edit" method="post">
                    <?= \App\Core\Csrf::field() ?>
                    <textarea name="body" rows="5" maxlength="1000" required class="textarea w-full" data-mentions="<?= (int) $review['id'] ?>"
                              aria-label="Comentário"><?= htmlspecialchars($hasError ? $form['body'] : $comment['body']) ?></textarea>
                    <div class="modal-action">
                        <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                        <button type="submit" class="btn btn-accent">Guardar</button>
                    </div>
                </form>
            </div>
        </dialog>
    <?php endif; ?>

    <?php if ($canDelete): ?>
        <dialog id="delete-comment-<?= $commentId ?>" class="modal" aria-label="Apagar comentário">
            <div class="modal-box border border-base-300 max-w-md">
                <h3 class="text-xl font-bold mb-2">Apagar o comentário?</h3>
                <p><?= $isAuthor || $isDeleted ? '' : 'O comentário é de ' . htmlspecialchars($comment['username']) . '. ' ?>Não é possível recuperar.</p>
                <form action="<?= $isModerator ? '' : '/admin' ?>/comments/<?= $commentId ?>/delete" method="post" class="modal-action">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                    <button type="submit" class="btn btn-error">Apagar</button>
                </form>
            </div>
        </dialog>
    <?php endif; ?>
</article>
