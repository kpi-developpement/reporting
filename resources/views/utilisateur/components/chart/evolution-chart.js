// Courbe d'évolution mensuelle (canvas) : filtres séries / mesure / année, légende, tooltip.
import { prefersReducedMotion, tween } from '../../ui/animation/motion.js';
import { formatMoney, formatCompact } from '../../ui/text/format.js';
import { setSegmentedValue } from '../input/segmented.js';
import { seriesStyle, MONTHS_SHORT, MONTHS_FULL } from './series.js';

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
    const layout = { w: 0, h: 0, padL: 78, padR: 26, padT: 26, padB: 48 };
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

    function traceCurve(points, yBase, yTop) {
        const clampY = (v) => Math.max(yTop, Math.min(yBase, v));
        ctx.moveTo(points[0].x, points[0].y);
        for (let i = 0; i < points.length - 1; i++) {
            const p0 = points[i - 1] || points[i];
            const p1 = points[i];
            const p2 = points[i + 1];
            const p3 = points[i + 2] || p2;
            let c1y = clampY(p1.y + (p2.y - p0.y) / 6);
            let c2y = clampY(p2.y - (p3.y - p1.y) / 6);
            if (p1.val === 0 && p2.val === 0) { c1y = yBase; c2y = yBase; }
            ctx.bezierCurveTo(p1.x + (p2.x - p0.x) / 6, c1y, p2.x - (p3.x - p1.x) / 6, c2y, p2.x, p2.y);
        }
    }

    function draw() {
        const { w, h, padL, padR, padT, padB } = layout;
        const plotW = w - padL - padR;
        const plotH = h - padT - padB;
        const yBase = padT + plotH;
        ctx.clearRect(0, 0, w, h);

        let raw = 0;
        SERIES.forEach((s) => { if (state.visible[s.key]) values(s.key).forEach((v) => { if (v > raw) raw = v; }); });
        const maxY = niceMax(raw * 1.12);
        const xAt = (i) => padL + (plotW * i) / 11;
        const yAt = (v) => yBase - (v / maxY) * plotH;

        // Grille horizontale + graduations.
        ctx.font = '600 11px "JetBrains Mono", monospace';
        ctx.textAlign = 'right';
        ctx.textBaseline = 'middle';
        for (let t = 0; t <= 5; t++) {
            const y = yBase - (plotH / 5) * t;
            ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(w - padR, y);
            ctx.strokeStyle = t === 0 ? 'rgba(148, 163, 184, 0.28)' : 'rgba(148, 163, 184, 0.1)';
            ctx.lineWidth = 1; ctx.stroke();
            ctx.fillStyle = '#7e96c4';
            ctx.fillText(formatCompact((maxY / 5) * t), padL - 10, y);
        }

        // Colonnes de mois.
        ctx.textAlign = 'center';
        ctx.textBaseline = 'top';
        const labelStep = plotW / 11 < 36 ? 2 : 1; // petit écran : un mois sur deux
        for (let i = 0; i < 12; i++) {
            const x = xAt(i);
            const hov = i === state.hover;
            ctx.beginPath(); ctx.moveTo(x, padT); ctx.lineTo(x, yBase);
            ctx.strokeStyle = hov ? 'rgba(96, 165, 250, 0.35)' : 'rgba(148, 163, 184, 0.05)';
            ctx.lineWidth = hov ? 1.5 : 1; ctx.stroke();
            ctx.font = hov ? '800 12px "Inter", sans-serif' : '700 11.5px "Inter", sans-serif';
            ctx.fillStyle = hov ? '#ffffff' : '#93acd8';
            if (hov || i % labelStep === 0) ctx.fillText(MONTHS_SHORT[i], x, yBase + 14);
        }

        // Séries (révélées de gauche à droite pendant l'animation).
        ctx.save();
        ctx.beginPath(); ctx.rect(padL - 8, 0, (plotW + 16) * state.progress, h); ctx.clip();
        SERIES.forEach((s) => {
            if (!state.visible[s.key]) return;
            const pts = values(s.key).map((v, i) => ({ x: xAt(i), y: yAt(v), val: v }));

            const grad = ctx.createLinearGradient(0, padT, 0, yBase);
            grad.addColorStop(0, s.fillTop); grad.addColorStop(1, s.fillBottom);
            ctx.beginPath(); traceCurve(pts, yBase, padT);
            ctx.lineTo(pts[11].x, yBase); ctx.lineTo(pts[0].x, yBase); ctx.closePath();
            ctx.fillStyle = grad; ctx.fill();

            ctx.save();
            ctx.beginPath(); traceCurve(pts, yBase, padT);
            ctx.strokeStyle = s.color; ctx.lineWidth = 2.8; ctx.shadowColor = s.glow; ctx.shadowBlur = 12; ctx.stroke();
            ctx.restore();

            pts.forEach((pt, idx) => {
                const hov = idx === state.hover;
                if (pt.val === 0 && !hov) return;
                if (hov) { ctx.beginPath(); ctx.arc(pt.x, pt.y, 9, 0, Math.PI * 2); ctx.fillStyle = s.fillTop; ctx.fill(); }
                ctx.beginPath(); ctx.arc(pt.x, pt.y, hov ? 5 : 3.6, 0, Math.PI * 2);
                ctx.fillStyle = '#070e24'; ctx.fill();
                ctx.lineWidth = 2.5; ctx.strokeStyle = s.color; ctx.stroke();
            });
        });
        ctx.restore();
    }

    function animate() {
        cancelAnim();
        state.progress = 0;
        cancelAnim = tween(780, (p) => { state.progress = p; draw(); });
    }

    function resize() {
        const rect = stage.getBoundingClientRect();
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        layout.w = Math.max(300, rect.width);
        layout.h = Math.max(240, rect.height);
        layout.padL = layout.w < 520 ? 58 : 78;
        canvas.width = Math.round(layout.w * dpr);
        canvas.height = Math.round(layout.h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        draw();
    }

    function showTooltip(idx, clientX, clientY) {
        const rect = stage.getBoundingClientRect();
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

        const relX = clientX - rect.left;
        const relY = clientY - rect.top;
        const ttW = tooltip.offsetWidth || 220;
        const ttH = tooltip.offsetHeight || 120;
        let left = relX + 16;
        if (left + ttW > rect.width - 10) left = relX - ttW - 16;
        const top = Math.max(10, Math.min(rect.height - ttH - 10, relY - ttH / 2));
        tooltip.style.left = `${Math.max(10, left)}px`;
        tooltip.style.top = `${top}px`;
        tooltip.classList.add('is-visible');
    }

    canvas.addEventListener('pointermove', (e) => {
        const r = canvas.getBoundingClientRect();
        const ratio = (e.clientX - r.left - layout.padL) / (layout.w - layout.padL - layout.padR);
        const idx = Math.max(0, Math.min(11, Math.round(ratio * 11)));
        if (idx !== state.hover) { state.hover = idx; draw(); }
        showTooltip(idx, e.clientX, e.clientY);
    });
    canvas.addEventListener('pointerleave', () => {
        state.hover = -1; draw(); tooltip.classList.remove('is-visible');
    });

    section.addEventListener('u:segmented-change', (e) => {
        const { name, value } = e.detail;
        if (name === 'series') {
            state.visible = Object.fromEntries(types.map((t) => [t, value === 'ALL' || value === t]));
            syncControls();
        }
        if (name === 'metric') { state.metric = value; updateLegend(); }
        animate();
    });

    legendChips.forEach((chip) => {
        chip.addEventListener('click', () => {
            const key = chip.dataset.uLegend;
            const visibleCount = Object.values(state.visible).filter(Boolean).length;
            if (state.visible[key] && visibleCount === 1) return; // toujours au moins une série
            state.visible[key] = !state.visible[key];
            syncControls(); animate();
        });
    });

    yearSelect?.addEventListener('change', () => { state.year = yearSelect.value; updateLegend(); animate(); });

    updateLegend();
    syncControls();
    resize();
    if ('ResizeObserver' in window) new ResizeObserver(resize).observe(stage);
    else window.addEventListener('resize', resize);

    if (section.classList.contains('is-visible')) animate();
    else section.addEventListener('u:revealed', animate, { once: true });
}
