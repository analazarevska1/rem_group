// Tabs for the five REM companies. Keyboard friendly: arrow keys, Home and End.
export function initEcosystem() {
    const root = document.querySelector('[data-eco]');
    if (!root) return;

    const tabs = [...root.querySelectorAll('[role="tab"]')];
    const panels = [...root.querySelectorAll('[role="tabpanel"]')];
    const indicator = root.querySelector('[data-eco-indicator]');

    const moveIndicator = (index) => {
        const tab = tabs[index];
        if (!indicator || !tab) return;
        indicator.style.height = `${tab.offsetHeight}px`;
        indicator.style.transform = `translateY(${tab.offsetTop}px)`;
    };

    const select = (index, focus = false) => {
        tabs.forEach((tab, i) => {
            const on = i === index;
            tab.setAttribute('aria-selected', String(on));
            tab.tabIndex = on ? 0 : -1;
        });

        panels.forEach((panel, i) => {
            panel.hidden = i !== index;
            if (i === index) {
                panel.classList.remove('is-in');
                void panel.offsetWidth; // restart the animation
                panel.classList.add('is-in');
            }
        });

        moveIndicator(index);
        if (focus) tabs[index].focus();
    };

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(i));
        tab.addEventListener('keydown', (e) => {
            const last = tabs.length - 1;
            const keys = {
                ArrowDown: (i + 1) % tabs.length,
                ArrowRight: (i + 1) % tabs.length,
                ArrowUp: (i - 1 + tabs.length) % tabs.length,
                ArrowLeft: (i - 1 + tabs.length) % tabs.length,
                Home: 0,
                End: last,
            };
            if (!(e.key in keys)) return;
            e.preventDefault();
            select(keys[e.key], true);
        });
    });

    const current = () => Math.max(0, tabs.findIndex((t) => t.getAttribute('aria-selected') === 'true'));
    window.addEventListener('resize', () => moveIndicator(current()));
    window.addEventListener('load', () => moveIndicator(current()));

    select(0);
}
