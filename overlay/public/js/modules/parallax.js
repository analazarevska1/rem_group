// Moves layers a little as the mouse moves over the hero.
// Markup: <div data-parallax data-depth="14"> (depth = max movement in pixels)
export function initParallax() {
    const hero = document.querySelector('[data-hero]');
    const layers = [...document.querySelectorAll('[data-parallax]')];
    if (!hero || !layers.length) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const touch = window.matchMedia('(hover: none)').matches;
    if (reduce || touch) return;

    let frame = null;
    let x = 0;
    let y = 0;

    const apply = () => {
        frame = null;
        layers.forEach((layer) => {
            const depth = Number(layer.dataset.depth) || 10;
            layer.style.transform = `translate(${(-x * depth).toFixed(2)}px, ${(-y * depth).toFixed(2)}px)`;
        });
    };

    hero.addEventListener('mousemove', (e) => {
        const rect = hero.getBoundingClientRect();
        x = (e.clientX - rect.left) / rect.width - 0.5;
        y = (e.clientY - rect.top) / rect.height - 0.5;
        if (!frame) frame = requestAnimationFrame(apply);
    });

    hero.addEventListener('mouseleave', () => {
        x = 0;
        y = 0;
        if (!frame) frame = requestAnimationFrame(apply);
    });
}
