<?php
$commentId = (int) $comment['id'];
$hasError = $form && $form['id'] === $commentId;
$isDeleted = $comment['deleted_at'] !== null;
?>
<article id="comment-<?= $commentId ?>" class="<?= $comment['parent_id'] === null ? 'border-t border-base-300 pt-4' : '' ?>">
    <div class="flex items-center gap-3 mb-2">
        <div class="avatar avatar-placeholder" aria-hidden="true">
            <div class="bg-base-300 w-8 rounded-full">
                <span class="text-sm"><?= $isDeleted ? '?' : htmlspecialchars(mb_strtoupper(mb_substr($comment['username'], 0, 1))) ?></span>
            </div>
        </div>
        <div class="flex-1 min-w-0">
            <?php if ($isDeleted): ?>
                <p class="font-semibold text-base-content/70">Conta eliminada</p>
            <?php else: ?>
                <a href="/users/<?= rawurlencode($comment['username']) ?>" class="block font-semibold truncate hover:underline"><?= htmlspecialchars($comment['username']) ?></a>
            <?php endif; ?>
            <p class="text-sm text-base-content/70"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></p>
        </div>

        <?php if ((int) $comment['user_id'] === (int) $_SESSION['user_id']): ?>
            <div class="flex">
                <button type="button" class="btn btn-ghost btn-sm tooltip inline-flex! sm:before:hidden! sm:after:hidden!" data-tip="Editar" onclick="this.nextElementSibling.showModal()">
                    <?php require dirname(__DIR__) . '/icons/pencil.svg'; ?>
                    <span class="max-sm:sr-only">Editar</span>
                </button>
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

                <button type="button" class="btn btn-ghost btn-sm text-error tooltip inline-flex! sm:before:hidden! sm:after:hidden!" data-tip="Apagar" onclick="this.nextElementSibling.showModal()">
                    <?php require dirname(__DIR__) . '/icons/trash-2.svg'; ?>
                    <span class="max-sm:sr-only">Apagar</span>
                </button>
                <dialog class="modal" aria-label="Apagar comentário">
                    <div class="modal-box border border-base-300 max-w-md">
                        <h3 class="text-xl font-bold mb-2">Apagar o comentário?</h3>
                        <p>Não é possível recuperar.</p>
                        <form action="/comments/<?= $commentId ?>/delete" method="post" class="modal-action">
                            <?= \App\Core\Csrf::field() ?>
                            <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                            <button type="submit" class="btn btn-error">Apagar</button>
                        </form>
                    </div>
                </dialog>
            </div>
        <?php endif; ?>
    </div>

    <p class="whitespace-pre-line break-words leading-relaxed"><?= \App\Core\Mentions::toHtml($comment['body'], $mentionedUsers) ?></p>

    <div class="flex flex-wrap items-start gap-x-2">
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
</article>
