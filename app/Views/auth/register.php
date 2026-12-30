<?php
$title = 'Criar conta';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="card bg-base-100 border border-base-300 max-w-sm mx-auto">
    <div class="card-body">
        <h1 class="text-2xl font-bold mb-2">Criar conta</h1>

        <?php if (!empty($errors)): ?>
            <div role="alert" class="alert alert-error alert-soft">
                <ul class="flex flex-col gap-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/register" method="post" class="flex flex-col gap-4">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label for="username" class="block mb-1">Nome de utilizador</label>
                <input id="username" name="username" type="text" class="input w-full" required
                       minlength="3" maxlength="30" autocomplete="username" aria-describedby="username-help"
                       value="<?= htmlspecialchars($username ?? '') ?>">
                <p id="username-help" class="text-sm text-base-content/70 mt-1">3 a 30 letras sem acentos, números ou _.</p>
            </div>
            <div>
                <label for="email" class="block mb-1">E-mail</label>
                <input id="email" name="email" type="email" class="input w-full" required autocomplete="email"
                       value="<?= htmlspecialchars($email ?? '') ?>">
            </div>
            <div>
                <label for="password" class="block mb-1">Palavra-passe</label>
                <input id="password" name="password" type="password" class="input w-full" required
                       minlength="8" maxlength="16" autocomplete="new-password" aria-describedby="password-help">
                <p id="password-help" class="text-sm text-base-content/70 mt-1">8 a 16 caracteres, com maiúsculas, minúsculas e um caráter especial.</p>
            </div>
            <div>
                <label for="password_confirm" class="block mb-1">Confirmar palavra-passe</label>
                <input id="password_confirm" name="password_confirm" type="password" class="input w-full" required
                       minlength="8" maxlength="16" autocomplete="new-password">
            </div>
            <div class="flex items-start gap-3">
                <input id="accept_terms" name="accept_terms" type="checkbox" value="1" class="checkbox checkbox-accent checkbox-sm mt-0.5"
                       required <?= !empty($acceptedTerms) ? 'checked' : '' ?>>
                <p>
                    <label for="accept_terms" class="cursor-pointer">Li e aceito os Termos e Condições e tomei conhecimento da Política de Privacidade.</label>
                    <a href="/terms" class="link" data-open-terms>Ler os termos</a>
                </p>
            </div>
            <button type="submit" class="btn btn-accent w-full">Criar conta</button>
        </form>

        <p class="text-center mt-2">Já tem conta? <a href="/login" class="link">Entrar</a></p>
    </div>
</div>

<?php
require dirname(__DIR__) . '/partials/terms-modal.php';
require dirname(__DIR__) . '/partials/footer.php';
?>
