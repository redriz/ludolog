<?php
$isFollowingFeed = $activeFeed === 'following';
$title = $isFollowingFeed ? 'A seguir' : 'Início';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="lg:grid lg:gap-x-6 lg:grid-cols-[1fr_minmax(0,42rem)_1fr]">
    <?php require dirname(__DIR__) . '/partials/feed-nav.php'; ?>

    <div class="w-full max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-4"><?= $isFollowingFeed ? 'Resenhas de quem segue' : 'Resenhas recentes' ?></h1>

        <?php if (!$reviews && $isFollowingFeed): ?>
            <p class="mb-4">Ainda não há resenhas de quem segue. Pesquise pessoas e comece a seguir perfis.</p>
            <a href="/games/search?tipo=utilizadores" data-open-search class="btn btn-accent">Pesquisar pessoas</a>
        <?php elseif (!$reviews): ?>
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

    <?php require dirname(__DIR__) . '/partials/back-to-top.php'; ?>
</div>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

require dirname(__DIR__) . '/partials/footer.php';
?>
