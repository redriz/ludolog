<?php
$notificationUrl = match ($notification['type']) {
    'review_like', 'review_mention' => '/reviews/' . (int) $notification['review_id'],
    'review_comment', 'comment_reply', 'comment_mention' => '/reviews/' . (int) $notification['review_id'] . '#comment-' . (int) $notification['comment_id'],
    default => '/users/' . rawurlencode($notification['username']),
};
$showActions = $notification['type'] === 'follow_request' && $notification['is_pending'];
?>
<div class="p-3 rounded-field hover:bg-base-200 <?= $notification['read_at'] === null ? 'bg-base-200' : '' ?>">
    <a href="<?= $notificationUrl ?>" class="flex items-start gap-3">
        <span class="avatar-letter bg-base-300 size-8 shrink-0 rounded-full grid place-items-center text-sm" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($notification['username'], 0, 1))) ?></span>
        <span class="flex-1 min-w-0">
            <span class="block text-sm break-words">
                <strong><?= htmlspecialchars($notification['username']) ?></strong>
                <?= \App\Models\Notification::MESSAGES[$notification['type']] ?>
                <?php if ($notification['title'] !== null): ?>
                    <strong><?= htmlspecialchars($notification['title']) ?></strong>
                <?php endif; ?>
            </span>
            <span class="block text-xs text-base-content/70 mt-1"><?= date('d/m/Y H:i', strtotime($notification['created_at'])) ?></span>
        </span>
        <?php if ($notification['read_at'] === null): ?>
            <span class="size-2 mt-1.5 shrink-0 rounded-full bg-accent" role="img" aria-label="Por ler"></span>
        <?php endif; ?>
    </a>
    <?php if ($showActions): ?>
        <?php $requester = $notification['username']; ?>
        <div class="mt-2 pl-11">
            <?php require __DIR__ . '/follow-request-actions.php'; ?>
        </div>
    <?php endif; ?>
</div>
