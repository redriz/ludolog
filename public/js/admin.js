const accountForm = document.getElementById('account-form');
const accountDialog = document.getElementById('update-user');

if (accountForm) {
    const password = accountDialog.querySelector('input[type="password"]');

    accountForm.addEventListener('submit', event => {
        if (!accountDialog.open) {
            event.preventDefault();
            accountDialog.showModal();
            password.required = true;
        }
    });

    accountDialog.addEventListener('close', () => {
        password.required = false;
        password.value = '';
    });
}

document.querySelectorAll('dialog[data-open-on-load]').forEach(dialog => dialog.showModal());
