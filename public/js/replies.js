const replyButtons = [...document.querySelectorAll('[data-reply]')];
const discardModal = document.getElementById('discard-reply');

let openButton = null;
let nextButton = null;

function getReplyForm(button) {
    return document.getElementById(button.dataset.reply);
}

function hasReplyText(button) {
    const form = getReplyForm(button);
    const text = form.querySelector('textarea').value.trim();

    return text !== '' && text !== form.dataset.prefix;
}

function closeReply() {
    const form = getReplyForm(openButton);
    const { prefix } = form.dataset;

    form.querySelector('textarea').value = prefix ? `${prefix} ` : '';
    form.hidden = true;
    openButton.setAttribute('aria-expanded', 'false');
    openButton = null;
}

function openReply(button) {
    const form = getReplyForm(button);
    const textarea = form.querySelector('textarea');

    form.hidden = false;
    button.setAttribute('aria-expanded', 'true');
    openButton = button;
    textarea.focus();
    textarea.setSelectionRange(textarea.value.length, textarea.value.length);
}

function switchReply() {
    closeReply();

    if (nextButton) {
        openReply(nextButton);
        nextButton = null;
    }
}

replyButtons.forEach(button => {
    const isOpen = !getReplyForm(button).hidden;
    button.setAttribute('aria-expanded', String(isOpen));

    if (isOpen) {
        openButton = button;
    }

    button.addEventListener('click', () => {
        if (!openButton) {
            openReply(button);
            return;
        }

        nextButton = button === openButton ? null : button;

        if (hasReplyText(openButton)) {
            discardModal.showModal();
        } else {
            switchReply();
        }
    });
});

document.addEventListener('click', event => {
    if (!openButton || event.target.closest('[data-reply], dialog') || hasReplyText(openButton)) {
        return;
    }

    if (!getReplyForm(openButton).contains(event.target)) {
        closeReply();
    }
});

document.querySelector('[data-discard-reply]').addEventListener('click', () => {
    const next = nextButton;

    discardModal.close();
    nextButton = next;
    switchReply();
});

discardModal.addEventListener('close', () => {
    nextButton = null;
    openButton && getReplyForm(openButton).querySelector('textarea').focus();
});
