<dialog id="background-modal" class="modal" aria-labelledby="background-modal-title">
    <div class="modal-box border border-base-300 p-0 w-11/12 max-w-4xl h-[80vh] flex flex-col overflow-hidden max-sm:w-full max-sm:max-w-none max-sm:h-dvh max-sm:max-h-none max-sm:rounded-none max-sm:border-0">
        <div class="flex items-center justify-between gap-4 px-4 py-3 border-b border-base-300">
            <div>
                <h2 id="background-modal-title" class="text-xl font-bold">Fundo do perfil</h2>
                <p class="text-sm text-base-content/70">Faça resenhas de mais jogos para desbloquear mais fundos.</p>
            </div>
            <form method="dialog">
                <button type="submit" class="btn btn-ghost btn-sm btn-square tooltip tooltip-left inline-flex!" data-tip="Fechar" aria-label="Fechar">
                    <?php require dirname(__DIR__) . '/icons/x.svg'; ?>
                </button>
            </form>
        </div>
        <div class="flex-1 min-h-0 flex max-sm:flex-col">
            <div class="flex flex-col min-h-0 shrink-0 bg-base-200 border-base-300 sm:w-60 sm:border-r max-sm:max-h-2/5 max-sm:border-b">
                <label class="flex items-center gap-2 h-10 px-3 m-3 shrink-0 rounded-field bg-base-100 border border-base-300 focus-within:border-[var(--color-accent)]">
                    <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
                    <input type="search" class="flex-1 min-w-0 bg-transparent border-0 outline-none" placeholder="Pesquisar jogos"
                           aria-label="Pesquisar nos jogos que avaliou" autocomplete="off" spellcheck="false" data-filter-list="background-games">
                </label>
                <ul id="background-games" class="overflow-y-auto px-2 pb-2">
                    <?php foreach ($reviewedGames as $game): ?>
                        <li data-filter-text="<?= htmlspecialchars(mb_strtolower($game['title'])) ?>">
                            <button type="button" class="flex items-center gap-3 w-full p-2 rounded-field text-left text-sm cursor-pointer hover:bg-[var(--color-base-300)] aria-pressed:bg-[var(--color-base-300)] aria-pressed:font-semibold"
                                    data-background-game="<?= (int) $game['igdb_id'] ?>" aria-pressed="false">
                                <img src="<?= htmlspecialchars(\App\Models\Game::coverUrl($game['cover_image_id'], 't_cover_small')) ?>" alt="" class="w-8 aspect-[3/4] object-cover rounded-selector shrink-0">
                                <span class="line-clamp-2"><?= htmlspecialchars($game['title']) ?></span>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p id="background-games-empty" class="px-4 pb-4 text-sm text-base-content/70" hidden>Nenhum jogo com esse nome.</p>
            </div>
            <div class="flex-1 min-w-0 min-h-0 flex flex-col">
                <div class="flex-1 min-h-0 overflow-y-auto p-4">
                    <p id="background-status" class="text-base-content/70" role="status"></p>
                    <div id="background-options" class="grid grid-cols-2 gap-3" data-current="<?= htmlspecialchars($user['background_image_id'] ?? '') ?>"></div>
                </div>
                <div class="flex flex-wrap justify-end gap-2 px-4 py-3 border-t border-base-300">
                    <?php if ($user['background_image_id'] !== null): ?>
                        <form action="/background/delete" method="post">
                            <?= \App\Core\Csrf::field() ?>
                            <button type="submit" class="btn btn-ghost text-error">Remover fundo</button>
                        </form>
                    <?php endif; ?>
                    <form id="background-form" action="/background" method="post">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="game">
                        <input type="hidden" name="image">
                        <button type="submit" class="btn btn-accent" disabled>Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button type="submit" tabindex="-1" aria-label="Fechar"></button>
    </form>
</dialog>
<script src="/js/filter-list.js"></script>
<script src="/js/background-editor.js"></script>
