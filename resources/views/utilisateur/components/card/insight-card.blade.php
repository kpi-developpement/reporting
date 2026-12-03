{{-- « Points clés » : phrases calculées automatiquement pour la période choisie
     (type en tête, plus forte évolution, taux net/brut, meilleur mois, rang du mois…).
     Remplie par insight-card.js ; suit u:period-change. --}}
@props(['delay' => 0])
<aside {{ $attributes->merge(['class' => 'u-insights u-reveal']) }} data-u-insights data-u-border-glow style="--d: {{ $delay }}ms" aria-labelledby="u-insights-title">
    <span class="u-border-glow" aria-hidden="true"></span>
    <header class="u-insights__head">
        <span class="u-insights__icon" aria-hidden="true"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
        <span class="u-insights__heading">
            <b id="u-insights-title">Points clés</b>
            <small data-u-insights-period>—</small>
        </span>
    </header>
    <ol class="u-insights__list" data-u-insights-list aria-live="polite"></ol>
    <footer class="u-insights__foot">
        <i class="fa-solid fa-bolt" aria-hidden="true"></i> Calculé à partir des exports importés.
    </footer>
</aside>
