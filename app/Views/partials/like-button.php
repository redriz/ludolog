<form action="<?= $likeAction ?>" method="post">
    <?= \App\Core\Csrf::field() ?>
    <button type="submit" class="btn btn-ghost btn-sm -ml-3 max-sm:-ml-2 max-sm:px-2 whitespace-nowrap <?= $isLiked ? 'text-error [&_svg]:fill-current' : '' ?>"
            aria-label="Gostei (<?= (int) $likeCount ?>)<?= $isLiked ? ', retirar gosto' : '' ?>">
        <?php require dirname(__DIR__) . '/icons/heart.svg'; ?>
        Gostei (<?= (int) $likeCount ?>)
    </button>
</form>
