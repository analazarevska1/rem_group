/**
 * REM Invest — Allocation plan editor
 * Keeps sliders and numeric inputs in sync, recalculates EUR amounts,
 * updates the total indicator, enables/disables confirm button.
 */
(function () {
    'use strict';

    const form        = document.getElementById('plan-form');
    const capitalInput = document.getElementById('total_capital');
    const totalDisplay = document.getElementById('alloc-total');
    const totalBar    = document.getElementById('alloc-bar');
    const remainDisplay = document.getElementById('alloc-remain');
    const confirmBtn  = document.getElementById('btn-confirm');
    const draftBtn    = document.getElementById('btn-draft');

    if (!form) return;

    function getCapital() {
        const v = parseFloat(capitalInput.value.replace(/[^\d.]/g, ''));
        return isNaN(v) || v <= 0 ? 0 : v;
    }

    // Returns sum in integer "cents" (percent × 100) to avoid float drift
    function sumCents() {
        let total = 0;
        document.querySelectorAll('.alloc-pct-input').forEach(inp => {
            total += Math.round(parseFloat(inp.value || 0) * 100);
        });
        return total;
    }

    function formatEur(amount) {
        return new Intl.NumberFormat(document.documentElement.lang === 'mk' ? 'mk-MK' : 'en-GB', {
            style: 'currency',
            currency: 'EUR',
            maximumFractionDigits: 0,
        }).format(Math.round(amount));
    }

    function updateRow(catId) {
        const pctInput  = document.getElementById('pct-' + catId);
        const slider    = document.getElementById('slider-' + catId);
        const eurCell   = document.getElementById('eur-' + catId);

        if (!pctInput || !slider || !eurCell) return;

        const pct = Math.min(100, Math.max(0, parseFloat(pctInput.value || 0)));
        const capital = getCapital();
        const eur = capital * pct / 100;

        eurCell.textContent = capital > 0 ? formatEur(eur) : '—';

        // Sync slider without triggering its own event
        slider.value = pct;
    }

    function updateTotals() {
        const cents = sumCents();
        const pct   = cents / 100;
        const capital = getCapital();

        totalDisplay.textContent = pct.toFixed(2) + ' %';

        const diff = cents - 10000; // in cents

        if (cents === 10000) {
            totalDisplay.className = 'alloc-total alloc-total--ok';
            remainDisplay.textContent = '';
        } else if (cents < 10000) {
            totalDisplay.className = 'alloc-total alloc-total--under';
            const rem = (diff * -1) / 100;
            remainDisplay.textContent = '−' + rem.toFixed(2) + ' %';
        } else {
            totalDisplay.className = 'alloc-total alloc-total--over';
            const over = diff / 100;
            remainDisplay.textContent = '+' + over.toFixed(2) + ' %';
        }

        // Progress bar width (capped at 100 for display)
        const barPct = Math.min(100, pct);
        if (totalBar) {
            totalBar.style.width = barPct + '%';
            totalBar.className = 'alloc-bar__fill' +
                (cents === 10000 ? ' alloc-bar__fill--ok' : cents > 10000 ? ' alloc-bar__fill--over' : '');
        }

        // Enable confirm only when exactly 100% and capital > 0
        const valid = cents === 10000 && capital > 0;
        if (confirmBtn) {
            confirmBtn.disabled = !valid;
            confirmBtn.setAttribute('aria-disabled', !valid);
        }
        if (draftBtn) {
            draftBtn.disabled = capital <= 0;
        }
    }

    function handlePctInput(catId) {
        const pctInput = document.getElementById('pct-' + catId);
        if (!pctInput) return;

        // Clamp to 0-100
        let v = parseFloat(pctInput.value || 0);
        if (isNaN(v)) v = 0;
        v = Math.min(100, Math.max(0, v));
        pctInput.value = v;

        updateRow(catId);
        updateTotals();
    }

    function handleSliderInput(catId) {
        const slider   = document.getElementById('slider-' + catId);
        const pctInput = document.getElementById('pct-' + catId);
        if (!slider || !pctInput) return;

        pctInput.value = parseFloat(slider.value).toFixed(2);
        updateRow(catId);
        updateTotals();
    }

    // Wire up all category rows
    document.querySelectorAll('[data-cat-id]').forEach(row => {
        const catId = row.dataset.catId;

        const pctInput = document.getElementById('pct-' + catId);
        const slider   = document.getElementById('slider-' + catId);

        if (pctInput) {
            pctInput.addEventListener('input', () => handlePctInput(catId));
            pctInput.addEventListener('change', () => handlePctInput(catId));
        }
        if (slider) {
            slider.addEventListener('input', () => handleSliderInput(catId));
        }
    });

    // Capital change recalculates all EUR amounts
    if (capitalInput) {
        capitalInput.addEventListener('input', () => {
            document.querySelectorAll('[data-cat-id]').forEach(row => {
                updateRow(row.dataset.catId);
            });
            updateTotals();
        });
    }

    // Initial render
    document.querySelectorAll('[data-cat-id]').forEach(row => {
        updateRow(row.dataset.catId);
    });
    updateTotals();

})();
