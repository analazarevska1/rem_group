// Owner income estimator. ILLUSTRATIVE ONLY: the fees below come from REM's published
// price list and must be confirmed by the client. Never present this as a guarantee.
const FEES = {
    shortCommission: 0.3, // 30% of booking income
    longMonthly: 50, //      EUR 50 per month
};

export function initEstimator() {
    const root = document.querySelector('[data-estimator]');
    if (!root) return;

    const locale = document.documentElement.lang === 'mk' ? 'mk-MK' : 'en-GB';
    const money = new Intl.NumberFormat(locale, { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 });

    const inputs = {
        rate: root.querySelector('[data-input="rate"]'),
        nights: root.querySelector('[data-input="nights"]'),
        rent: root.querySelector('[data-input="rent"]'),
    };
    const labels = {
        rate: root.querySelector('[data-val="rate"]'),
        nights: root.querySelector('[data-val="nights"]'),
        rent: root.querySelector('[data-val="rent"]'),
    };
    const out = {
        gross: root.querySelector('[data-out="gross"]'),
        fee: root.querySelector('[data-out="fee"]'),
        net: root.querySelector('[data-out="net"]'),
        year: root.querySelector('[data-out="year"]'),
    };
    const bar = root.querySelector('[data-bar]');
    const modeButtons = [...root.querySelectorAll('[data-mode]')];
    const modeGroups = [...root.querySelectorAll('[data-mode-group]')];
    const feeNotes = [...root.querySelectorAll('[data-fee-note]')];
    const pill = root.querySelector('[data-mode-pill]');

    let mode = 'short';
    const shown = { gross: 0, fee: 0, net: 0, year: 0 };
    const frames = {};

    // Smoothly counts a number from what is on screen to the new value.
    const tween = (key, to) => {
        cancelAnimationFrame(frames[key]);
        const from = shown[key];
        const start = performance.now();
        const duration = 380;

        const step = (now) => {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            shown[key] = from + (to - from) * eased;
            out[key].textContent = money.format(Math.round(shown[key]));
            if (t < 1) frames[key] = requestAnimationFrame(step);
        };
        frames[key] = requestAnimationFrame(step);
    };

    const calculate = () => {
        let gross;
        let fee;

        if (mode === 'short') {
            gross = Number(inputs.rate.value) * Number(inputs.nights.value);
            fee = gross * FEES.shortCommission;
        } else {
            gross = Number(inputs.rent.value);
            fee = Math.min(FEES.longMonthly, gross);
        }

        const net = gross - fee;

        labels.rate.textContent = money.format(Number(inputs.rate.value));
        labels.nights.textContent = inputs.nights.value;
        labels.rent.textContent = money.format(Number(inputs.rent.value));

        tween('gross', gross);
        tween('fee', fee);
        tween('net', net);
        tween('year', net * 12);

        bar?.style.setProperty('--w', `${gross ? (net / gross) * 100 : 0}%`);
    };

    const setMode = (next) => {
        mode = next;
        modeButtons.forEach((btn) => btn.setAttribute('aria-selected', String(btn.dataset.mode === mode)));
        modeGroups.forEach((group) => (group.hidden = group.dataset.modeGroup !== mode));
        feeNotes.forEach((note) => (note.hidden = note.dataset.feeNote !== mode));
        if (pill) pill.style.transform = `translateX(${mode === 'short' ? 0 : 100}%)`;
        calculate();
    };

    Object.values(inputs).forEach((input) => input.addEventListener('input', calculate));
    modeButtons.forEach((btn) => btn.addEventListener('click', () => setMode(btn.dataset.mode)));

    setMode('short');
}
