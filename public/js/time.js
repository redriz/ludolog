document.querySelectorAll('[data-other-time]').forEach(button => {
    button.addEventListener('click', () => {
        const time = button.querySelector('time');
        const current = time.textContent;

        time.textContent = button.dataset.otherTime;
        button.dataset.otherTime = current;
    });
});
