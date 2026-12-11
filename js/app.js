document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');

    if (!toggle || !nav) return;

    toggle.setAttribute('aria-expanded', 'false');

    toggle.addEventListener('click', () => {
        const abierto = nav.classList.toggle('show');
        toggle.setAttribute('aria-expanded', String(abierto));
    });

    nav.querySelectorAll('a').forEach((enlace) => {
        enlace.addEventListener('click', () => {
            nav.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
});