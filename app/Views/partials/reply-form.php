<?php
$hasReplyError = $form && $form['id'] === 0 && $form['reply_to'] === $commentId;
$isOwnComment = (int) $comment['user_id'] === (int) $_SESSION['user_id'];
$replyPrefix = $isDeleted || $isOwnComment ? '' : '@' . $comment['username'];
$replyBody = $replyPrefix === '' ? '' : $replyPrefix . ' ';
?>
<form id="reply-<?= $commentId ?>" data-prefix="<?= htmlspecialchars($replyPrefix) ?>" action="/reviews/<?= (int) $review['id'] ?>/comments" method="post" class="flex flex-col gap-3 mt-2" <?= $hasReplyError ? '' : 'hidden' ?>>
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="reply_to" value="<?= $commentId ?>">
    <?php if ($hasReplyError): ?>
        <div role="alert" class="alert alert-error alert-soft"><?= htmlspecialchars($form['error']) ?></div>
    <?php endif; ?>
    <textarea name="body" rows="2" maxlength="1000" required class="textarea w-full" data-mentions="<?= (int) $review['id'] ?>"
              aria-label="Responder ao comentário"><?= htmlspecialchars($hasReplyError ? $form['body'] : $replyBody) ?></textarea>
    <button type="submit" class="btn btn-accent btn-sm self-end">Responder</button>
</form>
