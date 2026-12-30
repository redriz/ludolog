<dialog id="avatar-modal" class="modal" aria-labelledby="avatar-modal-title">
    <div class="modal-box border border-base-300 max-w-sm">
        <h2 id="avatar-modal-title" class="text-xl font-bold mb-4">Foto de perfil</h2>
        <p id="avatar-error" role="alert" class="alert alert-error alert-soft mb-4" hidden></p>

        <div data-avatar-step="choose" class="flex flex-col items-center gap-4">
            <?= \App\Core\Avatar::html($user['username'], $user['avatar'], 'size-32 text-5xl outline-3! outline-offset-2!') ?>
            <p class="text-sm text-center text-base-content/70">JPG, PNG ou WebP, até 8 MB.</p>
            <div class="flex flex-col gap-2 w-full">
                <button type="button" class="btn btn-accent" data-avatar-choose><?= $user['avatar'] === null ? 'Escolher foto' : 'Escolher outra foto' ?></button>
                <?php if ($user['avatar'] !== null): ?>
                    <button type="button" class="btn btn-ghost text-error" data-avatar-go="remove">Remover foto</button>
                <?php endif; ?>
                <button type="button" class="btn btn-ghost" data-avatar-close>Cancelar</button>
            </div>
        </div>

        <div data-avatar-step="crop" class="flex flex-col items-center gap-4" hidden>
            <div id="avatar-crop" class="relative size-64 overflow-hidden rounded-box bg-base-200 cursor-grab touch-none select-none" tabindex="0"
                 role="group" aria-label="Área de recorte. Arraste a foto ou use as setas para a mover">
                <img id="avatar-image" alt="" draggable="false" class="absolute left-0 top-0 max-w-none origin-top-left">
                <div class="absolute inset-0 rounded-full border-2 border-white/80 shadow-[0_0_0_200px_rgba(0,0,0,0.6)] pointer-events-none"></div>
            </div>
            <label class="flex items-center gap-3 w-full">
                Zoom
                <input id="avatar-zoom" type="range" min="1" max="4" step="0.01" value="1" class="range range-accent range-sm flex-1">
            </label>
            <div class="flex justify-end gap-2 w-full">
                <button type="button" class="btn btn-ghost" data-avatar-go="choose">Voltar</button>
                <button type="button" class="btn btn-accent" data-avatar-save>Guardar foto</button>
            </div>
        </div>

        <div data-avatar-step="remove" hidden>
            <p class="mb-4">A foto será apagada do site e não é possível recuperá-la.</p>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-ghost" data-avatar-go="choose">Voltar</button>
                <button type="button" class="btn btn-error" data-avatar-remove>Remover foto</button>
            </div>
        </div>

        <form id="avatar-form" hidden>
            <?= \App\Core\Csrf::field() ?>
            <input id="avatar-file" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp">
        </form>
    </div>
</dialog>
<script src="/js/avatar-editor.js"></script>
