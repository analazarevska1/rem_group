// Hero building: every window is one REM service.
// Windows light up one by one; hover, focus or click shows what happens inside.
// Until the visitor interacts, the windows are highlighted one after another as a small tour.
export function initBuilding() {
    const root = document.querySelector('[data-building]');
    if (!root) return;

    const windows = [...root.querySelectorAll('[data-window]')];
    const caption = root.querySelector('.building-caption');
    const title = root.querySelector('[data-caption-title]');
    const text = root.querySelector('[data-caption-text]');
    const link = root.querySelector('[data-caption-link]');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = -1;
    let tour = null;

    const show = (index) => {
        current = index;
        windows.forEach((w, i) => w.classList.toggle('is-active', i === index));
        const w = windows[index];
        title.textContent = w.dataset.title;
        text.textContent = w.dataset.text;
        link.href = w.dataset.href;
        caption.classList.add('has-pick');
    };

    const stopTour = () => {
        clearInterval(tour);
        tour = null;
    };

    windows.forEach((w, i) => {
        const pick = () => {
            stopTour();
            show(i);
        };
        w.addEventListener('mouseenter', pick);
        w.addEventListener('focus', pick);
        w.addEventListener('click', pick);
        w.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                pick();
            }
        });
    });

    // Switch the lights on, in a scattered order.
    const order = [4, 0, 7, 2, 5, 8, 1, 6, 3].filter((n) => n < windows.length);
    order.forEach((n, step) => {
        const delay = reduce ? 0 : 250 + step * 140;
        setTimeout(() => windows[n].classList.add('is-lit'), delay);
    });

    if (reduce) {
        show(0);
        return;
    }

    setTimeout(() => {
        if (current !== -1) return;
        let i = 0;
        show(i);
        tour = setInterval(() => {
            i = (i + 1) % windows.length;
            show(i);
        }, 2600);
    }, 250 + order.length * 140 + 400);
}
