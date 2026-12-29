<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($game['title']) ?> - Ludolog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <a href="/games/search" class="btn btn-outline-secondary btn-sm mb-4">← Buscar jogos</a>

    <div class="row g-4">
        <div class="col-8 col-md-3 mx-auto">
            <?php if ($game['cover_image_id']): ?>
                <img class="img-fluid rounded shadow" alt="Capa do jogo"
                     src="https://images.igdb.com/igdb/image/upload/t_cover_big/<?= htmlspecialchars($game['cover_image_id']) ?>.jpg">
            <?php else: ?>
                <div class="ratio ratio-1x1 bg-secondary-subtle rounded">
                    <div class="d-flex align-items-center justify-content-center">Sem capa</div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-12 col-md-9">
            <h1><?= htmlspecialchars($game['title']) ?></h1>

            <div class="mb-3">
                <?php foreach (array_filter(explode(', ', $game['platforms'] ?? '')) as $platform): ?>
                    <span class="badge text-bg-secondary"><?= htmlspecialchars($platform) ?></span>
                <?php endforeach; ?>
            </div>

            <p><?= nl2br(htmlspecialchars($game['summary'] ?? 'Sem sinopse.')) ?></p>

            <dl class="row">
                <dt class="col-sm-3">Desenvolvedora</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($game['developer'] ?: 'Não informada') ?></dd>

                <dt class="col-sm-3">Publisher</dt>
                <dd class="col-sm-9"><?= htmlspecialchars($game['publisher'] ?: 'Não informada') ?></dd>

                <dt class="col-sm-3">Lançamento</dt>
                <dd class="col-sm-9">
                    <?= $game['release_date'] ? date('d/m/Y', strtotime($game['release_date'])) : 'Não informado' ?>
                </dd>
            </dl>
        </div>
    </div>
</body>
</html>