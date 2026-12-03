// Courbe d'évolution mensuelle (canvas) : filtres séries / mesure / année, légende, tooltip.
// Perf : la grille et les séries sont dessinées une seule fois dans deux calques hors écran.
// L'animation d'entrée ne fait que recopier le calque des séries (drawImage, coupé à gauche),
// et le survol ne redessine que la colonne active : pas de flou (shadowBlur) recalculé à chaque frame.
import { prefersReducedMotion, tween } from '../../ui/animation/motion.js';
import { formatMoney, formatCompact } from '../../ui/text/format.js';
import { setSegmentedValue } from '../input/segmented.js';
import { seriesStyle, MONTHS_SHORT, MONTHS_FULL } from './series.js';

const INK = { axis: '#8a8fc4', month: '#b4b8e6', grid: 'rgba(165, 180, 252, 0.09)', base: 'rgba(165, 180, 252, 0.26)', dot: '#0d0f2e' };

export function initEvolutionChart(root = document, data = {}) {
    const section = root.querySelector('[data-u-evolution]');
    if (!section) return;

    const canvas = section.querySelector('[data-u-evolution-canvas]');
    const stage = section.querySelector('[data-u-evolution-stage]');
    const tooltip = section.querySelector('[data-u-evolution-tooltip]');
    const yearSelect = section.querySelector('[data-u-evolution-year]');
    const seriesGroup = section.querySelector('[data-u-segmented="series"]');
    const legendChips = section.querySelectorAll('[data-u-legend]');
    const ctx = canvas.getContext('2d');

    const gridLayer = document.createElement('canvas');
    const seriesLayer = document.createElement('canvas');
    const gctx = gridLayer.getContext('2d');
    const sctx = seriesLayer.getContext('2d');

    const types = data.types || ['RACC', 'SAV', 'PRESTA'];
    const SERIES = types.map(seriesStyle);
    const chartData = data.chart || {};

    const state = {
        year: yearSelect ? yearSelect.value : String(data.defaultYear),
        metric: 'total',
        visible: Object.fromEntries(types.map((t) => [t, true])),
        hover: -1,
        progress: prefersReducedMotion() ? 1 : 0,
    };
    const layout = { w: 0, h: 0, dpr: 1, padL: 78, padR: 26, padT: 26, padB: 48 };
    let geom = null;
    let cancelAnim = () => {};

    const values = (key) => {
        const s = (chartData[state.year] || {})[key] || {};
        return Array.isArray(s[state.metric]) ? s[state.metric] : new Array(12).fill(0);
    };

    function updateLegend() {
        SERIES.forEach((s) => {
            const el = section.querySelector(`[data-u-legend-sum="${s.key}"]`);
            if (el) el.textContent = formatCompact(values(s.key).reduce((a, b) => a + b, 0));
        });
    }

    function syncControls() {
        legendChips.forEach((chip) => chip.setAttribute('aria-pressed', String(state.visible[chip.dataset.uLegend])));
        const active = types.filter((t) => state.visible[t]);
        if (seriesGroup) {
            setSegmentedValue(seriesGroup, active.length === types.length ? 'ALL' : (active.length === 1 ? active[0] : null));
        }
    }

    function niceMax(raw) {
        if (raw <= 0) return 1000;
        const base = Math.pow(10, Math.floor(Math.log10(raw)));
        const norm = raw / base;
        const step = [1.2, 1.5, 2, 2.5, 3, 4, 5, 6, 8, 10].find((s) => norm <= s) || 10;
        return step * base;
    }

    function traceCurve(c, points, yBase, yTop) {
        const clampY = (v) => Math.max(yTop, Math.min(yBase, v));
        c.moveTo(points[0].x, points[0].y);
        for (let i = 0; i < points.length - 1; i++) {
            const p0 = points[i - 1] || points[i];
            const p1 = points[i];
            const p2 = points[i + 1];
            const p3 = points[i + 2] || p2;
            let c1y = clampY(p1.y + (p2.y - p0.y) / 6);
            let c2y = clampY(p2.y - (p3.y - p1.y) / 6);
            if (p1.val === 0 && p2.val === 0) { c1y = yBase; c2y = yBase; }
            c.bezierCurveTo(p1.x + (p2.x - p0.x) / 6, c1y, p2.x - (p3.x - p1.x) / 6, c2y, p2.x, p2.y);
        }
    }

    // Recalcule la géométrie et redessine les deux calques (données, taille ou filtres changés).
    function render() {
        const { w, h, dpr, padL, padR, padT, padB } = layout;
        const plotW = w - padL - padR;
        const plotH = h - padT - padB;
        const yBase = padT + plotH;

        let raw = 0;
        SERIES.forEach((s) => { if (state.visible[s.key]) values(s.key).forEach((v) => { if (v > raw) raw = v; }); });
        const maxY = niceMax(raw * 1.12);
        const xAt = (i) => padL + (plotW * i) / 11;
        const yAt = (v) => yBase - (v / maxY) * plotH;
        const lines = SERIES.filter((s) => state.visible[s.key])
            .map((s) => ({ s, pts: values(s.key).map((v, i) => ({ x: xAt(i), y: yAt(v), val: v })) }));
        geom = { plotW, plotH, yBase, xAt, lines };

        for (const layer of [gridLayer, seriesLayer]) {
            layer.width = canvas.width; layer.height = canvas.height;
        }
        gctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        sctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // Grille horizontale + graduations.
        gctx.font = '600 11px "JetBrains Mono", monospace';
        gctx.textAlign = 'right';
        gctx.textBaseline = 'middle';
        for (let t = 0; t <= 5; t++) {
            const y = Math.round(yBase - (plotH / 5) * t) + 0.5;
            gctx.beginPath(); gctx.moveTo(padL, y); gctx.lineTo(w - padR, y);
            gctx.strokeStyle = t === 0 ? INK.base : INK.grid;
            gctx.lineWidth = 1; gctx.stroke();
            gctx.fillStyle = INK.axis;
            gctx.fillText(formatCompact((maxY / 5) * t), padL - 10, y);
        }

        // Colonnes + libellés de mois.
        gctx.textAlign = 'center';
        gctx.textBaseline = 'top';
        gctx.font = '700 11.5px "Inter", sans-serif';
        const labelStep = plotW / 11 < 36 ? 2 : 1; // petit écran : un mois sur deux
        for (let i = 0; i < 12; i++) {
            const x = Math.round(xAt(i)) + 0.5;
            gctx.beginPath(); gctx.moveTo(x, padT); gctx.lineTo(x, yBase);
            gctx.strokeStyle = 'rgba(165, 180, 252, 0.04)'; gctx.lineWidth = 1; gctx.stroke();
            gctx.fillStyle = INK.month;
            if (i % labelStep === 0) gctx.fillText(MONTHS_SHORT[i], x, yBase + 14);
        }

        // Séries : aire en dégradé, ligne lumineuse, points.
        lines.forEach(({ s, pts }) => {
            const grad = sctx.createLinearGradient(0, padT, 0, yBase);
            grad.addColorStop(0, s.fillTop); grad.addColorStop(1, s.fillBottom);
            sctx.beginPath(); traceCurve(sctx, pts, yBase, padT);
            sctx.lineTo(pts[11].x, yBase); sctx.lineTo(pts[0].x, yBase); sctx.closePath();
            sctx.fillStyle = grad; sctx.fill();

            sctx.save();
            sctx.beginPath(); traceCurve(sctx, pts, yBase, padT);
            sctx.strokeStyle = s.color; sctx.lineWidth = 2.8; sctx.lineJoin = 'round';
            sctx.shadowColor = s.glow; sctx.shadowBlur = 12; sctx.stroke();
            sctx.restore();

            pts.forEach((pt) => {
                if (pt.val === 0) return;
                sctx.beginPath(); sctx.arc(pt.x, pt.y, 3.6, 0, Math.PI * 2);
                sctx.fillStyle = INK.dot; sctx.fill();
                sctx.lineWidth = 2.5; sctx.strokeStyle = s.color; sctx.stroke();
            });
        });
        compose();
    }

    // Assemble les calques + la colonne survolée. Très léger : appelé à chaque frame d'animation / survol.
    function compose() {
        if (!geom) return;
        const { dpr, padL, padT } = layout;
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(gridLayer, 0, 0);
        const cut = Math.min(canvas.width, Math.round((padL - 8 + (geom.plotW + 16) * state.progress) * dpr));
        if (cut > 0) ctx.drawImage(seriesLayer, 0, 0, cut, canvas.height, 0, 0, cut, canvas.height);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const i = state.hover;
        if (i < 0) return;
        const x = geom.xAt(i);
        const colW = geom.plotW / 11;

        // Bande verticale + ligne.
        const band = ctx.createLinearGradient(0, padT, 0, geom.yBase);
        band.addColorStop(0, 'rgba(129, 140, 248, 0)');
        band.addColorStop(1, 'rgba(129, 140, 248, 0.14)');
        ctx.fillStyle = band;
        ctx.fillRect(x - colW / 2, padT, colW, geom.yBase - padT);
        ctx.beginPath(); ctx.moveTo(x, padT); ctx.lineTo(x, geom.yBase);
        ctx.strokeStyle = 'rgba(165, 180, 252, 0.55)'; ctx.lineWidth = 1.5; ctx.stroke();

        // Pastille du mois.
        ctx.beginPath();
        ctx.roundRect ? ctx.roundRect(x - 23, geom.yBase + 8, 46, 22, 11) : ctx.rect(x - 23, geom.yBase + 8, 46, 22);
        ctx.fillStyle = '#4f46e5'; ctx.fill();
        ctx.font = '800 12px "Inter", sans-serif';
        ctx.textAlign = 'center'; ctx.textBaseline = 'top';
        ctx.fillStyle = '#fff';
        ctx.fillText(MONTHS_SHORT[i], x, geom.yBase + 13);

        // Points agrandis.
        geom.lines.forEach(({ s, pts }) => {
            const pt = pts[i];
            ctx.beginPath(); ctx.arc(pt.x, pt.y, 10, 0, Math.PI * 2); ctx.fillStyle = s.fillTop; ctx.fill();
            ctx.beginPath(); ctx.arc(pt.x, pt.y, 5, 0, Math.PI * 2);
            ctx.fillStyle = INK.dot; ctx.fill();
            ctx.lineWidth = 2.5; ctx.strokeStyle = s.color; ctx.stroke();
        });
    }

    function animate() {
        cancelAnim();
        render();
        if (prefersReducedMotion()) { state.progress = 1; compose(); return; }
        state.progress = 0;
        cancelAnim = tween(780, (p) => { state.progress = p; compose(); });
    }

    function resize() {
        const rect = stage.getBoundingClientRect();
        layout.dpr = Math.min(window.devicePixelRatio || 1, 2);
        layout.w = Math.max(300, rect.width);
        layout.h = Math.max(240, rect.height);
        layout.padL = layout.w < 520 ? 58 : 78;
        canvas.width = Math.round(layout.w * layout.dpr);
        canvas.height = Math.round(layout.h * layout.dpr);
        render();
    }

    // Tooltip : contenu reconstruit seulement quand le mois change, position via `translate` (pas de reflow).
    let ttSize = { w: 220, h: 120 };
    function fillTooltip(idx) {
        let rows = '';
        let sum = 0;
        let count = 0;
        SERIES.forEach((s) => {
            if (!state.visible[s.key]) return;
            const v = values(s.key)[idx] || 0;
            sum += v; count++;
            rows += `<div class="u-evolution__tt-row"><span class="u-evolution__tt-name"><span class="u-evolution__tt-dot" style="background:${s.color};box-shadow:0 0 8px ${s.color}"></span>${s.key}</span><span class="u-evolution__tt-val">${formatMoney(v)} €</span></div>`;
        });
        const total = count > 1 ? `<div class="u-evolution__tt-total"><span>Total cumulé</span><span>${formatMoney(sum)} €</span></div>` : '';
        tooltip.innerHTML = `<div class="u-evolution__tt-head">${MONTHS_FULL[idx]} ${state.year}</div>${rows}${total}`;
        ttSize = { w: tooltip.offsetWidth || 220, h: tooltip.offsetHeight || 120 };
    }

    let pending = null;
    function onFrame() {
        const { clientX, clientY } = pending;
        pending = null;
        const r = canvas.getBoundingClientRect();
        const ratio = (clientX - r.left - layout.padL) / (layout.w - layout.padL - layout.padR);
        const idx = Math.max(0, Math.min(11, Math.round(ratio * 11)));
        if (idx !== state.hover) { state.hover = idx; fillTooltip(idx); compose(); }

        const relX = clientX - r.left;
        const relY = clientY - r.top;
        let left = relX + 18;
        if (left + ttSize.w > r.width - 10) left = relX - ttSize.w - 18;
        const top = Math.max(10, Math.min(r.height - ttSize.h - 10, relY - ttSize.h / 2));
        tooltip.style.translate = `${Math.max(10, left)}px ${top}px`;
        tooltip.classList.add('is-visible');
    }
    canvas.addEventListener('pointermove', (e) => {
        const first = pending === null;
        pending = { clientX: e.clientX, clientY: e.clientY };
        if (first) requestAnimationFrame(onFrame);
    });
    canvas.addEventListener('pointerleave', () => {
        pending = null;
        state.hover = -1; compose(); tooltip.classList.remove('is-visible');
    });

    const refresh = () => { state.hover = -1; tooltip.classList.remove('is-visible'); animate(); };

    section.addEventListener('u:segmented-change', (e) => {
        const { name, value } = e.detail;
        if (name === 'series') {
            state.visible = Object.fromEntries(types.map((t) => [t, value === 'ALL' || value === t]));
            syncControls();
        }
        if (name === 'metric') { state.metric = value; updateLegend(); }
        refresh();
    });

    legendChips.forEach((chip) => {
        chip.addEventListener('click', () => {
            const key = chip.dataset.uLegend;
            const visibleCount = Object.values(state.visible).filter(Boolean).length;
            if (state.visible[key] && visibleCount === 1) return; // toujours au moins une série
            state.visible[key] = !state.visible[key];
            syncControls(); refresh();
        });
    });

    yearSelect?.addEventListener('change', () => { state.year = yearSelect.value; updateLegend(); refresh(); });

    updateLegend();
    syncControls();
    resize();
    let resizeRaf = 0;
    const onResize = () => { cancelAnimationFrame(resizeRaf); resizeRaf = requestAnimationFrame(resize); };
    if ('ResizeObserver' in window) new ResizeObserver(onResize).observe(stage);
    else window.addEventListener('resize', onResize);

    if (section.classList.contains('is-visible')) animate();
    else section.addEventListener('u:revealed', animate, { once: true });
}
