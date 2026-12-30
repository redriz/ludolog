const avatarModal = document.getElementById('avatar-modal');
const avatarForm = document.getElementById('avatar-form');
const avatarFile = document.getElementById('avatar-file');
const avatarError = document.getElementById('avatar-error');
const avatarCrop = document.getElementById('avatar-crop');
const avatarImage = document.getElementById('avatar-image');
const avatarZoom = document.getElementById('avatar-zoom');
const avatarExtensions = ['jpg', 'jpeg', 'png', 'webp'];
const avatarMaxBytes = 8 * 1024 * 1024;

const cropState = { x: 0, y: 0, scale: 1, pointerX: 0, pointerY: 0 };

function showAvatarError(message) {
    avatarError.textContent = message;
    avatarError.hidden = message === '';
}

function goToAvatarStep(step) {
    document.querySelectorAll('[data-avatar-step]').forEach(element => {
        element.hidden = element.dataset.avatarStep !== step;
        element.classList.toggle('hidden', element.hidden);
    });
}

function getCropSide() {
    return avatarCrop.clientWidth;
}

function placeImage() {
    const side = getCropSide();
    const width = avatarImage.naturalWidth * cropState.scale;
    const height = avatarImage.naturalHeight * cropState.scale;

    cropState.x = Math.min(0, Math.max(side - width, cropState.x));
    cropState.y = Math.min(0, Math.max(side - height, cropState.y));
    avatarImage.style.width = `${width}px`;
    avatarImage.style.height = `${height}px`;
    avatarImage.style.transform = `translate(${cropState.x}px, ${cropState.y}px)`;
}

function applyZoom() {
    const side = getCropSide();
    const center = side / 2;
    const imageX = (center - cropState.x) / cropState.scale;
    const imageY = (center - cropState.y) / cropState.scale;

    cropState.scale = side / Math.min(avatarImage.naturalWidth, avatarImage.naturalHeight) * Number(avatarZoom.value);
    cropState.x = center - imageX * cropState.scale;
    cropState.y = center - imageY * cropState.scale;
    placeImage();
}

function startCrop() {
    const side = getCropSide();

    avatarZoom.value = '1';
    cropState.scale = side / Math.min(avatarImage.naturalWidth, avatarImage.naturalHeight);
    cropState.x = (side - avatarImage.naturalWidth * cropState.scale) / 2;
    cropState.y = (side - avatarImage.naturalHeight * cropState.scale) / 2;
    placeImage();
}

async function sendAvatar(url, data) {
    const buttons = avatarModal.querySelectorAll('button');
    buttons.forEach(button => { button.disabled = true; });
    showAvatarError('');

    try {
        const response = await fetch(url, { method: 'POST', body: data });
        const isJson = response.headers.get('Content-Type')?.includes('application/json');
        const result = isJson ? await response.json() : {};

        if (response.ok && result.ok) {
            window.location.reload();
            return;
        }

        showAvatarError(result.error ?? 'Não foi possível concluir. Atualize a página e tente de novo.');
    } catch {
        showAvatarError('Não foi possível ligar ao site. Tente de novo.');
    }

    buttons.forEach(button => { button.disabled = false; });
}

document.querySelector('[data-open-avatar]').addEventListener('click', () => {
    showAvatarError('');
    goToAvatarStep('choose');
    avatarModal.showModal();
});

document.querySelector('[data-avatar-close]').addEventListener('click', () => avatarModal.close());
document.querySelector('[data-avatar-choose]').addEventListener('click', () => {
    avatarFile.value = '';
    avatarFile.click();
});

document.querySelectorAll('[data-avatar-go]').forEach(button => {
    button.addEventListener('click', () => {
        showAvatarError('');
        goToAvatarStep(button.dataset.avatarGo);
    });
});

avatarFile.addEventListener('change', () => {
    const file = avatarFile.files[0];

    if (!file) {
        return;
    }

    showAvatarError('');

    if (!avatarExtensions.includes(file.name.split('.').pop().toLowerCase())) {
        showAvatarError('Use uma foto em JPG, PNG ou WebP.');
        avatarFile.value = '';
        return;
    }

    if (file.size > avatarMaxBytes) {
        showAvatarError('A foto pode ter no máximo 8 MB.');
        avatarFile.value = '';
        return;
    }

    URL.revokeObjectURL(avatarImage.src);
    avatarImage.src = URL.createObjectURL(file);
});

avatarImage.addEventListener('load', () => {
    goToAvatarStep('crop');
    startCrop();
});

avatarImage.addEventListener('error', () => {
    showAvatarError('Este ficheiro não é uma foto válida.');
    avatarFile.value = '';
});

avatarZoom.addEventListener('input', applyZoom);

avatarCrop.addEventListener('wheel', event => {
    event.preventDefault();
    avatarZoom.value = String(Number(avatarZoom.value) - Math.sign(event.deltaY) * 0.1);
    applyZoom();
}, { passive: false });

avatarCrop.addEventListener('pointerdown', event => {
    avatarCrop.setPointerCapture(event.pointerId);
    cropState.pointerX = event.clientX;
    cropState.pointerY = event.clientY;
    avatarCrop.classList.replace('cursor-grab', 'cursor-grabbing');
});

avatarCrop.addEventListener('pointermove', event => {
    if (avatarCrop.hasPointerCapture(event.pointerId)) {
        cropState.x += event.clientX - cropState.pointerX;
        cropState.y += event.clientY - cropState.pointerY;
        cropState.pointerX = event.clientX;
        cropState.pointerY = event.clientY;
        placeImage();
    }
});

avatarCrop.addEventListener('lostpointercapture', () => {
    avatarCrop.classList.replace('cursor-grabbing', 'cursor-grab');
});

avatarCrop.addEventListener('keydown', event => {
    const moves = { ArrowLeft: [10, 0], ArrowRight: [-10, 0], ArrowUp: [0, 10], ArrowDown: [0, -10] };

    if (moves[event.key]) {
        event.preventDefault();
        cropState.x += moves[event.key][0];
        cropState.y += moves[event.key][1];
        placeImage();
    }
});

document.querySelector('[data-avatar-save]').addEventListener('click', () => {
    const data = new FormData(avatarForm);
    data.append('x', String(-cropState.x / cropState.scale));
    data.append('y', String(-cropState.y / cropState.scale));
    data.append('size', String(getCropSide() / cropState.scale));
    sendAvatar('/avatar', data);
});

document.querySelector('[data-avatar-remove]')?.addEventListener('click', () => {
    const data = new FormData(avatarForm);
    data.delete('photo');
    sendAvatar('/avatar/delete', data);
});
