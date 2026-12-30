<div class="flex gap-2">
    <form action="/users/<?= rawurlencode($requester) ?>/accept" method="post">
        <?= \App\Core\Csrf::field() ?>
        <button type="submit" class="btn btn-accent btn-xs">Aceitar</button>
    </form>
    <form action="/users/<?= rawurlencode($requester) ?>/remove" method="post">
        <?= \App\Core\Csrf::field() ?>
        <button type="submit" class="btn btn-ghost btn-xs">Recusar</button>
    </form>
</div>
