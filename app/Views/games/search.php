<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buscar jogos - Ludolog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <form action="/games/search" method="get" class="input-group mb-4">
        <input name="q" class="form-control" placeholder="Nome do jogo"
               value="<?= htmlspecialchars($term) ?>">
        <button class="btn btn-primary">Buscar</button>
    </form>

    <?php if ($term !== '' && !$games): ?>
        <p>Nenhum jogo encontrado.</p>
    <?php endif; ?>

    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
        <?php foreach ($games as $game): ?>
            <a class="col text-decoration-none" href="/games/<?= (int) $game['id'] ?>">
                <?php if (isset($game['cover'])): ?>
                    <img class="img-fluid rounded" alt=""
                         src="https://images.igdb.com/igdb/image/upload/t_cover_big/<?= htmlspecialchars($game['cover']['image_id']) ?>.jpg">
                <?php endif; ?>
                <p class="small mt-1"><?= htmlspecialchars($game['name']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</body>
</html>