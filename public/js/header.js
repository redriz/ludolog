const siteHeader = document.getElementById('site-header');
const hideDelay = 300;
const minimumMove = 5;

let lastScroll = window.scrollY;
let hideTimer = null;

function showHeader() {
    clearTimeout(hideTimer);
    hideTimer = null;
    siteHeader.removeAttribute('data-hidden');
}

function hideHeader() {
    hideTimer = null;

    const isInUse = siteHeader.querySelector('details[open], :focus-visible');

    if (!isInUse && window.scrollY > siteHeader.offsetHeight) {
        siteHeader.setAttribute('data-hidden', '');
    }
}

window.addEventListener('scroll', () => {
    const currentScroll = window.scrollY;

    if (currentScroll <= siteHeader.offsetHeight) {
        showHeader();
        lastScroll = currentScroll;
        return;
    }

    if (Math.abs(currentScroll - lastScroll) < minimumMove) {
        return;
    }

    if (currentScroll < lastScroll) {
        showHeader();
    } else if (!hideTimer) {
        hideTimer = setTimeout(hideHeader, hideDelay);
    }

    lastScroll = currentScroll;
}, { passive: true });

siteHeader.addEventListener('focusin', showHeader);
