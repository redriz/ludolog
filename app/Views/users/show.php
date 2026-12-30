<?php
$title = $user['username'];
require dirname(__DIR__) . '/partials/header.php';

if ($canView && $user['background_image_id'] !== null) {
    $backgroundId = $user['background_image_id'];
    $backgroundClass = 'opacity-40';
    require dirname(__DIR__) . '/partials/page-background.php';
    echo '<div class="fixed inset-y-0 left-1/2 -z-10 w-192 -translate-x-1/2 border-x border-white/15 bg-black/40 backdrop-blur-sm pointer-events-none max-md:hidden" aria-hidden="true"></div>';
}
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <?php if ($isOwner): ?>
            <button type="button" class="group relative shrink-0 rounded-full cursor-pointer outline-3 outline-offset-2 outline-white/40 transition-colors hover:outline-[var(--color-accent)] focus-visible:outline-[var(--color-accent)]"
                    data-open-avatar aria-haspopup="dialog" aria-label="Alterar foto de perfil">
                <?= \App\Core\Avatar::html($user['username'], $user['avatar'], 'size-16 text-2xl outline-none!') ?>
                <span class="absolute -right-0.5 -bottom-0.5 grid place-items-center size-6 rounded-full bg-accent text-accent-content opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100 pointer-coarse:opacity-100 [&_svg]:size-3.5">
                    <?php require dirname(__DIR__) . '/icons/pencil.svg'; ?>
                </span>
            </button>
        <?php else: ?>
            <?= \App\Core\Avatar::html($user['username'], $user['avatar'], 'size-16 text-2xl outline-3! outline-offset-2!') ?>
        <?php endif; ?>
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold break-words"><?= htmlspecialchars($user['username']) ?></h1>
            <?php if ($isOwner): ?>
                <p class="text-sm text-base-content/70"><?= $user['is_private'] ? 'Perfil privado' : 'Perfil público' ?></p>
            <?php endif; ?>
            <?php
            $listsPath = $isOwner ? '/' : '/users/' . rawurlencode($user['username']) . '/';
            $followerText = $followerCount . ($followerCount === 1 ? ' seguidor' : ' seguidores');
            ?>
            <?php if (!$canView): ?>
                <p class="text-sm mt-1 max-sm:flex max-sm:flex-wrap max-sm:gap-x-3 max-sm:*:whitespace-nowrap">
                    <span><?= $followerText ?></span>
                    <span class="max-sm:hidden">·</span>
                    <span>A seguir <?= $followingCount ?></span>
                </p>
            <?php else: ?>
                <p class="text-sm mt-1 max-sm:flex max-sm:flex-wrap max-sm:gap-x-3 max-sm:*:whitespace-nowrap">
                    <a href="<?= $listsPath ?>followers" class="link link-hover"><?= $followerText ?></a>
                    <?php if ($requestCount): ?>
                        <span class="max-sm:hidden">·</span> <a href="/follow-requests" class="link link-hover"><?= $requestCount ?> <?= $requestCount === 1 ? 'pedido' : 'pedidos' ?></a>
                    <?php endif; ?>
                    <span class="max-sm:hidden">·</span>
                    <a href="<?= $listsPath ?>following" class="link link-hover">A seguir <?= $followingCount ?></a>
                </p>
            <?php endif; ?>
        </div>
        <?php if ($isOwner): ?>
            <div class="flex flex-wrap justify-end gap-2 max-w-40">
                <a href="/settings" class="btn btn-sm tooltip inline-flex! sm:before:hidden! sm:after:hidden!" data-tip="Definições">
                    <?php require dirname(__DIR__) . '/icons/settings.svg'; ?>
                    <span class="max-sm:sr-only">Definições</span>
                </a>
                <?php if ($reviewedGames): ?>
                    <button type="button" class="btn btn-sm tooltip tooltip-left inline-flex! sm:before:hidden! sm:after:hidden!" data-tip="Editar fundo"
                            data-open-background="<?= $backgroundGame ?>" aria-haspopup="dialog">
                        <?php require dirname(__DIR__) . '/icons/image.svg'; ?>
                        <span class="max-sm:sr-only">Editar fundo</span>
                    </button>
                <?php endif; ?>
                <button type="submit" form="logout-form" class="btn btn-sm tooltip tooltip-left max-sm:inline-flex! sm:hidden! text-error" data-tip="Sair" aria-label="Sair">
                    <?php require dirname(__DIR__) . '/icons/log-out.svg'; ?>
                </button>
            </div>
        <?php else: ?>
            <form action="/users/<?= rawurlencode($user['username']) ?>/follow" method="post">
                <?= \App\Core\Csrf::field() ?>
                <?php if ($followStatus === 'accepted'): ?>
                    <button type="submit" class="btn btn-sm">Deixar de seguir</button>
                <?php elseif ($followStatus === 'pending'): ?>
                    <button type="submit" class="btn btn-sm">Cancelar pedido</button>
                <?php else: ?>
                    <button type="submit" class="btn btn-accent btn-sm"><?= $user['is_private'] ? 'Pedir para seguir' : 'Seguir' ?></button>
                <?php endif; ?>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($hasRequested): ?>
        <div class="card bg-base-100 border border-base-300 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4">
                <p><?= htmlspecialchars($user['username']) ?> pediu para seguir o seu perfil.</p>
                <?php
                $requester = $user['username'];
                require dirname(__DIR__) . '/partials/follow-request-actions.php';
                ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$canView): ?>
        <div class="card bg-base-100 border border-base-300">
            <div class="card-body">
                <h2 class="text-lg font-bold">Este perfil é privado</h2>
                <p>As resenhas de <?= htmlspecialchars($user['username']) ?> só estão visíveis para quem <?= htmlspecialchars($user['username']) ?> aceitar como seguidor.</p>
                <?php if ($followStatus === 'pending'): ?>
                    <p class="text-base-content/70">O seu pedido foi enviado e aguarda resposta.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <h2 class="text-xl font-bold mb-4">Jogos e resenhas</h2>

        <?php if (!$reviews): ?>
            <p class="text-base-content/70">Ainda não há jogos neste perfil.</p>
        <?php endif; ?>

        <div class="flex flex-col gap-4">
            <?php
            $showGame = true;

            foreach ($reviews as $item) {
                require dirname(__DIR__) . '/partials/review-card.php';
            }
            ?>
        </div>

        <?php
        $lastId = $reviews ? 'review-' . (int) end($reviews)['id'] : '';
        require dirname(__DIR__) . '/partials/show-more.php';
        ?>
    <?php endif; ?>
</div>

<?php
if ($loggedIn) {
    require dirname(__DIR__) . '/partials/review-modal.php';
}

if ($isOwner) {
    require dirname(__DIR__) . '/partials/avatar-modal.php';
}

if ($reviewedGames) {
    require dirname(__DIR__) . '/partials/background-modal.php';
}

require dirname(__DIR__) . '/partials/footer.php';
?>
