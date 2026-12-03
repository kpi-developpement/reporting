{{-- Carte « Contrôle qualité & Delta » d'un type (lecture seule pour l'utilisateur). --}}
@props(['quality', 'delay' => 0])
@php
    $q = $quality;
    $pct = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ',');
@endphp
<article class="u-card u-card--dark u-quality-card u-reveal" data-type="{{ $q['type'] }}" data-u-spotlight data-u-border-glow style="--d: {{ $delay }}ms">
    <span class="u-border-glow" aria-hidden="true"></span>
    <header class="u-quality-card__head">
        <x-ui::text.badge variant="type">{{ $q['type'] }}</x-ui::text.badge>
        @if ($q['available'] && $q['showCq'])
            <span class="u-quality-card__cq" title="Taux de contrôle qualité">
                <span class="u-quality-card__cq-ring" style="--p: {{ max(0, min(100, $q['cq'])) }}" aria-hidden="true"></span>
                CQ {{ $pct($q['cq']) }} %
            </span>
        @endif
    </header>

    @if ($q['available'])
        <dl class="u-quality-card__rows">
            <div class="u-quality-card__row"><dt>Total</dt><dd><x-ui::text.money :value="$q['total']" /></dd></div>
            @if ($q['showMateriel'])
                <div class="u-quality-card__row"><dt>Matériel</dt><dd><x-ui::text.money :value="$q['materiel']" /></dd></div>
                <div class="u-quality-card__row"><dt>Total − Matériel</dt><dd><x-ui::text.money :value="$q['totalMinusMateriel']" /></dd></div>
            @endif
            @if ($q['showCq'])
                <div class="u-quality-card__row"><dt>MT après CQ</dt><dd><x-ui::text.money :value="$q['mtApresCq']" /></dd></div>
            @endif
            <div class="u-quality-card__row"><dt>MT facturé</dt><dd><x-ui::text.money :value="$q['mtFacture']" /></dd></div>
        </dl>

        @php
            $state = $q['delta'] === null ? 'empty' : ($q['delta'] < 0 ? 'negative' : 'positive');
        @endphp
        <div class="u-quality-card__delta is-{{ $state }}">
            <span class="u-quality-card__delta-label">
                <i class="fa-solid {{ $state === 'negative' ? 'fa-arrow-trend-down' : ($state === 'positive' ? 'fa-arrow-trend-up' : 'fa-minus') }}" aria-hidden="true"></i>
                Delta
            </span>
            <x-ui::text.money :value="$q['delta']" :animate="$q['delta'] !== null" class="u-quality-card__delta-value" />
        </div>
    @else
        <div class="u-quality-card__empty">
            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
            <p>Aucun export <b>{{ $q['type'] }}</b> importé pour le calcul.</p>
        </div>
    @endif
</article>
