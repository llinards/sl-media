/*
 * Listens on the document, so sliders also work on pages that Livewire swaps in without a full page load.
 */
const stopIntro = (event) => event.target.closest?.('[data-before-after]')?.removeAttribute('data-intro');

document.addEventListener('pointerdown', stopIntro);
document.addEventListener('animationend', stopIntro);
document.addEventListener('input', (event) => {
    const slider = event.target.closest('[data-before-after]');

    if (slider) {
        stopIntro(event);
        slider.style.setProperty('--split', `${event.target.value}%`);
    }
});
