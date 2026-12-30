document.querySelectorAll('[data-filter-list]').forEach(input => {
    const list = document.getElementById(input.dataset.filterList);
    const emptyMessage = document.getElementById(`${input.dataset.filterList}-empty`);

    function filter() {
        const term = input.value.trim().toLowerCase();
        let visible = 0;

        [...list.children].forEach(item => {
            const matches = item.dataset.filterText.includes(term);
            item.classList.toggle('hidden', !matches);
            visible += matches ? 1 : 0;
        });

        list.classList.toggle('hidden', visible === 0);
        emptyMessage.hidden = visible > 0;
    }

    input.addEventListener('input', filter);
    filter();
});
