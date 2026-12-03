// Bande résumé : recalcule le total cumulé et la répartition à chaque changement de période.
import { formatMoney } from '../../ui/text/format.js';

export function initSummaryBand(root = document, data = {}) {
    const band = root.querySelector('[data-u-summary]');
    if (!band) return;
    const types = data.types || [];
    const pctFmt = new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

    document.addEventListener('u:period-change', (e) => {
        const values = (data.periods || {})[e.detail.key] || {};
        const net = types.reduce((s, t) => s + ((values[t] || {}).net || 0), 0);
        const brut = types.reduce((s, t) => s + ((values[t] || {}).brut || 0), 0);
        const amount = band.querySelector('.u-summary__amount');

        amount.classList.add('is-morphing');
        setTimeout(() => {
            const n = band.querySelector('[data-u-summary-net] [data-u-money]');
            n.dataset.uCounted = '1';
            n.textContent = formatMoney(net);
            band.querySelector('[data-u-summary-brut] [data-u-money]').textContent = formatMoney(brut);
            band.querySelector('[data-u-summary-period]').textContent = e.detail.label;
            amount.classList.remove('is-morphing');
        }, 170);

        types.forEach((t) => {
            const pct = net > 0 ? (((values[t] || {}).net || 0) / net) * 100 : 0;
            band.querySelector(`[data-u-summary-seg="${t}"]`)?.style.setProperty('--pct', `${pct.toFixed(2)}%`);
            const label = band.querySelector(`[data-u-summary-pct="${t}"]`);
            if (label) label.textContent = `${pctFmt.format(pct)} %`;
        });
    });
}
