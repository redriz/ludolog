const searchModal = document.getElementById('search-modal');
const searchInput = document.getElementById('search-input');
const searchStatus = document.getElementById('search-status');
const searchResults = document.getElementById('search-results');

let searchTimer = null;
let searchRequest = null;
let activeIndex = -1;

function openSearch() {
    if (!searchModal.open) {
        searchModal.showModal();
    }

    searchInput.focus();
    searchInput.select();
}

function showStatus(message) {
    searchResults.replaceChildren();
    searchResults.classList.add('hidden');
    searchStatus.textContent = message;
    searchStatus.classList.remove('hidden');
    searchInput.setAttribute('aria-expanded', 'false');
    searchInput.removeAttribute('aria-activedescendant');
    activeIndex = -1;
}

function setActive(index) {
    const items = [...searchResults.children];

    if (!items.length) {
        return;
    }

    activeIndex = (index + items.length) % items.length;
    items.forEach((item, i) => {
        item.setAttribute('aria-selected', String(i === activeIndex));
        item.firstElementChild.classList.toggle('bg-base-300', i === activeIndex);
    });
    items[activeIndex].scrollIntoView({ block: 'nearest' });
    searchInput.setAttribute('aria-activedescendant', items[activeIndex].id);
}

function createResult(game, index) {
    const item = document.createElement('li');
    item.id = `search-result-${index}`;
    item.setAttribute('role', 'option');

    const link = document.createElement('a');
    link.href = `/games/${game.id}`;
    link.tabIndex = -1;
    link.className = 'flex items-center gap-3 p-2 rounded-field';

    const cover = document.createElement('img');
    cover.src = game.cover;
    cover.alt = '';
    cover.className = 'w-10 aspect-[3/4] object-cover rounded-selector shrink-0';

    const text = document.createElement('span');
    text.className = 'min-w-0';

    const name = document.createElement('span');
    name.className = 'block font-semibold';
    name.textContent = game.name;

    const year = document.createElement('span');
    year.className = 'block text-sm text-base-content/70';
    year.textContent = game.year ?? 'Sem data';

    text.append(name, year);
    link.append(cover, text);
    item.append(link);
    item.addEventListener('mousemove', () => {
        if (activeIndex !== index) {
            setActive(index);
        }
    });

    return item;
}

async function search(term) {
    searchRequest = new AbortController();
    const { signal } = searchRequest;

    try {
        const response = await fetch(`/games/suggestions?q=${encodeURIComponent(term)}`, { signal });

        if (!response.ok) {
            throw new Error(`Erro ${response.status}`);
        }

        const games = await response.json();

        if (signal.aborted) {
            return;
        }

        if (!games.length) {
            showStatus(`Nenhum jogo encontrado para “${term}”.`);
            return;
        }

        searchResults.replaceChildren(...games.map(createResult));
        searchResults.classList.remove('hidden');
        searchStatus.classList.add('hidden');
        searchInput.setAttribute('aria-expanded', 'true');
        setActive(0);
    } catch (error) {
        if (!signal.aborted) {
            showStatus('A pesquisa não está disponível neste momento. Tente de novo daqui a pouco.');
        }
    }
}

searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchRequest?.abort();

    const term = searchInput.value.trim();

    if (term.length < 2) {
        showStatus('Escreva pelo menos 2 letras.');
        return;
    }

    showStatus('A pesquisar…');
    searchTimer = setTimeout(() => search(term), 300);
});

searchInput.addEventListener('keydown', event => {
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        setActive(activeIndex + (event.key === 'ArrowDown' ? 1 : -1));
    }

    if (event.key === 'Enter' && !event.isComposing) {
        event.preventDefault();
        searchResults.children[activeIndex]?.firstElementChild.click();
    }
});

document.addEventListener('keydown', event => {
    if ((event.ctrlKey || event.metaKey) && !event.shiftKey && !event.altKey && event.key.toLowerCase() === 'k') {
        event.preventDefault();

        if (searchModal.open || !document.querySelector('dialog[open]')) {
            openSearch();
        }
    }
});

document.querySelectorAll('[data-open-search]').forEach(link => {
    link.addEventListener('click', event => {
        event.preventDefault();
        openSearch();
    });
});
