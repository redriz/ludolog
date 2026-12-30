<?php if ($hasMore): ?>
    <div class="text-center mt-6">
        <a href="?pagina=<?= $page + 1 ?>#review-<?= (int) $reviews[array_key_last($reviews)]['id'] ?>" class="btn">Mostrar mais</a>
    </div>
<?php endif; ?>
