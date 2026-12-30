<?php
$title = 'Pedido expirado';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-prose">
    <h1 class="text-2xl font-bold mb-2">Este pedido expirou</h1>
    <p class="mb-6">Por segurança, não o aceitámos. Volte à página anterior, atualize-a e tente de novo.</p>
    <a href="/games/search" class="btn btn-accent">Pesquisar jogos</a>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
