import 'animate.css';
import './before-after';

document.querySelectorAll('[data-menu]').forEach((menu) => {
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            menu.open = false;
        }
    });
});
