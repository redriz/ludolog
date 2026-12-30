<?php $unreadCount = \App\Core\HeaderData::$unreadCount; ?>
<details id="notifications-menu" class="dropdown dropdown-end">
    <summary data-tip="Notificações" class="btn btn-ghost btn-sm btn-square size-10 tooltip tooltip-bottom inline-flex! relative"
             aria-label="Notificações<?= $unreadCount ? ' (' . $unreadCount . ' por ler)' : '' ?>">
        <?php require dirname(__DIR__) . '/icons/bell.svg'; ?>
        <?php if ($unreadCount): ?>
            <span id="unread-badge" class="absolute top-0.5 right-0.5 min-w-4 h-4 px-1 rounded-full bg-error text-error-content text-[0.625rem] leading-4 font-bold text-center"><?= $unreadCount > 99 ? '99+' : $unreadCount ?></span>
        <?php endif; ?>
    </summary>
    <div class="dropdown-content z-20 mt-2 w-96 max-sm:fixed! max-sm:inset-x-2! max-sm:top-16! max-sm:w-auto rounded-box bg-base-100 border border-base-300">
        <p class="px-4 py-3 font-bold border-b border-base-300">Notificações</p>
        <div class="flex flex-col gap-1 p-2 max-h-[60vh] overflow-y-auto">
            <?php
            foreach (\App\Core\HeaderData::$notifications as $notification) {
                require __DIR__ . '/notification.php';
            }
            ?>
            <?php if (!\App\Core\HeaderData::$notifications): ?>
                <p class="p-3 text-sm text-base-content/70">Ainda não tem notificações.</p>
            <?php endif; ?>
        </div>
        <div class="p-2 border-t border-base-300">
            <a href="/notifications" class="btn btn-ghost btn-sm w-full">Ver todas</a>
        </div>
    </div>
</details>
