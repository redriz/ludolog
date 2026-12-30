<?php require dirname(__DIR__) . '/partials/header.php'; ?>

<div class="max-w-prose">
    <h1 class="text-2xl font-bold mb-2"><?= htmlspecialchars($title) ?></h1>
    <p class="mb-6"><?= htmlspecialchars($message) ?></p>
    <a href="/" class="btn btn-accent">Voltar ao início</a>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
