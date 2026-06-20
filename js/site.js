const navToggle = document.querySelector('[data-nav-toggle]');
const nav = document.querySelector('[data-nav]');
const serviceSelect = document.querySelector('[data-service-select]');

if (navToggle && nav) {
    navToggle.addEventListener('click', () => {
        const isOpen = nav.classList.toggle('is-open');
        navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    nav.addEventListener('click', (event) => {
        if (event.target instanceof HTMLAnchorElement) {
            nav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

document.querySelectorAll('[data-service]').forEach((link) => {
    link.addEventListener('click', () => {
        if (!serviceSelect) {
            return;
        }

        serviceSelect.value = link.getAttribute('data-service') || '';
    });
});
