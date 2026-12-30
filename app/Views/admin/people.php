<details class="card bg-base-100 border border-base-300">
    <summary class="px-4 py-3 font-bold cursor-pointer"><?= $peopleTitle ?> (<?= count($people) ?>)</summary>
    <?php if (!$people): ?>
        <p class="px-4 pb-4 text-base-content/70">Ninguém.</p>
    <?php else: ?>
        <ul class="max-h-80 overflow-y-auto px-2 pb-2">
            <?php foreach ($people as $person): ?>
                <li>
                    <a href="/admin/users/<?= (int) $person['id'] ?>" class="flex items-center gap-3 p-2 rounded-field transition-colors hover:bg-[var(--color-base-300)]">
                        <?= \App\Core\Avatar::html($person['username'], $person['avatar'], 'size-8 text-sm') ?>
                        <span class="font-semibold truncate"><?= htmlspecialchars($person['username']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</details>
