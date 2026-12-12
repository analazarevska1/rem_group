// Counts numbers up when they scroll into view.
// Markup: <span data-count-to="360" data-suffix="°">360°</span>
export function initCounters() {
    const els = [...document.querySelectorAll('[data-count-to]')];
    if (!els.length) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) return; // keep the final numbers from the HTML

    const run = (el) => {
        const target = Number(el.dataset.countTo);
        const suffix = el.dataset.suffix || '';
        const duration = 1500;
        const start = performance.now();

        const tick = (now) => {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = Math.round(target * eased) + suffix;
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                run(entry.target);
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.6 }
    );

    els.forEach((el) => {
        el.textContent = '0' + (el.dataset.suffix || '');
        observer.observe(el);
    });
}
