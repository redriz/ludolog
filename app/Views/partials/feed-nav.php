<?php
$feedLinks = [
    'recent' => ['/', 'newspaper', 'Feed'],
    'following' => ['/feed/following', 'users', 'A seguir'],
    'rankings' => ['/rankings', 'trophy', 'Rankings'],
];
?>
<nav class="max-sm:hidden grid grid-cols-3 gap-1 w-full max-w-2xl mx-auto mb-6 lg:sticky lg:top-24 lg:flex lg:flex-col lg:self-start lg:max-w-44 lg:mx-0 lg:mb-0" aria-label="Menu do feed">
    <?php foreach ($feedLinks as $key => [$path, $icon, $label]): ?>
        <a href="<?= $path ?>" <?= $key === $activeFeed ? 'aria-current="page"' : '' ?>
           class="flex items-center gap-3 h-10 px-3 rounded-field font-semibold transition-colors hover:bg-[var(--color-base-300)] max-lg:justify-center max-lg:gap-2 max-lg:text-sm <?= $key === $activeFeed ? 'bg-[var(--color-base-300)] [&_svg]:text-[var(--color-accent)]' : 'text-base-content/70' ?>">
            <?php require dirname(__DIR__) . "/icons/$icon.svg"; ?>
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</nav>
