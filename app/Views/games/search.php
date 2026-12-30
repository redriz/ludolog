<?php
$title = 'Pesquisar jogos';
require dirname(__DIR__) . '/partials/header.php';
?>

<h1 class="text-2xl font-bold mb-4">Pesquisar jogos</h1>

<form action="/games/search" method="get" class="join w-full max-w-xl mb-8">
    <input name="q" type="search" class="input join-item flex-1" placeholder="Nome do jogo"
           aria-label="Nome do jogo" value="<?= htmlspecialchars($term) ?>">
    <button type="submit" class="btn btn-accent join-item">
        <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
        Pesquisar
    </button>
</form>

<?php if ($apiError): ?>
    <div role="alert" class="alert alert-error alert-soft max-w-xl">A pesquisa não está disponível neste momento. Tente de novo daqui a pouco.</div>
<?php elseif ($term !== '' && !$games): ?>
    <p>Nenhum jogo encontrado para “<?= htmlspecialchars($term) ?>”.</p>
<?php endif; ?>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    <?php foreach ($games as $game): ?>
        <a href="/games/<?= (int) $game['id'] ?>" class="group">
            <img class="w-full aspect-[3/4] object-cover rounded-box group-hover:opacity-80" alt=""
                 src="<?= htmlspecialchars(\App\Models\Game::coverUrl($game['cover']['image_id'] ?? null)) ?>">
            <p class="text-sm mt-2 group-hover:underline"><?= htmlspecialchars($game['name']) ?></p>
        </a>
    <?php endforeach; ?>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
