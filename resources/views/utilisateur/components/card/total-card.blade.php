{{-- Carte KPI d'un type (total net, total brut au clic, mini-courbe des 12 mois).
     Réagit à l'événement u:period-change émis par <x-u::input.period-picker>. --}}
@props(['total', 'delay' => 0])
<article class="u-card u-card--dark u-total-card u-reveal"
         data-type="{{ $total['type'] }}"
         data-u-total-card
         data-u-spotlight data-u-tilt data-u-border-glow data-u-shine
         style="--d: {{ $delay }}ms">
    <span class="u-border-glow" aria-hidden="true"></span>
    <span class="u-shine" aria-hidden="true"></span>
    <header class="u-total-card__head">
        <x-ui::text.badge variant="type">{{ $total['type'] }}</x-ui::text.badge>
        <button type="button" class="u-total-card__toggle u-press" data-u-total-toggle data-u-ripple aria-pressed="false">
            <i class="fa-regular fa-eye" aria-hidden="true"></i><span>Brut + Net</span>
        </button>
    </header>

    <div class="u-total-card__label" data-u-total-label>TOTAL NET · {{ $total['periodLabel'] }}</div>
    <div class="u-total-card__amount" data-u-total-amount>
        <x-ui::text.money :value="$total['net']" animate data-u-total-net />
    </div>

    <div class="u-total-card__brut" data-u-total-brut-panel aria-hidden="true">
        <div class="u-total-card__brut-label" data-u-total-brut-label>TOTAL BRUT · {{ $total['periodLabel'] }}</div>
        <div class="u-total-card__brut-amount">
            <x-ui::text.money :value="$total['brut']" data-u-total-brut />
        </div>
    </div>

    <x-u::chart.sparkline :type="$total['type']" class="u-total-card__spark" />
</article>
