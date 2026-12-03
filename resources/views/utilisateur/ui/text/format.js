// Formats d'affichage partagés (montants en euros, version compacte).
const money = new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export const formatMoney = (n) => money.format(Number.isFinite(n) ? n : 0);

export function formatCompact(n) {
    if (n >= 1_000_000) return `${(n / 1_000_000).toFixed(1).replace('.', ',')} M€`;
    if (n >= 1_000) return `${Math.round(n / 1_000)} k€`;
    return `${Math.round(n)} €`;
}
