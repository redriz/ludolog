const reviewModal = document.getElementById('review-modal');
const reviewForm = document.getElementById('review-form');

document.querySelectorAll('[data-open-review]').forEach(button => {
    button.addEventListener('click', () => {
        const { action, title, game, status, rating, body } = button.dataset;

        if (reviewForm.getAttribute('action') !== action) {
            reviewForm.setAttribute('action', action);
            reviewForm.elements.status.value = status;
            reviewForm.elements.rating.value = rating;
            reviewForm.elements.body.value = body;
            document.getElementById('review-errors')?.remove();
        }

        document.getElementById('review-modal-title').textContent = title;
        document.getElementById('review-modal-game').textContent = game;
        reviewModal.showModal();
    });
});

document.querySelector('[data-close-review]').addEventListener('click', () => reviewModal.close());

if (document.getElementById('review-errors')) {
    reviewModal.showModal();
}
