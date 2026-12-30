function setupMentions(textarea) {
    const wrapper = document.createElement('div');
    wrapper.className = 'relative';
    textarea.before(wrapper);
    wrapper.append(textarea);

    const list = document.createElement('div');
    list.id = `mentions-${Math.random().toString(36).slice(2)}`;
    list.className = 'absolute left-0 top-full z-20 mt-1 w-64 max-w-full max-h-64 overflow-y-auto p-1 rounded-box bg-base-100 border border-base-300 hidden';
    list.setAttribute('role', 'listbox');
    list.setAttribute('aria-label', 'Utilizadores');
    wrapper.append(list);

    textarea.setAttribute('aria-autocomplete', 'list');
    textarea.setAttribute('aria-controls', list.id);

    let timer = null;
    let request = null;
    let activeIndex = -1;

    function findTerm() {
        if (textarea.selectionStart !== textarea.selectionEnd) {
            return null;
        }

        const text = textarea.value.slice(0, textarea.selectionStart);
        const match = text.match(/(?:^|[^\w@])@(\w{0,30})$/);

        return match ? match[1] : null;
    }

    function close() {
        clearTimeout(timer);
        request?.abort();
        list.classList.add('hidden');
        list.replaceChildren();
        textarea.removeAttribute('aria-activedescendant');
        activeIndex = -1;
    }

    function setActive(index) {
        const options = [...list.children];
        activeIndex = (index + options.length) % options.length;
        options.forEach((option, i) => {
            option.setAttribute('aria-selected', String(i === activeIndex));
            option.classList.toggle('bg-base-300', i === activeIndex);
        });
        options[activeIndex].scrollIntoView({ block: 'nearest' });
        textarea.setAttribute('aria-activedescendant', options[activeIndex].id);
    }

    function choose(username) {
        const term = findTerm();

        if (term !== null) {
            const end = textarea.selectionStart;
            const hasSpace = textarea.value[end] === ' ';
            textarea.setRangeText(`@${username} `, end - term.length - 1, hasSpace ? end + 1 : end, 'end');
        }

        close();
        textarea.focus();
    }

    function createOption(user, index) {
        const option = document.createElement('div');
        option.id = `${list.id}-${index}`;
        option.className = 'flex items-center gap-2 p-2 rounded-field cursor-pointer';
        option.setAttribute('role', 'option');

        const picture = document.createElement('span');
        picture.className = 'avatar-letter size-8 shrink-0 rounded-full bg-base-200 border border-base-300 grid place-items-center text-sm';
        picture.textContent = user.username.charAt(0).toUpperCase();

        const text = document.createElement('span');
        text.className = 'min-w-0';

        const name = document.createElement('span');
        name.className = 'block text-sm font-semibold truncate';
        name.textContent = user.username;

        const detail = document.createElement('span');
        detail.className = 'block text-xs text-base-content/70';
        detail.textContent = user.detail;

        text.append(name, detail);
        option.append(picture, text);
        option.addEventListener('mousedown', event => event.preventDefault());
        option.addEventListener('mousemove', () => {
            if (activeIndex !== index) {
                setActive(index);
            }
        });
        option.addEventListener('click', () => choose(user.username));

        return option;
    }

    async function load(term) {
        request = new AbortController();
        const { signal } = request;

        try {
            const query = new URLSearchParams({ review: textarea.dataset.mentions, q: term });
            const response = await fetch(`/mentions?${query}`, { signal });
            const users = response.ok ? await response.json() : [];

            if (signal.aborted) {
                return;
            }

            if (!users.length) {
                close();
                return;
            }

            list.replaceChildren(...users.map(createOption));
            list.classList.remove('hidden');
            setActive(0);
        } catch {
            if (!signal.aborted) {
                close();
            }
        }
    }

    function update() {
        clearTimeout(timer);
        request?.abort();

        const term = findTerm();

        if (term === null) {
            close();
            return;
        }

        timer = setTimeout(() => load(term), 150);
    }

    textarea.addEventListener('input', update);
    textarea.addEventListener('click', update);
    textarea.addEventListener('blur', close);
    textarea.addEventListener('keydown', event => {
        if (list.classList.contains('hidden') || event.isComposing) {
            return;
        }

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            setActive(activeIndex + (event.key === 'ArrowDown' ? 1 : -1));
        } else if (event.key === 'Enter' || event.key === 'Tab') {
            event.preventDefault();
            list.children[activeIndex].click();
        } else if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            close();
        } else if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            close();
        }
    });
}

document.querySelectorAll('textarea[data-mentions]').forEach(setupMentions);

document.querySelectorAll('[data-reply]').forEach(button => {
    const form = document.getElementById(button.dataset.reply);
    button.setAttribute('aria-expanded', String(!form.hidden));

    button.addEventListener('click', () => {
        form.hidden = !form.hidden;
        button.setAttribute('aria-expanded', String(!form.hidden));

        if (!form.hidden) {
            const textarea = form.querySelector('textarea');
            textarea.focus();
            textarea.setSelectionRange(textarea.value.length, textarea.value.length);
        }
    });
});
