// Ajoute .is-visible aux éléments .u-reveal quand ils entrent à l'écran,
// puis émet l'événement `u:revealed` sur l'élément (utilisé par count-up, courbe…).
export function initReveal(root = document) {
    const items = root.querySelectorAll('.u-reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach(show);
        return;
    }

    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            show(entry.target);
            io.unobserve(entry.target);
        });
    }, { threshold: 0.08 });

    items.forEach((el) => io.observe(el));
}

function show(el) {
    el.classList.add('is-visible');
    el.dispatchEvent(new CustomEvent('u:revealed', { bubbles: false }));
}
