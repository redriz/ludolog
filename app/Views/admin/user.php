<?php
$title = 'Gerir ' . $account['username'];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-3xl mx-auto">
    <a href="/admin" class="link link-hover text-sm text-base-content/70">← Administração</a>

    <div class="flex items-center gap-4 mt-4 mb-6">
        <?= \App\Core\Avatar::html($account['username'], $account['avatar'], 'size-16 text-2xl') ?>
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold break-words"><?= htmlspecialchars($account['username']) ?></h1>
            <div class="flex flex-wrap items-center gap-2 text-sm text-base-content/70">
                <span>Desde <?= date('d/m/Y', strtotime($account['created_at'])) ?> · <?= $account['is_private'] ? 'Perfil privado' : 'Perfil público' ?></span>
                <?php require __DIR__ . '/status.php'; ?>
            </div>
        </div>
        <div class="flex flex-wrap justify-end gap-2 shrink-0 max-sm:max-w-32">
            <?php if ($account['avatar'] !== null): ?>
                <button type="button" class="btn btn-ghost btn-sm text-error" onclick="document.getElementById('delete-avatar').showModal()">Remover foto</button>
            <?php endif; ?>
            <?php if ($status === 'active'): ?>
                <a href="/users/<?= rawurlencode($account['username']) ?>" class="btn btn-sm">Ver perfil</a>
            <?php endif; ?>
        </div>
    </div>

    <?php
    if ($account['avatar'] !== null) {
        $dialogId = 'delete-avatar';
        $dialogTitle = 'Remover a foto de ' . $account['username'] . '?';
        $dialogText = 'A foto será apagada do site e não é possível recuperá-la.';
        $dialogAction = '/admin/users/' . $accountId . '/avatar/delete';
        $dialogButton = 'Remover foto';
        require __DIR__ . '/confirm.php';
    }
    ?>

    <?php if ($success): ?>
        <div role="status" class="alert alert-success alert-soft mb-6"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div role="alert" class="alert alert-error alert-soft mb-6">
            <ul class="flex flex-col gap-1">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($status === 'deleted'): ?>
        <p class="mb-8 text-base-content/70">Esta conta foi eliminada em <?= date('d/m/Y', strtotime($account['deleted_at'])) ?> e não pode ser editada nem reativada.</p>
    <?php else: ?>
        <section class="card bg-base-100 border border-base-300 mb-6">
            <div class="card-body">
                <h2 class="text-xl font-bold mb-2">Dados da conta</h2>
                <form id="account-form" action="/admin/users/<?= $accountId ?>" method="post" class="grid sm:grid-cols-2 gap-4">
                    <?= \App\Core\Csrf::field() ?>
                    <div>
                        <label for="username" class="block mb-1">Nome de utilizador</label>
                        <input id="username" name="username" type="text" class="input w-full" required minlength="3" maxlength="30"
                               autocomplete="off" value="<?= htmlspecialchars($form['username']) ?>">
                    </div>
                    <div>
                        <label for="email" class="block mb-1">E-mail</label>
                        <input id="email" name="email" type="email" class="input w-full" required maxlength="255"
                               autocomplete="off" value="<?= htmlspecialchars($form['email']) ?>">
                    </div>
                    <button type="submit" class="btn btn-accent sm:col-span-2 sm:justify-self-end">Guardar</button>
                </form>
            </div>
        </section>

        <?php
        $dialogId = 'update-user';
        $passwordAttributes = 'form="account-form"';
        ?>
        <dialog id="update-user" <?= $passwordError === 'update-user' ? 'data-open-on-load' : '' ?> class="modal" aria-labelledby="update-user-title">
            <div class="modal-box border border-base-300 max-w-md">
                <h3 id="update-user-title" class="text-xl font-bold mb-2">Guardar os dados de <?= htmlspecialchars($account['username']) ?>?</h3>
                <p>A pessoa passa a entrar com o novo nome de utilizador ou e-mail.</p>
                <?php require __DIR__ . '/password-field.php'; ?>
                <div class="modal-action">
                    <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                    <button type="submit" form="account-form" class="btn btn-accent">Guardar</button>
                </div>
            </div>
        </dialog>

        <section class="card bg-base-100 border border-base-300 mb-6">
            <div class="card-body">
                <h2 class="text-xl font-bold">Privacidade</h2>
                <p class="text-base-content/70 mb-2"><?= $account['is_private']
                    ? 'O perfil é privado: só os seguidores aceites veem as resenhas, os seguidores e quem segue.'
                    : 'O perfil é público: toda a gente vê as resenhas, os seguidores e quem segue.' ?></p>
                <div>
                    <button type="button" class="btn" onclick="document.getElementById('change-privacy').showModal()"><?= $account['is_private'] ? 'Tornar público' : 'Tornar privado' ?></button>
                </div>
            </div>
        </section>
        <?php
        $dialogId = 'change-privacy';
        $dialogButtonClass = 'btn-accent';

        if ($account['is_private']) {
            $dialogTitle = 'Tornar público o perfil de ' . $account['username'] . '?';
            $dialogText = 'As resenhas passam a ser visíveis para toda a gente.' . match ($requestCount) {
                0 => '',
                1 => ' O pedido para seguir por responder será aceite automaticamente.',
                default => " Os $requestCount pedidos para seguir por responder serão aceites automaticamente.",
            };
            $dialogAction = '/admin/users/' . $accountId . '/public';
            $dialogButton = 'Tornar público';
        } else {
            $dialogTitle = 'Tornar privado o perfil de ' . $account['username'] . '?';
            $dialogText = 'As resenhas passam a ser visíveis só para os seguidores, e o perfil sai dos rankings. Os seguidores atuais mantêm-se.';
            $dialogAction = '/admin/users/' . $accountId . '/private';
            $dialogButton = 'Tornar privado';
        }

        require __DIR__ . '/confirm.php';
        unset($dialogButtonClass);
        ?>

        <?php if (!$account['is_admin']): ?>
            <section class="card bg-base-100 border border-base-300 mb-10">
                <div class="card-body">
                    <h2 class="text-xl font-bold">Estado da conta</h2>
                    <p class="text-base-content/70 mb-2">Uma conta desativada não entra nem aparece no site, e pode ser reativada. Uma conta eliminada não pode ser recuperada.</p>
                    <div class="flex flex-wrap gap-2">
                        <?php if ($status === 'active'): ?>
                            <button type="button" class="btn" onclick="document.getElementById('disable-user').showModal()">Desativar conta</button>
                        <?php else: ?>
                            <form action="/admin/users/<?= $accountId ?>/enable" method="post">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" class="btn btn-accent">Reativar conta</button>
                            </form>
                        <?php endif; ?>
                        <button type="button" class="btn btn-error btn-outline" onclick="document.getElementById('delete-user').showModal()">Eliminar conta</button>
                    </div>
                </div>
            </section>
            <?php
            $dialogId = 'disable-user';
            $dialogTitle = 'Desativar a conta de ' . $account['username'] . '?';
            $dialogText = 'A pessoa deixa de conseguir entrar, e o perfil e as resenhas deixam de aparecer. Pode reativar a conta mais tarde.';
            $dialogAction = '/admin/users/' . $accountId . '/disable';
            $dialogButton = 'Desativar';
            require __DIR__ . '/confirm.php';

            $dialogId = 'delete-user';
            $dialogTitle = 'Eliminar a conta de ' . $account['username'] . '?';
            $dialogText = 'O e-mail e a foto são apagados e a conta não pode ser recuperada.';
            $dialogAction = '/admin/users/' . $accountId . '/delete';
            $dialogButton = 'Eliminar conta';
            require __DIR__ . '/confirm.php';
            ?>
        <?php endif; ?>
    <?php endif; ?>

    <section class="grid items-start sm:grid-cols-2 gap-4 mb-10" aria-label="Seguidores e quem segue">
        <?php
        $peopleTitle = 'Seguidores';
        $people = $followers;
        require __DIR__ . '/people.php';

        $peopleTitle = 'A seguir';
        $people = $following;
        require __DIR__ . '/people.php';
        ?>
    </section>

    <section id="reviews" class="mb-10">
        <h2 class="text-xl font-bold mb-4">Resenhas</h2>
        <?php if (!$reviews): ?>
            <p class="text-base-content/70">Não há resenhas.</p>
        <?php else: ?>
            <ul class="card bg-base-100 border border-base-300">
                <?php foreach ($reviews as $review): ?>
                    <?php $dialogId = 'delete-review-' . (int) $review['id']; ?>
                    <li class="flex items-start gap-4 px-4 py-3 not-last:border-b border-base-300">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold break-words">
                                <a href="/games/<?= (int) $review['igdb_id'] ?>" class="hover:underline"><?= htmlspecialchars($review['title']) ?></a>
                                <span class="font-normal text-sm text-base-content/70">· <?= str_replace('.', ',', (string) ($review['rating'] / 2)) ?> em 5 · <?= date('d/m/Y', strtotime($review['created_at'])) ?></span>
                            </p>
                            <p class="whitespace-pre-line break-words <?= $review['body'] === null ? 'text-base-content/70' : '' ?>"><?= htmlspecialchars($review['body'] ?? 'Sem texto.') ?></p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm text-error" onclick="document.getElementById('<?= $dialogId ?>').showModal()"
                                aria-label="Apagar a resenha de <?= htmlspecialchars($review['title']) ?>">Apagar</button>
                        <?php
                        $dialogTitle = 'Apagar a resenha?';
                        $dialogText = 'A resenha de ' . $review['title'] . ', os comentários e os gostos serão apagados. Não é possível recuperar.';
                        $dialogAction = '/admin/reviews/' . (int) $review['id'] . '/delete';
                        $dialogButton = 'Apagar';
                        require __DIR__ . '/confirm.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section id="comments">
        <h2 class="text-xl font-bold mb-4">Comentários</h2>
        <?php if (!$comments): ?>
            <p class="text-base-content/70">Não há comentários.</p>
        <?php else: ?>
            <ul class="card bg-base-100 border border-base-300">
                <?php foreach ($comments as $comment): ?>
                    <?php $dialogId = 'delete-comment-' . (int) $comment['id']; ?>
                    <li class="flex items-start gap-4 px-4 py-3 not-last:border-b border-base-300">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-base-content/70 break-words">Na resenha de <?= htmlspecialchars($comment['review_author']) ?> sobre <?= htmlspecialchars($comment['title']) ?> · <?= date('d/m/Y', strtotime($comment['created_at'])) ?></p>
                            <p class="whitespace-pre-line break-words"><?= htmlspecialchars($comment['body']) ?></p>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm text-error" onclick="document.getElementById('<?= $dialogId ?>').showModal()"
                                aria-label="Apagar o comentário sobre <?= htmlspecialchars($comment['title']) ?>">Apagar</button>
                        <?php
                        $dialogTitle = 'Apagar o comentário?';
                        $dialogText = 'Não é possível recuperar.';
                        $dialogAction = '/admin/comments/' . (int) $comment['id'] . '/delete';
                        $dialogButton = 'Apagar';
                        require __DIR__ . '/confirm.php';
                        ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php
    $lastId = 'comments';
    require dirname(__DIR__) . '/partials/show-more.php';
    ?>
</div>

<script src="/js/admin.js"></script>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
