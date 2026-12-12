// Fades elements in as they scroll into view. Mark them with data-reveal
// (and optionally data-reveal-delay="200" for a stagger, in milliseconds).
export function initReveal() {
    const items = [...document.querySelectorAll('[data-reveal]')];

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -5% 0px' }
    );

    items.forEach((el) => {
        const delay = el.dataset.revealDelay;
        if (delay) el.style.transitionDelay = `${delay}ms`;
        observer.observe(el);
    });
}
