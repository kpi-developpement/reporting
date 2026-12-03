// Parallax souris du fond + grille éclairée. Lissé (lerp) dans une seule boucle rAF.
import { prefersReducedMotion } from './motion.js';

export function initBackdrop(root = document) {
    const el = root.querySelector('[data-u-backdrop]');
    if (!el || prefersReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    const target = { x: window.innerWidth / 2, y: window.innerHeight / 3 };
    const pos = { ...target };
    let running = false;

    const loop = () => {
        pos.x += (target.x - pos.x) * 0.12;
        pos.y += (target.y - pos.y) * 0.12;
        el.style.setProperty('--gx', `${pos.x}px`);
        el.style.setProperty('--gy', `${pos.y}px`);
        el.style.setProperty('--px', ((pos.x / window.innerWidth) * 2 - 1).toFixed(3));
        el.style.setProperty('--py', ((pos.y / window.innerHeight) * 2 - 1).toFixed(3));
        if (Math.abs(target.x - pos.x) > 0.5 || Math.abs(target.y - pos.y) > 0.5) requestAnimationFrame(loop);
        else running = false;
    };

    window.addEventListener('pointermove', (e) => {
        target.x = e.clientX;
        target.y = e.clientY;
        if (!running) { running = true; requestAnimationFrame(loop); }
    }, { passive: true });
}
