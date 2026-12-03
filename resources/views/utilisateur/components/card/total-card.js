// Cartes KPI : bascule Brut + Net, et mise à jour des montants à chaque changement de période.
import { formatMoney } from '../../ui/text/format.js';

export function initTotalCards(root = document, data = {}) {
    const cards = root.querySelectorAll('[data-u-total-card]');
    if (!cards.length) return;

    cards.forEach((card) => {
        const toggle = card.querySelector('[data-u-total-toggle]');
        const panel = card.querySelector('[data-u-total-brut-panel]');
        toggle?.addEventListener('click', () => {
            const expanded = card.classList.toggle('is-expanded');
            toggle.setAttribute('aria-pressed', String(expanded));
            panel?.setAttribute('aria-hidden', String(!expanded));
        });
    });

    document.addEventListener('u:period-change', (e) => {
        const { key, label } = e.detail;
        const periods = data.periods || {};
        cards.forEach((card) => {
            const values = (periods[key] && periods[key][card.dataset.type]) || { net: 0, brut: 0 };
            const amount = card.querySelector('[data-u-total-amount]');
            const net = card.querySelector('[data-u-total-net] [data-u-money]');
            const brut = card.querySelector('[data-u-total-brut] [data-u-money]');

            amount.classList.add('is-morphing');
            setTimeout(() => {
                if (net) { net.dataset.uCounted = '1'; net.textContent = formatMoney(values.net); }
                if (brut) brut.textContent = formatMoney(values.brut);
                card.querySelector('[data-u-total-label]').textContent = `TOTAL NET · ${label}`;
                card.querySelector('[data-u-total-brut-label]').textContent = `TOTAL BRUT · ${label}`;
                amount.classList.remove('is-morphing');
            }, 170);
        });
    });
}
