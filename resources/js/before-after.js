document.querySelectorAll('[data-before-after]').forEach((slider) => {
    const input = slider.querySelector('input');
    const stopIntro = () => slider.removeAttribute('data-intro');

    input.addEventListener('pointerdown', stopIntro);
    input.addEventListener('input', () => {
        stopIntro();
        slider.style.setProperty('--split', `${input.value}%`);
    });
    slider.addEventListener('animationend', stopIntro);
});
