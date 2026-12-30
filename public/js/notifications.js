const notificationsMenu = document.getElementById('notifications-menu');

if (notificationsMenu) {
    notificationsMenu.addEventListener('toggle', async () => {
        const badge = document.getElementById('unread-badge');

        if (!notificationsMenu.open || !badge) {
            return;
        }

        const response = await fetch('/notifications/read', {
            method: 'POST',
            body: new FormData(document.getElementById('logout-form')),
        });

        if (response.ok) {
            badge.remove();
            notificationsMenu.querySelector('summary').setAttribute('aria-label', 'Notificações');
        }
    });
}
