<?php
$form ??= $review ?? ['status' => '', 'rating' => 1, 'body' => ''];
$selectedRating = max(1, min(10, (int) $form['rating']));
?>
<dialog id="review-modal" class="modal" aria-labelledby="review-modal-title">
    <div class="modal-box border border-base-300">
        <h2 id="review-modal-title" class="text-xl font-bold mb-4"><?= $review ? 'Editar resenha' : 'Escrever resenha' ?></h2>

        <?php if (!empty($errors)): ?>
            <div role="alert" class="alert alert-error alert-soft mb-4">
                <ul class="flex flex-col gap-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/games/<?= (int) $game['igdb_id'] ?>/review" method="post" class="flex flex-col gap-4">
            <?= \App\Core\Csrf::field() ?>
            <div>
                <label for="status" class="block mb-1">Estado</label>
                <select id="status" name="status" class="select w-full" required>
                    <option value="">Escolha o estado</option>
                    <?php foreach (\App\Models\Review::STATUSES as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $form['status'] === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <fieldset>
                <legend class="mb-1">Nota</legend>
                <div class="rating rating-half">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <input type="radio" name="rating" value="<?= $i ?>"
                               class="mask mask-pixel-star w-4.5! h-9! <?= $i % 2 ? 'mask-half-1' : 'mask-half-2 not-last:mr-1.5' ?> bg-warning border-0"
                               aria-label="<?= str_replace('.', ',', (string) ($i / 2)) ?> estrelas"
                               <?= $selectedRating === $i ? 'checked' : '' ?>>
                    <?php endfor; ?>
                </div>
            </fieldset>

            <div>
                <label for="body" class="block mb-1">Resenha (opcional)</label>
                <textarea id="body" name="body" rows="6" maxlength="5000" class="textarea w-full"
                          placeholder="O que achou do jogo?"><?= htmlspecialchars($form['body'] ?? '') ?></textarea>
            </div>

            <div class="modal-action mt-0">
                <button type="button" class="btn btn-ghost" data-close-review>Cancelar</button>
                <button type="submit" class="btn btn-accent">Guardar</button>
            </div>
        </form>
    </div>
</dialog>

<script>
    const reviewModal = document.getElementById('review-modal');

    document.querySelectorAll('[data-open-review]').forEach(button => {
        button.addEventListener('click', () => reviewModal.showModal());
    });
    document.querySelector('[data-close-review]').addEventListener('click', () => reviewModal.close());

    <?php if (!empty($errors)): ?>
        reviewModal.showModal();
    <?php endif; ?>
</script>
