const searchModal = document.getElementById('search-modal');
const searchInput = document.getElementById('search-input');
const searchStatus = document.getElementById('search-status');
const searchResults = document.getElementById('search-results');
const pageSearch = document.querySelector('[data-page-search]');

const groups = {
    games: { title: 'Jogos', button: 'Exibir apenas jogos' },
    users: { title: 'Utilizadores', button: 'Exibir apenas utilizadores' },
};
const groupLimit = 4;

let searchTimer = null;
let searchRequest = null;
let searchData = null;
let activeIndex = -1;

function openSearch() {
    if (pageSearch) {
        pageSearch.focus();
        pageSearch.select();
        return;
    }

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

function getOptions() {
    return [...searchResults.querySelectorAll('[role="option"]')];
}

function setActive(index) {
    const options = getOptions();

    if (!options.length) {
        return;
    }

    activeIndex = (index + options.length) % options.length;
    options.forEach((option, i) => {
        option.setAttribute('aria-selected', String(i === activeIndex));
        option.classList.toggle('bg-base-300', i === activeIndex);
    });
    options[activeIndex].scrollIntoView({ block: 'nearest' });
    searchInput.setAttribute('aria-activedescendant', options[activeIndex].id);
}

function createElement(tag, className, text = '') {
    const element = document.createElement(tag);
    element.className = className;
    element.textContent = text;

    return element;
}

function createImage(item) {
    if (!item.image) {
        return createAvatar(item.name, item.avatar, 'size-10');
    }

    const image = createElement('img', 'w-10 aspect-[3/4] object-cover rounded-selector shrink-0');
    image.src = item.image;
    image.alt = '';

    return image;
}

function createOption(item) {
    const link = createElement('a', 'flex items-center gap-3 p-2 rounded-field');
    link.href = item.url;
    link.tabIndex = -1;
    link.setAttribute('role', 'option');

    const text = createElement('span', 'min-w-0');
    text.append(
        createElement('span', 'block font-semibold break-words', item.name),
        createElement('span', 'block text-sm text-base-content/70', item.detail),
    );

    link.append(createImage(item), text);
    link.addEventListener('mousemove', () => {
        const index = getOptions().indexOf(link);

        if (activeIndex !== index) {
            setActive(index);
        }
    });

    return link;
}

function createFilterButton(text, filter) {
    const button = createElement('button', 'btn btn-ghost btn-xs', text);
    button.type = 'button';
    button.addEventListener('click', () => {
        renderResults(filter);
        searchResults.scrollTop = 0;
        searchInput.focus();
    });

    return button;
}

function createGroup(type, items, button) {
    const group = createElement('div', 'mb-2');
    group.setAttribute('role', 'group');
    group.setAttribute('aria-label', groups[type].title);

    const header = createElement('div', 'flex items-center justify-between gap-2 px-2 py-1');
    header.append(createElement('span', 'text-sm text-base-content/70', groups[type].title));

    if (button) {
        header.append(button);
    }

    group.append(header, ...items.map(createOption));

    return group;
}

function renderResults(filter = null) {
    const found = Object.keys(groups).filter(type => searchData[type].length);
    const visible = filter ? [filter] : found;

    searchResults.replaceChildren(...visible.map(type => {
        if (filter) {
            return createGroup(type, searchData[type], createFilterButton('Exibir tudo', null));
        }

        if (found.length === 1) {
            return createGroup(type, searchData[type], null);
        }

        return createGroup(type, searchData[type].slice(0, groupLimit), createFilterButton(groups[type].button, type));
    }));

    if (searchData.gamesError) {
        searchResults.append(createElement('p', 'px-2 py-2 text-sm text-error', 'Os jogos não estão disponíveis neste momento.'));
    }

    getOptions().forEach((option, i) => {
        option.id = `search-result-${i}`;
    });
    searchResults.classList.remove('hidden');
    searchStatus.classList.add('hidden');
    searchInput.setAttribute('aria-expanded', 'true');
    setActive(0);
}

async function search(term) {
    searchRequest = new AbortController();
    const { signal } = searchRequest;
    const errorMessage = 'A pesquisa não está disponível neste momento. Tente de novo daqui a pouco.';

    try {
        const response = await fetch(`/search/suggestions?q=${encodeURIComponent(term)}`, { signal });

        if (!response.ok) {
            throw new Error(`Erro ${response.status}`);
        }

        const data = await response.json();

        if (signal.aborted) {
            return;
        }

        searchData = data;

        if (data.games.length || data.users.length) {
            renderResults();
        } else {
            showStatus(data.gamesError ? errorMessage : `Nada encontrado para “${term}”.`);
        }
    } catch (error) {
        if (!signal.aborted) {
            showStatus(errorMessage);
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
        getOptions()[activeIndex]?.click();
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
