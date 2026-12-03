// Met à jour --mx / --my (halo data-u-spotlight, remplissage data-u-fill) et incline la carte si data-u-tilt.
import { prefersReducedMotion } from '../animation/motion.js';

export function initSpotlight(root = document) {
    const reduced = prefersReducedMotion();
    root.querySelectorAll('[data-u-spotlight], [data-u-fill]').forEach((card) => {
        const tilt = card.hasAttribute('data-u-tilt') && !reduced;
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const x = e.clientX - r.left;
            const y = e.clientY - r.top;
            card.style.setProperty('--mx', `${x}px`);
            card.style.setProperty('--my', `${y}px`);
            if (tilt) {
                const rx = ((y / r.height) - 0.5) * -4;
                const ry = ((x / r.width) - 0.5) * 4;
                card.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
            }
        });
        card.addEventListener('pointerleave', () => { if (tilt) card.style.transform = ''; });
    });
}
