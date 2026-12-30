<form action="<?= $likeAction ?>" method="post">
    <?= \App\Core\Csrf::field() ?>
    <button type="submit" class="btn btn-ghost btn-sm -ml-3 <?= $isLiked ? 'text-error [&_svg]:fill-current' : '' ?>"
            aria-label="<?= $isLiked ? 'Retirar gosto' : 'Gostar' ?> (<?= (int) $likeCount ?>)">
        <?php require dirname(__DIR__) . '/icons/heart.svg'; ?>
        <?= (int) $likeCount ?>
    </button>
</form>
