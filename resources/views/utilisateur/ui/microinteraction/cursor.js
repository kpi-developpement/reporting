// Curseur : point immédiat + anneau qui suit avec retard ; grossit sur les éléments interactifs,
// passe en clair sur les cartes sombres. Désactivé au tactile et en reduced-motion.
import { prefersReducedMotion } from '../animation/motion.js';

const INTERACTIVE = 'a, button, select, input, label, [role="button"], [data-u-legend]';

export function initCursor(root = document) {
    const cursor = root.querySelector('[data-u-cursor]');
    if (!cursor || prefersReducedMotion() || !window.matchMedia('(pointer: fine)').matches) return;

    const target = { x: -100, y: -100 };
    const ring = { x: -100, y: -100 };

    window.addEventListener('pointermove', (e) => {
        target.x = e.clientX;
        target.y = e.clientY;
        cursor.style.setProperty('--x', `${e.clientX}px`);
        cursor.style.setProperty('--y', `${e.clientY}px`);
        cursor.classList.add('is-on');
        cursor.classList.toggle('is-hover', !!e.target.closest(INTERACTIVE));
        cursor.classList.toggle('is-dark', !!e.target.closest('.u-card--dark'));
    }, { passive: true });
    document.addEventListener('pointerleave', () => cursor.classList.remove('is-on'));
    window.addEventListener('pointerdown', () => cursor.classList.add('is-down'));
    window.addEventListener('pointerup', () => cursor.classList.remove('is-down'));

    const loop = () => {
        ring.x += (target.x - ring.x) * 0.18;
        ring.y += (target.y - ring.y) * 0.18;
        cursor.style.setProperty('--rx', `${ring.x}px`);
        cursor.style.setProperty('--ry', `${ring.y}px`);
        requestAnimationFrame(loop);
    };
    loop();
}
