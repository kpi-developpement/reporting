{{-- Titre de section avec icône et texte d'aide à droite. --}}
@props(['icon' => null, 'title', 'hint' => null])
<div {{ $attributes->merge(['class' => 'u-section-title']) }}>
    <h2 class="u-section-title__text">
        @if ($icon)<i class="fa-solid {{ $icon }}" aria-hidden="true"></i>@endif
        <span>{{ $title }}</span>
    </h2>
    @if ($hint)<small class="u-section-title__hint">{{ $hint }}</small>@endif
</div>
