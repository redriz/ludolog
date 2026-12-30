<dialog id="search-modal" class="modal bg-black/70" aria-label="Pesquisar jogos e utilizadores">
    <div class="modal-box border border-base-300 p-0 w-11/12 max-w-xl self-start mt-20 flex flex-col max-h-[80vh] overflow-hidden max-sm:w-full max-sm:max-w-none max-sm:h-dvh max-sm:max-h-none max-sm:mt-0 max-sm:rounded-none max-sm:border-0">
        <div class="flex items-center gap-3 px-4 border-b border-base-300">
            <?php require dirname(__DIR__) . '/icons/search.svg'; ?>
            <input id="search-input" type="text" maxlength="100" autocomplete="off" spellcheck="false"
                   class="flex-1 min-w-0 h-14 bg-transparent border-0 outline-none" placeholder="Jogo ou utilizador"
                   role="combobox" aria-label="Jogo ou utilizador" aria-expanded="false" aria-controls="search-results" aria-autocomplete="list">
            <form method="dialog">
                <button type="submit" class="btn btn-ghost btn-sm btn-square tooltip tooltip-left inline-flex!" data-tip="Fechar pesquisa" aria-label="Fechar pesquisa">
                    <?php require dirname(__DIR__) . '/icons/x.svg'; ?>
                </button>
            </form>
        </div>
        <p id="search-status" class="px-4 py-4 text-base-content/70" role="status">Escreva pelo menos 2 letras.</p>
        <div id="search-results" class="overflow-y-auto p-2 hidden" role="listbox" aria-label="Resultados"></div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button type="submit" tabindex="-1" aria-label="Fechar pesquisa"></button>
    </form>
</dialog>
<script src="/js/search.js"></script>
