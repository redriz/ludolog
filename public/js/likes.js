const likesModal = document.getElementById('likes-modal');
const likesSearch = document.getElementById('likes-search');
const likesList = document.getElementById('likes-list');
const likesStatus = document.getElementById('likes-status');

let likesRequest = null;

function createLikeItem(user) {
    const item = document.createElement('li');
    item.dataset.name = user.username.toLowerCase();

    const row = document.createElement(user.url ? 'a' : 'span');
    row.className = 'flex items-center gap-3 p-2 rounded-field';

    if (user.url) {
        row.href = user.url;
        row.classList.add('hover:bg-[var(--color-base-300)]');
    }

    const picture = document.createElement('span');
    picture.className = 'avatar-letter size-8 shrink-0 rounded-full bg-base-200 border border-base-300 grid place-items-center text-sm';
    picture.textContent = user.url ? user.username.charAt(0).toUpperCase() : '?';

    const name = document.createElement('span');
    name.className = 'font-semibold truncate';
    name.textContent = user.username;

    row.append(picture, name);
    item.append(row);

    return item;
}

function filterLikes() {
    const term = likesSearch.value.trim().toLowerCase();
    let visible = 0;

    [...likesList.children].forEach(item => {
        const matches = item.dataset.name.includes(term);
        item.classList.toggle('hidden', !matches);
        visible += matches ? 1 : 0;
    });

    likesStatus.textContent = visible ? '' : 'Ninguém com esse nome.';
    likesStatus.hidden = visible > 0;
}

async function showLikes(url) {
    likesRequest?.abort();
    likesRequest = new AbortController();
    const { signal } = likesRequest;

    likesSearch.value = '';
    likesList.replaceChildren();
    likesStatus.textContent = 'A carregar…';
    likesStatus.hidden = false;
    likesModal.showModal();

    try {
        const response = await fetch(url, { signal });

        if (!response.ok) {
            throw new Error(`Erro ${response.status}`);
        }

        likesList.replaceChildren(...(await response.json()).map(createLikeItem));
        filterLikes();
    } catch {
        if (!signal.aborted) {
            likesStatus.textContent = 'Não foi possível carregar a lista. Tente de novo.';
        }
    }
}

document.querySelectorAll('[data-show-likes]').forEach(button => {
    button.addEventListener('click', () => showLikes(button.dataset.showLikes));
});

likesSearch.addEventListener('input', filterLikes);
