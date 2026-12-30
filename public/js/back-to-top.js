const backToTop = document.querySelector('[data-back-to-top]');

function updateBackToTop() {
    backToTop.hidden = window.scrollY < 600;
}

backToTop.addEventListener('click', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
});

window.addEventListener('scroll', updateBackToTop, { passive: true });
updateBackToTop();
