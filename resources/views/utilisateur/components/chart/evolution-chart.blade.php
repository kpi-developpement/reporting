{{-- Grande courbe « Évolution mensuelle » (canvas). Props : types, years, defaultYear. --}}
@props(['types', 'years', 'defaultYear', 'delay' => 0])
@php
    $colors = ['RACC' => 'var(--u-racc)', 'SAV' => 'var(--u-sav)', 'PRESTA' => 'var(--u-presta)'];
    $seriesOptions = [['value' => 'ALL', 'label' => 'Tous']];
    foreach ($types as $t) {
        $seriesOptions[] = ['value' => $t, 'label' => $t, 'swatch' => $colors[$t] ?? 'var(--u-blue)'];
    }
@endphp
<section class="u-card u-card--dark u-evolution u-reveal" data-type="CHART" data-u-evolution data-u-border-glow style="--d: {{ $delay }}ms">
    <span class="u-border-glow" aria-hidden="true"></span>
    <header class="u-evolution__head">
        <div>
            <h2 class="u-evolution__title"><i class="fa-solid fa-chart-area" aria-hidden="true"></i> Évolution mensuelle par catégorie</h2>
            <p class="u-evolution__sub">Comparez RACC, SAV et PRESTA de M01 à M12, ou isolez un type d'export.</p>
        </div>
        <div class="u-evolution__controls">
            <x-u::input.segmented name="series" label="Séries affichées" :options="$seriesOptions" />
            <x-u::input.segmented name="metric" label="Mesure" :options="[['value' => 'total', 'label' => 'Total net'], ['value' => 'brut', 'label' => 'Total brut']]" />
            <x-u::input.select label="Année" data-u-evolution-year
                               :options="array_combine($years, $years)" :selected="$defaultYear" />
        </div>
    </header>

    <div class="u-evolution__legend" role="group" aria-label="Afficher / masquer une série">
        @foreach ($types as $t)
            <button type="button" class="u-evolution__chip u-press" data-u-legend="{{ $t }}" aria-pressed="true">
                <span class="u-evolution__chip-line" style="--c: {{ $colors[$t] ?? 'var(--u-blue)' }}" aria-hidden="true"></span>
                <span>{{ $t }}</span>
                <span class="u-evolution__chip-sum" data-u-legend-sum="{{ $t }}">0 €</span>
            </button>
        @endforeach
    </div>

    <div class="u-evolution__stage" data-u-evolution-stage>
        <canvas class="u-evolution__canvas" data-u-evolution-canvas role="img" aria-label="Courbe d'évolution mensuelle des totaux par type d'export"></canvas>
        <div class="u-evolution__tooltip" data-u-evolution-tooltip aria-hidden="true"></div>
    </div>
</section>
