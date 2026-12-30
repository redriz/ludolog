<dialog id="terms-modal" class="modal bg-black/70" aria-labelledby="terms-modal-title">
    <div class="modal-box border border-base-300 p-0 w-11/12 max-w-4xl max-h-[90vh] flex flex-col overflow-hidden max-sm:w-full max-sm:max-w-none max-sm:h-dvh max-sm:max-h-none max-sm:rounded-none max-sm:border-0">
        <div class="flex items-center justify-between gap-4 px-6 py-4 border-b border-base-300">
            <h2 id="terms-modal-title" class="text-xl font-bold">Termos e privacidade</h2>
            <button type="button" class="btn btn-ghost btn-sm btn-square tooltip tooltip-left inline-flex!" data-tip="Fechar"
                    aria-label="Fechar" onclick="this.closest('dialog').close()">
                <?php require dirname(__DIR__) . '/icons/x.svg'; ?>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-6 py-4" tabindex="0">
            <?php require __DIR__ . '/terms-content.php'; ?>
        </div>
        <div class="flex justify-end gap-2 px-6 py-4 border-t border-base-300">
            <button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Fechar</button>
            <button type="button" class="btn btn-accent" data-accept-terms>Li e aceito</button>
        </div>
    </div>
</dialog>
<script src="/js/terms.js"></script>
