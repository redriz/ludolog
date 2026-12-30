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

        <form action="/settings" method="post" class="flex flex-col gap-4">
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
                <p id="private-help" class="text-sm text-base-content/70 mt-1">Os outros veem só o seu nome e a sua foto. As suas resenhas deixam de aparecer no início e nas páginas dos jogos.</p>
            </div>
            <button type="submit" class="btn btn-accent w-full">Guardar</button>
        </form>

        <p class="text-center mt-2"><a href="/users/<?= rawurlencode($user['username']) ?>" class="link">Ver o meu perfil</a></p>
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

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
