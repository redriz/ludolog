const userMenu = document.getElementById('user-menu');

if (userMenu) {
    document.addEventListener('click', event => {
        if (!userMenu.contains(event.target)) {
            userMenu.open = false;
        }
    });

    userMenu.addEventListener('keydown', event => {
        if (event.key === 'Escape' && userMenu.open) {
            userMenu.open = false;
            userMenu.querySelector('summary').focus();
        }
    });
}
