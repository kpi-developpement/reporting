// Bloc héros des montants : compteur, tendance, brut/écart, anneau et légende suivent la période.
import { formatMoney } from '../../ui/text/format.js';
import { setOdometer } from '../../ui/animation/odometer.js';
import { previousPeriod, periodValue, renderTrend } from '../../ui/text/trend.js';
import { updateDonut } from '../chart/donut.js';

const pctFmt = new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

export function initSummaryBand(root = document, data = {}) {
    const band = root.querySelector('[data-u-summary]');
    if (!band) return;
    const types = data.types || [];
    const periods = data.periods || {};
    const donut = band.querySelector('[data-u-donut]');
    const legend = band.querySelector('.u-kpi__legend');

    const apply = ({ key, label }, animateNumbers) => {
        const values = periods[key] || {};
        const nets = Object.fromEntries(types.map((t) => [t, (values[t] || {}).net || 0]));
        const net = Object.values(nets).reduce((a, b) => a + b, 0);
        const brut = types.reduce((s, t) => s + ((values[t] || {}).brut || 0), 0);

        if (animateNumbers) setOdometer(band.querySelector('[data-u-summary-net]'), net);
        band.querySelector('[data-u-summary-period]').textContent = label;
        band.querySelector('[data-u-summary-brut] [data-u-money]').textContent = formatMoney(brut);
        band.querySelector('[data-u-summary-gap] [data-u-money]').textContent = formatMoney(brut - net);

        const prev = previousPeriod(key);
        renderTrend(band.querySelector('[data-u-summary-trend]'), net, prev ? periodValue(periods, prev.key, types) : null, prev?.label);

        updateDonut(donut, nets);
        types.forEach((t) => {
            const pct = net > 0 ? (nets[t] / net) * 100 : 0;
            const amount = band.querySelector(`[data-u-summary-amount="${t}"] [data-u-money]`);
            if (amount) amount.textContent = formatMoney(nets[t]);
            const p = band.querySelector(`[data-u-summary-pct="${t}"]`);
            if (p) p.textContent = `${pctFmt.format(pct)} %`;
            band.querySelector(`[data-u-summary-bar="${t}"]`)?.style.setProperty('--p', (pct / 100).toFixed(4));
        });
    };

    // Survol croisé : anneau ↔ légende
    band.addEventListener('u:donut-hover', (e) => {
        const t = e.detail.type;
        legend.classList.toggle('is-dimmed', !!t);
        legend.querySelectorAll('[data-u-summary-row]').forEach((r) => r.classList.toggle('is-hover', r.dataset.uSummaryRow === t));
    });
    legend.querySelectorAll('[data-u-summary-row]').forEach((row) => {
        const seg = donut?.querySelector(`[data-u-donut-seg="${row.dataset.uSummaryRow}"]`);
        row.addEventListener('pointerenter', () => { donut?.classList.add('is-focus'); seg?.classList.add('is-hover'); });
        row.addEventListener('pointerleave', () => { donut?.classList.remove('is-focus'); seg?.classList.remove('is-hover'); });
    });

    if (data.initialPeriod) apply(data.initialPeriod, false);
    document.addEventListener('u:period-change', (e) => apply(e.detail, true));
}
