{{-- Bande résumé : total cumulé des 3 types + barre de répartition. Suit le sélecteur de période. --}}
@props(['totals'])
@php
    $sum = array_sum(array_column($totals, 'net'));
    $sumBrut = array_sum(array_column($totals, 'brut'));
@endphp
<section {{ $attributes->merge(['class' => 'u-card u-summary u-reveal']) }} data-u-summary data-u-spotlight aria-label="Résumé de la période">
    <div class="u-summary__main">
        <span class="u-summary__eyebrow">Total cumulé · <span data-u-summary-period>{{ $totals[0]['periodLabel'] ?? '' }}</span></span>
        <div class="u-summary__amount"><x-ui::text.money :value="$sum" animate data-u-summary-net /></div>
        <span class="u-summary__brut">Brut : <x-ui::text.money :value="$sumBrut" data-u-summary-brut /></span>
    </div>

    <div class="u-summary__split">
        <div class="u-summary__bar" role="img" aria-label="Répartition par type">
            @foreach ($totals as $t)
                @php $pct = $sum > 0 ? $t['net'] / $sum * 100 : 0; @endphp
                <span class="u-summary__seg" data-type="{{ $t['type'] }}" data-u-summary-seg="{{ $t['type'] }}" style="--pct: {{ round($pct, 2) }}%"></span>
            @endforeach
        </div>
        <ul class="u-summary__legend">
            @foreach ($totals as $t)
                @php $pct = $sum > 0 ? $t['net'] / $sum * 100 : 0; @endphp
                <li data-type="{{ $t['type'] }}">
                    <span class="u-summary__dot" aria-hidden="true"></span>
                    <span class="u-summary__type">{{ $t['type'] }}</span>
                    <b class="u-num" data-u-summary-pct="{{ $t['type'] }}">{{ number_format($pct, 1, ',', ' ') }} %</b>
                </li>
            @endforeach
        </ul>
    </div>
</section>
