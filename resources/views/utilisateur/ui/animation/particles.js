// Constellation de particules en fond (canvas).
// Optimisé : distances au carré, un seul tracé par frame pour toutes les lignes,
// 30 fps max, pause quand l'onglet est caché ou la page scrolle vite.
import { prefersReducedMotion } from './motion.js';

const LINK = 120;
const LINK2 = LINK * LINK;
const FRAME_MS = 1000 / 30;

export function initParticles(root = document) {
    const canvas = root.querySelector('[data-u-particles]');
    if (!canvas || prefersReducedMotion()) return;
    // Mobile / tactile : le canvas est masqué en CSS, on n'allume même pas la boucle.
    if (window.matchMedia('(max-width: 760px), (pointer: coarse)').matches) return;

    const ctx = canvas.getContext('2d', { alpha: true });
    // Couleur = teinte de la page (indigo, ou émeraude sur Tesseo).
    const tint = getComputedStyle(document.body).getPropertyValue('--u-tint-1-rgb').trim() || '99 102 241';
    const LINE = `rgb(${tint} / 0.12)`;
    const DOT = `rgb(${tint} / 0.32)`;
    const mouse = { x: -9999, y: -9999 };
    let w = 0, h = 0, nodes = [], frameId = null, last = 0;

    const resize = () => {
        w = canvas.width = innerWidth;
        h = canvas.height = innerHeight;
        const count = Math.min(38, Math.max(16, Math.floor((w * h) / 42000)));
        nodes = Array.from({ length: count }, () => ({
            x: Math.random() * w, y: Math.random() * h,
            vx: (Math.random() - 0.5) * 0.5, vy: (Math.random() - 0.5) * 0.5,
        }));
    };

    const draw = (now) => {
        frameId = requestAnimationFrame(draw);
        if (now - last < FRAME_MS) return;
        last = now;

        ctx.clearRect(0, 0, w, h);
        ctx.beginPath();
        for (let i = 0; i < nodes.length; i++) {
            const p = nodes[i];
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > w) p.vx *= -1;
            if (p.y < 0 || p.y > h) p.vy *= -1;

            const dx = p.x - mouse.x, dy = p.y - mouse.y;
            const dm = dx * dx + dy * dy;
            if (dm < 16900 && dm > 1) { const d = Math.sqrt(dm); p.x += (dx / d) * 1.2; p.y += (dy / d) * 1.2; }

            for (let j = i + 1; j < nodes.length; j++) {
                const q = nodes[j];
                const ex = p.x - q.x, ey = p.y - q.y;
                if (ex * ex + ey * ey < LINK2) { ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y); }
            }
        }
        ctx.strokeStyle = LINE;
        ctx.lineWidth = 1;
        ctx.stroke();

        ctx.beginPath();
        for (const p of nodes) { ctx.moveTo(p.x + 1.6, p.y); ctx.arc(p.x, p.y, 1.6, 0, Math.PI * 2); }
        ctx.fillStyle = DOT;
        ctx.fill();
    };

    const start = () => { if (!frameId) frameId = requestAnimationFrame(draw); };
    const stop = () => { cancelAnimationFrame(frameId); frameId = null; };

    addEventListener('resize', resize);
    addEventListener('pointermove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }, { passive: true });
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

    // Pendant un scroll, on fige les particules pour laisser tout le budget au défilement.
    let scrollTimer = null;
    addEventListener('scroll', () => {
        stop();
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(start, 140);
    }, { passive: true });

    resize();
    start();
}
