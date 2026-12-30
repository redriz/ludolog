<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none" aria-hidden="true">
    <img class="w-full h-full object-cover <?= $backgroundClass ?>" alt=""
         src="<?= htmlspecialchars(\App\Models\Game::coverUrl($backgroundId, 't_1080p')) ?>">
    <div class="absolute inset-0 bg-linear-to-b from-transparent to-[var(--color-base-200)] to-90%"></div>
</div>
