const termsModal = document.getElementById('terms-modal');

document.querySelector('[data-open-terms]').addEventListener('click', event => {
    event.preventDefault();
    termsModal.showModal();
});

document.querySelector('[data-accept-terms]').addEventListener('click', () => {
    document.getElementById('accept_terms').checked = true;
    termsModal.close();
});
