const backgroundModal = document.getElementById('background-modal');
const backgroundForm = document.getElementById('background-form');
const backgroundOptions = document.getElementById('background-options');
const backgroundStatus = document.getElementById('background-status');
const backgroundGames = document.querySelectorAll('[data-background-game]');
const backgroundSave = backgroundForm.querySelector('button');

let backgroundRequest = null;

function showBackgroundStatus(message) {
    backgroundStatus.textContent = message;
    backgroundStatus.hidden = message === '';
}

function pressOnly(buttons, selected) {
    buttons.forEach(button => button.setAttribute('aria-pressed', String(button === selected)));
}

function createBackgroundOption(background, index, gameId) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'aspect-video overflow-hidden rounded-field bg-base-300 cursor-pointer outline-offset-2 outline-[var(--color-accent)] hover:brightness-125 focus-visible:outline-2 aria-pressed:outline-2';
    button.setAttribute('aria-label', `Fundo ${index + 1}`);
    button.setAttribute('aria-pressed', String(background.id === backgroundOptions.dataset.current));

    const image = document.createElement('img');
    image.src = background.url;
    image.alt = '';
    image.loading = 'lazy';
    image.className = 'w-full h-full object-cover';
    button.append(image);

    button.addEventListener('click', () => {
        pressOnly([...backgroundOptions.children], button);
        backgroundForm.elements.game.value = gameId;
        backgroundForm.elements.image.value = background.id;
        backgroundSave.disabled = background.id === backgroundOptions.dataset.current;
    });

    return button;
}

async function showGameBackgrounds(gameButton) {
    const gameId = gameButton.dataset.backgroundGame;

    backgroundRequest?.abort();
    backgroundRequest = new AbortController();
    const { signal } = backgroundRequest;

    pressOnly(backgroundGames, gameButton);
    backgroundOptions.replaceChildren();
    backgroundSave.disabled = true;
    showBackgroundStatus('A carregar…');

    try {
        const response = await fetch(`/games/${gameId}/backgrounds`, { signal });
        const result = await response.json();

        if (!response.ok) {
            showBackgroundStatus(result.error);
            return;
        }

        backgroundOptions.replaceChildren(...result.map((background, index) => createBackgroundOption(background, index, gameId)));
        showBackgroundStatus(result.length ? '' : 'Este jogo não possui fundos disponíveis.');
    } catch {
        if (!signal.aborted) {
            showBackgroundStatus('Não foi possível carregar os fundos. Tente de novo.');
        }
    }
}

backgroundGames.forEach(button => {
    button.addEventListener('click', () => showGameBackgrounds(button));
});

document.querySelector('[data-open-background]').addEventListener('click', event => {
    const currentGame = event.currentTarget.dataset.openBackground;
    const selected = [...backgroundGames].find(button => button.dataset.backgroundGame === currentGame) ?? backgroundGames[0];

    backgroundModal.showModal();
    showGameBackgrounds(selected);
    selected.scrollIntoView({ block: 'nearest' });
});
