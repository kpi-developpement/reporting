// Réseau de particules en fond, qui s'écarte du curseur.
// Se met en pause quand l'onglet est caché ; désactivé si reduced-motion.
import { prefersReducedMotion } from './motion.js';

export function initParticles(root = document) {
    const canvas = root.querySelector('[data-u-particles]');
    if (!canvas || prefersReducedMotion()) return;

    const ctx = canvas.getContext('2d');
    const mouse = { x: -9999, y: -9999, active: false };
    let width = 0;
    let height = 0;
    let nodes = [];
    let frameId = null;

    const resize = () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        const count = Math.min(50, Math.max(20, Math.floor((width * height) / 30000)));
        nodes = Array.from({ length: count }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.32,
            vy: (Math.random() - 0.5) * 0.32,
            r: Math.random() * 1.6 + 1,
        }));
    };

    const draw = () => {
        ctx.clearRect(0, 0, width, height);
        for (let i = 0; i < nodes.length; i++) {
            const p = nodes[i];
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < 0 || p.x > width) p.vx *= -1;
            if (p.y < 0 || p.y > height) p.vy *= -1;

            if (mouse.active) {
                const dx = p.x - mouse.x;
                const dy = p.y - mouse.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 130 && dist > 1) {
                    const push = (130 - dist) / 130;
                    p.x += (dx / dist) * push;
                    p.y += (dy / dist) * push;
                }
            }

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(37, 99, 235, 0.24)';
            ctx.fill();

            for (let j = i + 1; j < nodes.length; j++) {
                const q = nodes[j];
                const d = Math.hypot(p.x - q.x, p.y - q.y);
                if (d < 130) {
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(q.x, q.y);
                    ctx.strokeStyle = `rgba(59, 130, 246, ${(1 - d / 130) * 0.12})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }
        }
        frameId = requestAnimationFrame(draw);
    };

    window.addEventListener('resize', resize);
    window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; mouse.active = true; });
    window.addEventListener('mouseleave', () => { mouse.active = false; });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) { cancelAnimationFrame(frameId); frameId = null; }
        else if (!frameId) draw();
    });

    resize();
    draw();
}
