<?php $needsPassword = $dialogId === 'delete-user'; ?>
<dialog id="<?= $dialogId ?>" <?= $passwordError === $dialogId ? 'data-open-on-load' : '' ?> class="modal" aria-label="<?= htmlspecialchars($dialogTitle) ?>">
    <div class="modal-box border border-base-300 max-w-md">
        <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($dialogTitle) ?></h3>
        <p><?= htmlspecialchars($dialogText) ?></p>
        <form action="<?= $dialogAction ?>" method="post">
            <?= \App\Core\Csrf::field() ?>
            <?php
            if ($needsPassword) {
                $passwordAttributes = 'required';
                require __DIR__ . '/password-field.php';
            }
            ?>
            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancelar</button>
                <button type="submit" class="btn <?= $dialogButtonClass ?? 'btn-error' ?>"><?= $dialogButton ?></button>
            </div>
        </form>
    </div>
</dialog>
