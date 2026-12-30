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
            <?php if ($form && $form['id'] === 0): ?>
                <div role="alert" class="alert alert-error alert-soft"><?= htmlspecialchars($form['error']) ?></div>
            <?php endif; ?>
            <textarea name="body" rows="3" maxlength="1000" required class="textarea w-full"
                      aria-label="Escrever comentário" placeholder="Escreva um comentário"><?= $form && $form['id'] === 0 ? htmlspecialchars($form['body']) : '' ?></textarea>
            <button type="submit" class="btn btn-accent btn-sm self-end">Comentar</button>
        </form>

        <?php if (!$comments): ?>
            <p class="text-base-content/70">Ainda não há comentários.</p>
        <?php endif; ?>

        <div class="flex flex-col gap-4">
            <?php
            foreach ($comments as $comment) {
                require dirname(__DIR__) . '/partials/comment.php';
            }
            ?>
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

require dirname(__DIR__) . '/partials/footer.php';
?>
