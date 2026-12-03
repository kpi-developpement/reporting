{{-- Carte d'une société sur l'accueil. Lien si autorisée, bloc verrouillé sinon. --}}
@props(['societe'])
@php
    $tag = $societe['allowed'] ? 'a' : 'div';
    $href = $societe['allowed'] ? route('exports.index', ['societe' => $societe['key']]) : null;
@endphp
<{{ $tag }}
    @if ($societe['allowed']) data-u-fill data-u-magnetic="0.04" @endif
    @if ($href) href="{{ $href }}" @else aria-disabled="true" title="Accès non autorisé" @endif
    {{ $attributes->merge(['class' => 'u-card u-societe-card u-societe-card--'.$societe['key'].($societe['allowed'] ? '' : ' is-locked')]) }}>
    <span class="u-societe-card__watermark" aria-hidden="true">{{ $societe['label'] }}</span>
    <div class="u-societe-card__top">
        <span class="u-societe-card__icon" aria-hidden="true"><i class="fa-solid {{ $societe['icon'] }}"></i></span>
        @if ($societe['allowed'])
            <x-ui::text.badge variant="success" icon="fa-circle-check">Accès autorisé</x-ui::text.badge>
        @else
            <x-ui::text.badge variant="muted" icon="fa-lock">Verrouillé</x-ui::text.badge>
        @endif
    </div>

    <h3 class="u-societe-card__name">{{ $societe['label'] }}</h3>
    <p class="u-societe-card__desc">Exports RACC, SAV et PRESTA, contrôle qualité et évolution mensuelle.</p>

    <ul class="u-societe-card__meta">
        <li><i class="fa-solid fa-file-import" aria-hidden="true"></i>{{ $societe['imports'] }} import(s)</li>
        <li><i class="fa-solid fa-chart-line" aria-hidden="true"></i>Courbes mensuelles</li>
        <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Contrôle qualité</li>
    </ul>

    <div class="u-societe-card__foot">
        <span class="u-societe-card__last">Dernier import : <b>{{ $societe['lastImport'] }}</b></span>
        <span class="u-societe-card__cta">
            @if ($societe['allowed'])
                Ouvrir <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            @else
                Accès refusé <i class="fa-solid fa-lock" aria-hidden="true"></i>
            @endif
        </span>
    </div>
</{{ $tag }}>
