<?php
$title = 'Resenha de ' . $review['username'];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Resenha</h1>

    <?php
    $item = $review;
    $showGame = true;
    $isFullPage = true;
    require dirname(__DIR__) . '/partials/review-card.php';
    ?>

    <section id="comments" class="mt-8">
        <h2 class="text-xl font-bold mb-4">Comentários (<?= count($comments) ?>)</h2>

        <form action="/reviews/<?= (int) $review['id'] ?>/comments" method="post" class="flex flex-col gap-3 mb-6">
            <?= \App\Core\Csrf::field() ?>
            <?php $hasNewError = $form && $form['id'] === 0 && $form['reply_to'] === 0; ?>
            <?php if ($hasNewError): ?>
                <div role="alert" class="alert alert-error alert-soft"><?= htmlspecialchars($form['error']) ?></div>
            <?php endif; ?>
            <textarea name="body" rows="3" maxlength="1000" required class="textarea w-full" data-mentions="<?= (int) $review['id'] ?>"
                      aria-label="Escrever comentário" placeholder="Escreva um comentário. Use @ para mencionar alguém"><?= $hasNewError ? htmlspecialchars($form['body']) : '' ?></textarea>
            <button type="submit" class="btn btn-accent btn-sm self-end">Comentar</button>
        </form>

        <?php if (!$comments): ?>
            <p class="text-base-content/70">Ainda não há comentários.</p>
        <?php endif; ?>

        <div class="flex flex-col gap-2">
            <?php foreach ($threads as $thread): ?>
                <div class="border-t border-base-300 pt-2">
                    <?php
                    $comment = $thread;
                    require dirname(__DIR__) . '/partials/comment.php';
                    ?>
                    <?php if (isset($replies[$thread['id']])): ?>
                        <div class="flex flex-col gap-1 mt-1 ml-4 pl-5 border-l border-base-300">
                            <?php
                            foreach ($replies[$thread['id']] as $comment) {
                                require dirname(__DIR__) . '/partials/comment.php';
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php if ($form && $form['id'] !== 0): ?>
    <script>
        document.getElementById('edit-comment-<?= (int) $form['id'] ?>')?.showModal();
    </script>
<?php endif; ?>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

?>
<dialog id="discard-reply" class="modal" aria-labelledby="discard-reply-title">
    <div class="modal-box border border-base-300 max-w-md">
        <h2 id="discard-reply-title" class="text-xl font-bold mb-2">Descartar a resposta?</h2>
        <p>Já começou a escrever uma resposta. Se a descartar, o texto perde-se.</p>
        <div class="modal-action">
            <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Continuar a escrever</button>
            <button type="button" class="btn btn-error" data-discard-reply>Descartar</button>
        </div>
    </div>
</dialog>
<script src="/js/mentions.js"></script>
<script src="/js/replies.js"></script>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
