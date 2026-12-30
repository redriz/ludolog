<?php
$title = 'Pesquisar';
$hideSearchBar = true;
$filters = ['' => 'Tudo', 'jogos' => 'Jogos', 'utilizadores' => 'Utilizadores'];
require dirname(__DIR__) . '/partials/header.php';
?>

<h1 class="text-2xl font-bold mb-4">Pesquisar</h1>

<form action="/games/search" method="get" class="join w-full max-w-xl mb-4">
    <input name="q" type="search" maxlength="100" class="input join-item flex-1 outline-none! focus:border-[var(--color-accent)]!" placeholder="Jogo ou utilizador"
           aria-label="Jogo ou utilizador" value="<?= htmlspecialchars($term) ?>" autocomplete="off" spellcheck="false" data-page-search <?= $term === '' ? 'autofocus' : '' ?>>
    <?php if ($filter !== ''): ?>
        <input type="hidden" name="tipo" value="<?= $filter ?>">
    <?php endif; ?>
    <button type="submit" class="btn btn-accent join-item">
        <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
        Pesquisar
    </button>
</form>

<?php if ($term !== ''): ?>
    <nav class="flex flex-wrap gap-2 mb-8" aria-label="Filtrar resultados">
        <?php foreach ($filters as $type => $label): ?>
            <a href="/games/search?<?= htmlspecialchars(http_build_query(array_filter(['q' => $term, 'tipo' => $type], 'strlen'))) ?>"
               class="btn btn-sm <?= $filter === $type ? 'btn-accent' : '' ?>" <?= $filter === $type ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php if ($apiError): ?>
    <div role="alert" class="alert alert-error alert-soft max-w-xl mb-8">Os jogos não estão disponíveis neste momento. Tente de novo daqui a pouco.</div>
<?php elseif ($term !== '' && !$games && !$users): ?>
    <p>Nada encontrado para “<?= htmlspecialchars($term) ?>”.</p>
<?php endif; ?>

<?php if ($users): ?>
    <section class="mb-10">
        <h2 class="text-xl font-bold mb-4">Utilizadores</h2>
        <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($users as $person): ?>
                <li>
                    <a href="/users/<?= rawurlencode($person['username']) ?>" class="group flex items-center gap-3 p-4 rounded-box bg-base-100 border border-base-300">
                        <?= \App\Core\Avatar::html($person['username'], $person['avatar']) ?>
                        <span class="min-w-0">
                            <span class="block font-semibold truncate group-hover:underline"><?= htmlspecialchars($person['username']) ?></span>
                            <span class="block text-sm text-base-content/70"><?= $person['is_private'] ? 'Perfil privado' : 'Perfil público' ?></span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if ($games): ?>
    <section>
        <h2 class="text-xl font-bold mb-4">Jogos</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php foreach ($games as $game): ?>
                <a href="/games/<?= (int) $game['id'] ?>" class="group">
                    <img class="w-full aspect-[3/4] object-cover rounded-box group-hover:opacity-80" alt=""
                         src="<?= htmlspecialchars(\App\Models\Game::coverUrl($game['cover']['image_id'] ?? null)) ?>">
                    <p class="text-sm mt-2 group-hover:underline"><?= htmlspecialchars($game['name']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
