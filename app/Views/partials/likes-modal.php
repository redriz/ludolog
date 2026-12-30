<dialog id="likes-modal" class="modal" aria-labelledby="likes-modal-title">
    <div class="modal-box border border-base-300 p-0 w-11/12 max-w-sm max-h-[70vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between gap-4 px-4 py-3">
            <h2 id="likes-modal-title" class="text-lg font-bold">Quem gostou</h2>
            <form method="dialog">
                <button type="submit" class="btn btn-ghost btn-sm btn-square tooltip tooltip-left inline-flex!" data-tip="Fechar" aria-label="Fechar">
                    <?php require dirname(__DIR__) . '/icons/x.svg'; ?>
                </button>
            </form>
        </div>
        <label class="flex items-center gap-2 h-10 px-3 mx-4 mb-3 shrink-0 rounded-field bg-base-200 border border-base-300 focus-within:border-[var(--color-accent)]">
            <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
            <input id="likes-search" type="search" class="flex-1 min-w-0 bg-transparent border-0 outline-none" placeholder="Pesquisar"
                   aria-label="Pesquisar em quem gostou" autocomplete="off" spellcheck="false">
        </label>
        <ul id="likes-list" class="overflow-y-auto px-2 pb-2"></ul>
        <p id="likes-status" class="px-4 pb-4 text-base-content/70" role="status"></p>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button type="submit" tabindex="-1" aria-label="Fechar"></button>
    </form>
</dialog>
