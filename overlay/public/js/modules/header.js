// Sticky header: turns solid after scrolling, and runs the mobile menu.
export function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;

    const toggle = header.querySelector('[data-nav-toggle]');

    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    const close = () => {
        header.classList.remove('nav-open');
        document.body.classList.remove('no-scroll');
        toggle?.setAttribute('aria-expanded', 'false');
    };

    toggle?.addEventListener('click', () => {
        const open = header.classList.toggle('nav-open');
        document.body.classList.toggle('no-scroll', open);
        toggle.setAttribute('aria-expanded', String(open));
    });

    header.querySelectorAll('.nav-links a').forEach((link) => link.addEventListener('click', close));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && close());
    window.matchMedia('(min-width: 961px)').addEventListener('change', close);
}
