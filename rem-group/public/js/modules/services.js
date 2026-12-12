// FAQ accordion, before/after slider, property care calendar, guest guide tabs.

export function initFaq() {
    document.querySelectorAll('.faq-btn').forEach((btn) => {
        const answer = btn.nextElementSibling;
        btn.addEventListener('click', () => {
            const open = btn.getAttribute('aria-expanded') === 'true';
            // Close all
            document.querySelectorAll('.faq-btn').forEach((b) => {
                b.setAttribute('aria-expanded', 'false');
                b.nextElementSibling.style.maxHeight = '0';
            });
            if (!open) {
                btn.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px';
            }
        });
    });
}

export function initBeforeAfter() {
    const slider = document.querySelector('[data-ba-slider]');
    if (!slider) return;

    const beforeWrap = slider.querySelector('.ba-before-wrap');
    const handle = slider.querySelector('.ba-handle');
    let dragging = false;

    const setPos = (clientX) => {
        const rect = slider.getBoundingClientRect();
        const pct = Math.min(100, Math.max(0, ((clientX - rect.left) / rect.width) * 100));
        beforeWrap.style.width = pct + '%';
        handle.style.left = pct + '%';
    };

    slider.addEventListener('mousedown', (e) => { dragging = true; setPos(e.clientX); });
    window.addEventListener('mousemove', (e) => { if (dragging) setPos(e.clientX); });
    window.addEventListener('mouseup', () => { dragging = false; });

    slider.addEventListener('touchstart', (e) => { dragging = true; setPos(e.touches[0].clientX); }, { passive: true });
    window.addEventListener('touchmove', (e) => { if (dragging) setPos(e.touches[0].clientX); }, { passive: true });
    window.addEventListener('touchend', () => { dragging = false; });

    // Keyboard: arrow keys on the slider handle
    handle.setAttribute('tabindex', '0');
    handle.setAttribute('role', 'slider');
    handle.setAttribute('aria-valuemin', '0');
    handle.setAttribute('aria-valuemax', '100');
    handle.setAttribute('aria-valuenow', '50');
    handle.addEventListener('keydown', (e) => {
        const rect = slider.getBoundingClientRect();
        const current = parseFloat(beforeWrap.style.width) || 50;
        if (e.key === 'ArrowLeft') { e.preventDefault(); const n = Math.max(0, current - 5); beforeWrap.style.width = n + '%'; handle.style.left = n + '%'; handle.setAttribute('aria-valuenow', n); }
        if (e.key === 'ArrowRight') { e.preventDefault(); const n = Math.min(100, current + 5); beforeWrap.style.width = n + '%'; handle.style.left = n + '%'; handle.setAttribute('aria-valuenow', n); }
    });
}

export function initCalendar() {
    const cal = document.querySelector('[data-calendar]');
    if (!cal) return;

    const typeSelect = cal.querySelector('[data-cal-type]');
    const abroadToggle = cal.querySelector('[data-cal-abroad]');
    const cells = cal.querySelectorAll('[data-cal-cell]');

    // Schedule definition: service key → [months it applies per type/abroad]
    // months are 0-indexed
    const schedule = {
        short: {
            cleaning: { active: [0,1,2,3,4,5,6,7,8,9,10,11], high: [5,6,7] },
            checks: { active: [], high: [] },
            renovation: { active: [0,1,2,10,11], high: [0,10] },
            management: { active: [0,1,2,3,4,5,6,7,8,9,10,11], high: [5,6,7] },
        },
        long: {
            cleaning: { active: [0,3,6,9], high: [] },
            checks: { active: [], high: [] },
            renovation: { active: [0,1,10,11], high: [0,10] },
            management: { active: [0,1,2,3,4,5,6,7,8,9,10,11], high: [] },
        },
        empty: {
            cleaning: { active: [0,3,6,9], high: [] },
            checks: { active: [0,1,2,3,4,5,6,7,8,9,10,11], high: [] },
            renovation: { active: [0,1,2,3,10,11], high: [1,2,10,11] },
            management: { active: [], high: [] },
        },
    };

    const render = () => {
        const type = typeSelect.value;
        const abroad = abroadToggle ? abroadToggle.checked : false;
        const plan = schedule[type] || schedule.short;

        cells.forEach((cell) => {
            const service = cell.dataset.calService;
            const month = parseInt(cell.dataset.calMonth, 10);
            const s = plan[service];
            if (!s) { cell.classList.remove('active', 'high'); return; }

            let active = s.active.includes(month);
            // If abroad, always show checks
            if (abroad && service === 'checks') active = true;

            cell.classList.toggle('active', active);
            cell.classList.toggle('high', active && s.high.includes(month));
        });
    };

    typeSelect.addEventListener('change', render);
    if (abroadToggle) abroadToggle.addEventListener('change', render);
    render();
}

export function initGuestGuide() {
    const guide = document.querySelector('[data-guest-guide]');
    if (!guide) return;

    const tabs = guide.querySelectorAll('.phone-tab');
    const panels = guide.querySelectorAll('.phone-content-panel');

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => {
            tabs.forEach((t) => t.classList.remove('is-active'));
            panels.forEach((p) => p.classList.remove('is-active'));
            tab.classList.add('is-active');
            if (panels[i]) panels[i].classList.add('is-active');
        });
    });
}

export function initPropertyFilter() {
    const bar = document.querySelector('[data-filter-bar]');
    if (!bar) return;

    const cards = [...document.querySelectorAll('[data-property-type]')];
    const noResults = document.querySelector('.no-results');

    bar.querySelectorAll('.filter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            bar.querySelectorAll('.filter-btn').forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            const filter = btn.dataset.filter;
            let visible = 0;
            cards.forEach((card) => {
                const show = filter === 'all' || card.dataset.propertyType === filter;
                card.hidden = !show;
                if (show) visible++;
            });
            if (noResults) noResults.classList.toggle('is-visible', visible === 0);
        });
    });
}
