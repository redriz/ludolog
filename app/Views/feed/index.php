<?php
$title = 'Início';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Resenhas recentes</h1>

    <?php if (!$reviews): ?>
        <p class="mb-4">Ainda não há resenhas. Pesquise um jogo e escreva a primeira.</p>
        <a href="/games/search" data-open-search class="btn btn-accent">Pesquisar jogos</a>
    <?php endif; ?>

    <div class="flex flex-col gap-4">
        <?php
        foreach ($reviews as $item) {
            $showGame = true;
            require dirname(__DIR__) . '/partials/review-card.php';
        }
        ?>
    </div>

    <?php
    $lastId = $reviews ? 'review-' . (int) end($reviews)['id'] : '';
    require dirname(__DIR__) . '/partials/show-more.php';
    ?>
</div>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

require dirname(__DIR__) . '/partials/footer.php';
?>
