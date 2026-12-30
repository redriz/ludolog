<?php
$title = 'Administração';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Administração</h1>

    <form action="/admin" method="get" class="join w-full mb-6">
        <input name="q" type="search" maxlength="100" class="input join-item flex-1 outline-none! focus:border-[var(--color-accent)]!" placeholder="Nome de utilizador ou e-mail"
               aria-label="Nome de utilizador ou e-mail" value="<?= htmlspecialchars($term) ?>" autocomplete="off" spellcheck="false">
        <button type="submit" class="btn btn-accent join-item">
            <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
            <span class="max-sm:sr-only">Pesquisar</span>
        </button>
    </form>

    <h2 class="text-xl font-bold mb-4">Utilizadores</h2>

    <?php if (!$users): ?>
        <p class="text-base-content/70">Nenhum utilizador encontrado.</p>
    <?php else: ?>
        <ul class="card bg-base-100 border border-base-300">
            <?php foreach ($users as $account): ?>
                <?php $status = \App\Models\User::status($account); ?>
                <li id="user-<?= (int) $account['id'] ?>" class="not-last:border-b border-base-300">
                    <a href="/admin/users/<?= (int) $account['id'] ?>" class="group flex items-center gap-4 px-4 py-3 transition-colors hover:bg-[var(--color-base-200)]">
                        <?= \App\Core\Avatar::html($account['username'], $account['avatar']) ?>
                        <span class="flex-1 min-w-0">
                            <span class="flex flex-wrap items-center gap-x-2">
                                <span class="font-semibold truncate group-hover:underline"><?= htmlspecialchars($account['username']) ?></span>
                                <?php require __DIR__ . '/status.php'; ?>
                            </span>
                            <span class="block text-sm text-base-content/70 truncate"><?= htmlspecialchars($account['email']) ?></span>
                        </span>
                        <span class="shrink-0 text-right text-sm text-base-content/70 max-sm:hidden">
                            <span class="block"><?= (int) $account['review_count'] ?> <?= (int) $account['review_count'] === 1 ? 'resenha' : 'resenhas' ?></span>
                            <span class="block"><?= (int) $account['comment_count'] ?> <?= (int) $account['comment_count'] === 1 ? 'comentário' : 'comentários' ?></span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($hasMore): ?>
        <div class="text-center mt-6">
            <a href="/admin?<?= htmlspecialchars(http_build_query(['q' => $term, 'pagina' => $page + 1])) ?>#user-<?= (int) end($users)['id'] ?>" class="btn">Mostrar mais</a>
        </div>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
