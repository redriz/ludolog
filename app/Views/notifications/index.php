<?php
$title = 'Notificações';
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between gap-4 mb-4">
        <h1 class="text-2xl font-bold">Notificações</h1>
        <?php require dirname(__DIR__) . '/partials/follow-requests-link.php'; ?>
    </div>

    <?php if (!$notifications): ?>
        <p class="text-base-content/70">Ainda não tem notificações.</p>
    <?php else: ?>
        <div class="card bg-base-100 border border-base-300">
            <div class="flex flex-col gap-1 p-2">
                <?php foreach ($notifications as $notification): ?>
                    <div id="notification-<?= (int) $notification['id'] ?>">
                        <?php require dirname(__DIR__) . '/partials/notification.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php
    $lastId = $notifications ? 'notification-' . (int) end($notifications)['id'] : '';
    require dirname(__DIR__) . '/partials/show-more.php';
    ?>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
