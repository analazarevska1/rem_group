// "For owners / For property seekers" switch with a sliding pill.
export function initPaths() {
    const root = document.querySelector('[data-paths]');
    if (!root) return;

    const buttons = [...root.querySelectorAll('[data-path-btn]')];
    const panels = [...root.querySelectorAll('[data-path-panel]')];
    const pill = root.querySelector('[data-path-pill]');

    const select = (index) => {
        buttons.forEach((btn, i) => btn.setAttribute('aria-selected', String(i === index)));
        panels.forEach((panel, i) => (panel.hidden = i !== index));
        if (pill) pill.style.transform = `translateX(${index * 100}%)`;
    };

    buttons.forEach((btn, i) => btn.addEventListener('click', () => select(i)));
    select(0);
}
