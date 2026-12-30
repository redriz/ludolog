const dropdowns = document.querySelectorAll('details.dropdown');

document.addEventListener('click', event => {
    dropdowns.forEach(dropdown => {
        const clickedItem = event.target.closest('.dropdown-content a, .dropdown-content button');

        if (!dropdown.contains(event.target) || clickedItem) {
            dropdown.open = false;
        }
    });
});

dropdowns.forEach(dropdown => {
    dropdown.addEventListener('keydown', event => {
        if (event.key === 'Escape' && dropdown.open) {
            dropdown.open = false;
            dropdown.querySelector('summary').focus();
        }
    });
});
