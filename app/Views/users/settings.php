<?php
$title = 'Definições';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="card bg-base-100 border border-base-300 max-w-md mx-auto">
    <div class="card-body">
        <h1 class="text-2xl font-bold mb-2">Definições</h1>

        <?php if (!empty($success)): ?>
            <div role="status" class="alert alert-success alert-soft"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div role="alert" class="alert alert-error alert-soft">
                <ul class="flex flex-col gap-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="settings-form" action="/settings" method="post" class="flex flex-col gap-4">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label for="username" class="block mb-1">Nome de utilizador</label>
                <input id="username" name="username" type="text" class="input w-full" required
                       minlength="3" maxlength="30" autocomplete="username" aria-describedby="username-help"
                       value="<?= htmlspecialchars($form['username']) ?>">
                <p id="username-help" class="text-sm text-base-content/70 mt-1">3 a 30 letras sem acentos, números ou _.</p>
            </div>
            <div>
                <label for="email" class="block mb-1">E-mail</label>
                <input id="email" name="email" type="email" class="input w-full" required maxlength="255" autocomplete="email"
                       value="<?= htmlspecialchars($form['email']) ?>">
            </div>
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input name="is_private" type="checkbox" value="1" class="toggle toggle-accent"
                           aria-describedby="private-help" <?= $form['is_private'] ? 'checked' : '' ?>>
                    Perfil privado
                </label>
                <p id="private-help" class="text-sm text-base-content/70 mt-1">Só quem aceitar como seguidor vê as suas resenhas. Os outros veem só o seu nome, a sua foto e quantas pessoas segue e o seguem.</p>
            </div>
            <button type="submit" class="btn btn-accent w-full">Guardar</button>
        </form>

        <p class="text-center mt-2"><a href="/users/<?= rawurlencode($user['username']) ?>" class="link">Ver o meu perfil</a></p>
        <?php if (\App\Core\Auth::isAdmin()): ?>
            <a href="/admin" class="btn w-full">
                <?php require dirname(__DIR__) . '/icons/shield.svg'; ?>
                Administração
            </a>
        <?php endif; ?>
    </div>
</div>

<div id="password" class="card bg-base-100 border border-base-300 max-w-md mx-auto mt-6">
    <div class="card-body">
        <h2 class="text-xl font-bold mb-2">Mudar palavra-passe</h2>

        <?php if (!empty($passwordErrors)): ?>
            <div role="alert" class="alert alert-error alert-soft">
                <ul class="flex flex-col gap-1">
                    <?php foreach ($passwordErrors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/settings/password#password" method="post" class="flex flex-col gap-4">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label for="current_password" class="block mb-1">Palavra-passe atual</label>
                <input id="current_password" name="current_password" type="password" class="input w-full" required
                       autocomplete="current-password">
            </div>
            <div>
                <label for="new_password" class="block mb-1">Nova palavra-passe</label>
                <input id="new_password" name="password" type="password" class="input w-full" required
                       minlength="8" maxlength="16" autocomplete="new-password" aria-describedby="new-password-help">
                <p id="new-password-help" class="text-sm text-base-content/70 mt-1">8 a 16 caracteres, com maiúsculas, minúsculas e um caráter especial.</p>
            </div>
            <div>
                <label for="password_confirm" class="block mb-1">Confirmar nova palavra-passe</label>
                <input id="password_confirm" name="password_confirm" type="password" class="input w-full" required
                       minlength="8" maxlength="16" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-accent w-full">Mudar palavra-passe</button>
        </form>
    </div>
</div>

<div class="card bg-base-100 border border-base-300 max-w-md mx-auto mt-6">
    <div class="card-body">
        <h2 class="text-xl font-bold">Eliminar conta</h2>
        <p class="text-base-content/70 mb-2">O seu perfil e as suas resenhas deixam de aparecer no site.</p>
        <button type="button" class="btn btn-error btn-outline w-full"
                onclick="document.getElementById('delete-account').showModal()">Eliminar conta</button>
    </div>
</div>

<dialog id="delete-account" class="modal" aria-labelledby="delete-account-title">
    <div class="modal-box border border-base-300 max-w-md">
        <h2 id="delete-account-title" class="text-xl font-bold mb-2">Eliminar a sua conta?</h2>
        <p class="mb-4">Não poderá voltar a entrar nem recuperar a conta. Os comentários que escreveu continuam visíveis, sem o seu nome. Os registos ficam guardados, inativos; para os apagar de vez, veja os <a href="/terms" class="link" target="_blank">termos</a>.</p>

        <?php if (!empty($deleteError)): ?>
            <div role="alert" class="alert alert-error alert-soft mb-4"><?= htmlspecialchars($deleteError) ?></div>
        <?php endif; ?>

        <form action="/settings/delete" method="post">
            <?= \App\Core\Csrf::field() ?>
            <label for="delete_password" class="block mb-1">Escreva a sua palavra-passe para confirmar</label>
            <input id="delete_password" name="password" type="password" class="input w-full" required
                   autocomplete="current-password">
            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                <button type="submit" class="btn btn-error">Eliminar conta</button>
            </div>
        </form>
    </div>
</dialog>

<?php if (!empty($requestCount)): ?>
    <dialog id="accept-requests" class="modal" aria-labelledby="accept-requests-title">
        <div class="modal-box border border-base-300 max-w-md">
            <h2 id="accept-requests-title" class="text-xl font-bold mb-2">Tornar o perfil público?</h2>
            <p>
                <?php if ($requestCount === 1): ?>
                    Tem 1 pedido para seguir por responder, que será aceite automaticamente.
                <?php else: ?>
                    Tem <?= $requestCount ?> pedidos para seguir por responder, que serão todos aceites automaticamente.
                <?php endif; ?>
                As suas resenhas passam a ser visíveis para toda a gente.
            </p>
            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                <button type="submit" form="settings-form" name="accept_requests" value="1" class="btn btn-accent">Aceitar e tornar público</button>
            </div>
        </div>
    </dialog>
    <script>
        document.getElementById('accept-requests').showModal();
    </script>
<?php endif; ?>

<?php if (!empty($deleteError)): ?>
    <script>
        document.getElementById('delete-account').showModal();
    </script>
<?php endif; ?>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
