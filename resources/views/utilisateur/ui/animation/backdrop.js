// Parallax des halos + « lampe » qui suit la souris.
// Une seule boucle rAF, qui s'arrête dès que tout est immobile (0 coût au repos).
import { prefersReducedMotion } from './motion.js';

export function initBackdrop(root = document) {
    const el = root.querySelector('[data-u-backdrop]');
    if (!el || prefersReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    const lamp = el.querySelector('[data-u-backdrop-lamp]');
    const blobs = [...el.querySelectorAll('[data-depth]')].map((b) => ({ el: b, depth: parseFloat(b.dataset.depth) }));
    const target = { x: innerWidth / 2, y: innerHeight / 3 };
    const pos = { ...target };
    let running = false;
    let lastBlobUpdate = 0;

    const loop = (now) => {
        pos.x += (target.x - pos.x) * 0.16;
        pos.y += (target.y - pos.y) * 0.16;
        lamp.style.transform = `translate3d(${pos.x}px, ${pos.y}px, 0)`;

        // Les halos ont une transition CSS : on ne les met à jour que ~8 fois/s.
        if (now - lastBlobUpdate > 120) {
            lastBlobUpdate = now;
            const nx = (target.x / innerWidth) * 2 - 1;
            const ny = (target.y / innerHeight) * 2 - 1;
            blobs.forEach((b) => { b.el.style.translate = `${(nx * b.depth).toFixed(1)}px ${(ny * b.depth).toFixed(1)}px`; });
        }

        if (Math.abs(target.x - pos.x) > 0.3 || Math.abs(target.y - pos.y) > 0.3) requestAnimationFrame(loop);
        else running = false;
    };

    addEventListener('pointermove', (e) => {
        target.x = e.clientX;
        target.y = e.clientY;
        el.classList.add('is-pointer');
        if (!running) { running = true; requestAnimationFrame(loop); }
    }, { passive: true });
    document.documentElement.addEventListener('pointerleave', () => el.classList.remove('is-pointer'));
}
