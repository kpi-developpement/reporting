{{-- Bloc héros des montants : total cumulé (compteur à rouleaux), tendance, brut,
     anneau de répartition et légende détaillée. Suit le sélecteur de période. --}}
@props(['totals'])
@php
    $sum = array_sum(array_column($totals, 'net'));
    $sumBrut = array_sum(array_column($totals, 'brut'));
@endphp
<section {{ $attributes->merge(['class' => 'u-kpi u-reveal']) }} data-u-summary data-u-border-glow aria-label="Résumé de la période">
    <span class="u-border-glow" aria-hidden="true"></span>
    <span class="u-kpi__orb u-kpi__orb--1" aria-hidden="true"></span>
    <span class="u-kpi__orb u-kpi__orb--2" aria-hidden="true"></span>

    <div class="u-kpi__main">
        <span class="u-kpi__eyebrow">
            <span class="u-kpi__eyebrow-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></span>
            Total net cumulé · <span data-u-summary-period>{{ $totals[0]['periodLabel'] ?? '' }}</span>
        </span>
        <div class="u-kpi__amount">
            <x-ui::text.odometer :value="$sum" data-u-summary-net />
        </div>
        <div class="u-kpi__meta">
            <x-ui::text.trend data-u-summary-trend />
            <span class="u-kpi__brut">Brut <b><x-ui::text.money :value="$sumBrut" data-u-summary-brut /></b></span>
            <span class="u-kpi__brut">Écart <b><x-ui::text.money :value="$sumBrut - $sum" data-u-summary-gap /></b></span>
        </div>
    </div>

    <div class="u-kpi__split">
        <x-u::chart.donut :items="array_map(fn ($t) => ['type' => $t['type'], 'value' => $t['net']], $totals)" />
        <ul class="u-kpi__legend">
            @foreach ($totals as $t)
                @php $pct = $sum > 0 ? $t['net'] / $sum * 100 : 0; @endphp
                <li class="u-kpi__row" data-type="{{ $t['type'] }}" data-u-summary-row="{{ $t['type'] }}">
                    <span class="u-kpi__row-icon" aria-hidden="true"><i class="fa-solid {{ $t['icon'] }}"></i></span>
                    <span class="u-kpi__row-name">
                        <b>{{ $t['type'] }}</b>
                        <small>{{ $t['label'] }}</small>
                    </span>
                    <span class="u-kpi__row-values">
                        <b class="u-num" data-u-summary-amount="{{ $t['type'] }}"><x-ui::text.money :value="$t['net']" /></b>
                        <small class="u-num" data-u-summary-pct="{{ $t['type'] }}">{{ number_format($pct, 1, ',', ' ') }} %</small>
                    </span>
                    <span class="u-kpi__row-bar" aria-hidden="true"><span style="--p: {{ round($pct / 100, 4) }}" data-u-summary-bar="{{ $t['type'] }}"></span></span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
