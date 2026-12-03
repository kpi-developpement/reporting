// « Points clés » : génère 3 à 5 phrases lisibles à partir des montants de la période.
import { formatMoney, formatPercent, formatSignedPercent, monthLabel } from '../../ui/text/format.js';
import { previousPeriod } from '../../ui/text/trend.js';

const MONTH = /^M-(\d+)-(\d+)$/;
const YEAR = /^Y-(\d+)$/;

// Petit constructeur DOM : les phrases sont des tableaux de morceaux [texte | {b: texte, num?, cls?}].
function sentence(parts) {
    const p = document.createElement('p');
    p.style.margin = '0';
    parts.forEach((part) => {
        if (typeof part === 'string') { p.append(part); return; }
        const b = document.createElement('b');
        b.textContent = part.b;
        if (part.num) b.classList.add('u-num');
        if (part.cls) b.classList.add(part.cls);
        p.append(b);
    });
    return p;
}

export function initInsights(root = document, data = {}) {
    const card = root.querySelector('[data-u-insights]');
    if (!card) return;
    const list = card.querySelector('[data-u-insights-list]');
    const periodEl = card.querySelector('[data-u-insights-period]');
    const types = data.types || [];
    const periods = data.periods || {};
    const chart = data.chart || {};

    const monthTotals = (year) => Array.from({ length: 12 }, (_, i) =>
        types.reduce((s, t) => s + (((chart[year] || {})[t] || {}).total?.[i] || 0), 0));

    function build(key, label) {
        const values = periods[key] || {};
        const rows = types.map((t) => ({ t, net: (values[t] || {}).net || 0, brut: (values[t] || {}).brut || 0 }));
        const total = rows.reduce((s, r) => s + r.net, 0);
        const brut = rows.reduce((s, r) => s + r.brut, 0);
        const out = [];

        if (total <= 0) {
            out.push({ icon: 'fa-circle-info', parts: ['Aucun montant pour ', { b: label }, ' : choisissez une autre période.'] });
            return out;
        }

        // 1. Type en tête
        const lead = rows.reduce((a, b) => (b.net > a.net ? b : a));
        out.push({ icon: 'fa-trophy', type: lead.t, parts: [{ b: lead.t }, ' mène avec ', { b: `${formatPercent((lead.net / total) * 100)} %`, num: true }, ' du total net (', { b: `${formatMoney(lead.net)} €`, num: true }, ').'] });

        // 2. Plus forte évolution vs la période précédente
        const prev = previousPeriod(key);
        if (prev && periods[prev.key]) {
            const moves = rows
                .map((r) => ({ ...r, before: (periods[prev.key][r.t] || {}).net || 0 }))
                .filter((r) => r.before > 0)
                .map((r) => ({ ...r, change: ((r.net - r.before) / r.before) * 100 }));
            if (moves.length) {
                const big = moves.reduce((a, b) => (Math.abs(b.change) > Math.abs(a.change) ? b : a));
                const up = big.change >= 0;
                out.push({ icon: up ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down', tone: up ? 'up' : 'down', parts: [{ b: big.t }, up ? ' progresse le plus : ' : ' recule le plus : ', { b: `${formatSignedPercent(big.change)} %`, num: true, cls: 'u-is-change' }, ` vs ${prev.label}.`] });
            }
        }

        // 3. Rendement net / brut
        if (brut > 0) {
            out.push({ icon: 'fa-scale-balanced', parts: ['Taux net / brut de ', { b: `${formatPercent((total / brut) * 100)} %`, num: true }, ', soit ', { b: `${formatMoney(brut - total)} €`, num: true }, ' d\'écart.'] });
        }

        // 4-5. Lecture dans l'année
        const m = MONTH.exec(key);
        if (m) {
            const year = m[1];
            const months = monthTotals(year);
            const active = months.filter((v) => v > 0);
            const rank = 1 + active.filter((v) => v > total).length;
            const yearTotal = months.reduce((a, b) => a + b, 0);
            out.push(rank === 1
                ? { icon: 'fa-crown', parts: [{ b: label }, ' est le ', { b: 'meilleur mois' }, ` de ${year}.`] }
                : { icon: 'fa-ranking-star', parts: [{ b: label }, ' se classe ', { b: `${rank}ᵉ` }, ` sur ${active.length} mois actifs en ${year}.`] });
            if (yearTotal > 0) out.push({ icon: 'fa-chart-pie', parts: ['Ce mois pèse ', { b: `${formatPercent((total / yearTotal) * 100)} %`, num: true }, ` de l'année ${year}.`] });
        } else {
            const year = (YEAR.exec(key) || [])[1];
            const months = monthTotals(year);
            const active = months.map((v, i) => [v, i]).filter(([v]) => v > 0);
            if (active.length) {
                const [bv, bi] = active.reduce((a, b) => (b[0] > a[0] ? b : a));
                out.push({ icon: 'fa-crown', parts: ['Meilleur mois : ', { b: monthLabel(bi) }, ' avec ', { b: `${formatMoney(bv)} €`, num: true }, ' nets.'] });
                const avg = active.reduce((s, [v]) => s + v, 0) / active.length;
                out.push({ icon: 'fa-calendar-days', parts: ['Moyenne de ', { b: `${formatMoney(avg)} €`, num: true }, ' par mois sur ', { b: `${active.length} mois` }, ' actifs.'] });
            }
        }
        return out.slice(0, 5);
    }

    const render = ({ key, label }) => {
        periodEl.textContent = label;
        const items = build(key, label).map((it, n) => {
            const li = document.createElement('li');
            li.className = `u-insight${it.tone ? ` u-insight--${it.tone}` : ''}`;
            li.style.setProperty('--n', n);
            if (it.type) li.dataset.type = it.type;
            const dot = document.createElement('span');
            dot.className = 'u-insight__dot';
            dot.setAttribute('aria-hidden', 'true');
            dot.innerHTML = `<i class="fa-solid ${it.icon}"></i>`;
            li.append(dot, sentence(it.parts));
            return li;
        });
        list.replaceChildren(...items);
    };

    if (data.initialPeriod) render(data.initialPeriod);
    document.addEventListener('u:period-change', (e) => render(e.detail));
}
