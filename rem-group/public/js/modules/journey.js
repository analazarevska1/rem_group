// The five-step property journey. Plays once when it scrolls into view,
// then the visitor can click any step.
export function initJourney() {
    const root = document.querySelector('[data-journey]');
    if (!root) return;

    const steps = [...root.querySelectorAll('[data-step]')];
    const details = [...root.querySelectorAll('[data-step-detail]')];
    const fill = root.querySelector('[data-journey-fill]');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let timer = null;
    let played = false;

    const stop = () => {
        clearInterval(timer);
        timer = null;
    };

    const set = (index) => {
        steps.forEach((step, i) => {
            step.classList.toggle('is-active', i === index);
            step.classList.toggle('is-done', i < index);
            step.setAttribute('aria-pressed', String(i === index));
        });
        details.forEach((detail, i) => (detail.hidden = i !== index));
        const progress = steps.length > 1 ? (index / (steps.length - 1)) * 100 : 0;
        fill?.style.setProperty('--p', `${progress}%`);
    };

    const play = () => {
        let i = 0;
        set(0);
        timer = setInterval(() => {
            i += 1;
            if (i >= steps.length) return stop();
            set(i);
        }, 1200);
    };

    steps.forEach((step, i) =>
        step.addEventListener('click', () => {
            stop();
            set(i);
        })
    );

    set(0);

    if (reduce || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && !played) {
                    played = true;
                    play();
                }
            });
        },
        { threshold: 0.5 }
    );
    observer.observe(root);
}
