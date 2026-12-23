import './before-after';

document.addEventListener('click', (event) => {
    const menu = event.target.closest('[data-menu]');

    if (menu && event.target.closest('a')) {
        menu.open = false;
    }
});
