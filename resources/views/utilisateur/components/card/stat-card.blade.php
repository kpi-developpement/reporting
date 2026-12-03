{{-- Petite carte statistique (icône + valeur + libellé). --}}
@props(['icon', 'value', 'label', 'compact' => false])
<div {{ $attributes->merge(['class' => 'u-card u-stat-card']) }}>
    <span class="u-stat-card__icon" aria-hidden="true"><i class="fa-solid {{ $icon }}"></i></span>
    <div class="u-stat-card__body">
        <b class="u-stat-card__value u-num {{ $compact ? 'is-compact' : '' }}">{{ $value }}</b>
        <span class="u-stat-card__label">{{ $label }}</span>
    </div>
</div>
