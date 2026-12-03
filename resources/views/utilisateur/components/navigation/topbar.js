// Pastille de navigation qui glisse vers le lien survolé, puis revient sur l'onglet actif.
export function initTopbar(root = document) {
    const nav = root.querySelector('[data-u-nav]');
    if (!nav) return;
    const indicator = nav.querySelector('[data-u-nav-indicator]');
    const links = [...nav.querySelectorAll('.u-topbar__link')];
    const active = links.find((l) => l.classList.contains('is-active'));

    const moveTo = (link) => {
        if (!link) { indicator.style.setProperty('--o', 0); return; }
        indicator.style.setProperty('--x', `${link.offsetLeft}px`);
        indicator.style.setProperty('--w', `${link.offsetWidth}px`);
        indicator.style.setProperty('--o', 1);
    };

    links.forEach((l) => {
        l.addEventListener('pointerenter', () => moveTo(l));
        l.addEventListener('focus', () => moveTo(l));
    });
    nav.addEventListener('pointerleave', () => moveTo(active));
    window.addEventListener('resize', () => moveTo(active));
    // Après chargement des polices, les largeurs changent.
    (document.fonts?.ready || Promise.resolve()).then(() => moveTo(active));
    moveTo(active);
}
