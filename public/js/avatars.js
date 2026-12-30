function createAvatar(name, url, size) {
    const picture = document.createElement(url ? 'img' : 'span');
    picture.className = `avatar-picture ${size} shrink-0 rounded-full bg-base-300`;

    if (url) {
        picture.src = url;
        picture.alt = '';
        picture.draggable = false;
        picture.classList.add('object-cover');
    } else {
        picture.textContent = name.charAt(0).toUpperCase();
        picture.classList.add('grid', 'place-items-center');
    }

    return picture;
}
