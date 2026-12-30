<?php if ($passwordError === $dialogId): ?>
    <div role="alert" class="alert alert-error alert-soft mt-4">A palavra-passe está incorreta.</div>
<?php endif; ?>
<label for="<?= $dialogId ?>-password" class="block mt-4 mb-1">A sua palavra-passe de administração</label>
<input id="<?= $dialogId ?>-password" name="admin_password" type="password" class="input w-full" autocomplete="current-password" <?= $passwordAttributes ?>>
