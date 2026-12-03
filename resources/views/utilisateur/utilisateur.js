// Point d'entrée JS de l'interface utilisateur (compilé par Vite).
// Chaque composant expose une fonction init*() ; on les branche ici.
import { initParticles } from './ui/animation/particles.js';
import { initReveal } from './ui/animation/reveal.js';
import { initCountUp } from './ui/animation/count-up.js';
import { initRipple } from './ui/microinteraction/ripple.js';
import { initSpotlight } from './ui/microinteraction/spotlight.js';
import { initAlerts } from './components/feedback/alert.js';
import { initSegmented } from './components/input/segmented.js';
import { initPeriodPicker } from './components/input/period-picker.js';
import { initTotalCards } from './components/card/total-card.js';
import { initSparklines } from './components/chart/sparkline.js';
import { initEvolutionChart } from './components/chart/evolution-chart.js';

function readPageData() {
    const el = document.getElementById('u-page-data');
    if (!el) return {};
    try { return JSON.parse(el.textContent || '{}'); } catch { return {}; }
}

function boot() {
    const data = readPageData();

    // Micro-interactions & fond
    initParticles();
    initRipple();
    initSpotlight();
    initAlerts();

    // Composants (abonnés aux événements avant le reveal)
    initSegmented();
    initPeriodPicker();
    initTotalCards(document, data);
    initSparklines(document, data);
    initEvolutionChart(document, data);
    initCountUp();

    // En dernier : déclenche les apparitions (et donc count-up / tracés).
    initReveal();
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
