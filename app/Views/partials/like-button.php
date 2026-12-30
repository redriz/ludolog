<div class="flex items-center -ml-3 max-sm:-ml-2 <?= $isLiked ? 'text-error' : '' ?>">
    <form action="<?= $likeAction ?>" method="post">
        <?= \App\Core\Csrf::field() ?>
        <button type="submit" class="btn btn-ghost btn-sm max-sm:px-2 whitespace-nowrap <?= $likeCount > 0 ? 'pr-1!' : '' ?> <?= $isLiked ? 'text-error [&_svg]:fill-current' : '' ?>"
                aria-label="<?= $isLiked ? 'Gostei, retirar gosto' : 'Gostei' ?>">
            <?php require dirname(__DIR__) . '/icons/heart.svg'; ?>
            Gostei
        </button>
    </form>
    <?php if ($likeCount > 0): ?>
        <button type="button" class="btn btn-ghost btn-sm px-1 -ml-1 <?= $isLiked ? 'text-error' : '' ?>" data-show-likes="<?= $likeAction ?>s"
                aria-label="Ver quem gostou (<?= (int) $likeCount ?>)">(<?= (int) $likeCount ?>)</button>
    <?php endif; ?>
</div>
