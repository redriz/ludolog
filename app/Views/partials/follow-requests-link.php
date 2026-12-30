<?php if (\App\Core\HeaderData::$isPrivate): ?>
    <?php $pendingCount = \App\Core\HeaderData::$requestCount; ?>
    <a href="/follow-requests" class="btn btn-sm">Pedidos<?= $pendingCount ? ' (' . $pendingCount . ')' : '' ?></a>
<?php endif; ?>
