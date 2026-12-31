<?php
$title = 'Entrar';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="card bg-base-100 border border-base-300 max-w-sm mx-auto">
    <div class="card-body">
        <h1 class="text-2xl font-bold mb-2">Entrar</h1>

        <?php if (!empty($success)): ?>
            <div role="status" class="alert alert-success alert-soft"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div role="alert" class="alert alert-error alert-soft"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/login" method="post" class="flex flex-col gap-4">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label for="login" class="block mb-1">E-mail ou nome de utilizador</label>
                <input id="login" name="login" type="text" class="input w-full" required autocomplete="username"
                       autocapitalize="none" spellcheck="false" value="<?= htmlspecialchars($login ?? '') ?>">
            </div>
            <div>
                <label for="password" class="block mb-1">Palavra-passe</label>
                <input id="password" name="password" type="password" class="input w-full" required
                       autocomplete="current-password">
            </div>
            <label class="flex items-center gap-3 w-fit cursor-pointer">
                <input name="remember" type="checkbox" value="1" class="checkbox checkbox-accent checkbox-sm"
                       <?= !empty($remember) ? 'checked' : '' ?>>
                Manter conectado
            </label>
            <button type="submit" class="btn btn-accent w-full">Entrar</button>
        </form>

        <p class="text-center mt-2">Ainda não tem conta? <a href="/register" class="link">Criar conta</a></p>
    </div>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
