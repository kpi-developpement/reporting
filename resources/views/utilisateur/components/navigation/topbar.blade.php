{{-- Barre de navigation utilisateur. Props : access (UserAccess), active (home|kyntus|tesseo). --}}
@props(['access', 'active' => null])
@php
    $links = [['key' => 'home', 'label' => 'Accueil', 'icon' => 'fa-house', 'href' => route('exports.choix')]];
    foreach (\App\Services\Utilisateur\Societes::ALL as $key => $meta) {
        if ($access->can($key)) {
            $links[] = ['key' => $key, 'label' => $meta['label'], 'icon' => $meta['icon'], 'href' => route('exports.index', ['societe' => $key])];
        }
    }
@endphp
<header class="u-topbar u-rise">
    <a class="u-topbar__brand" data-u-magnetic="0.25" href="{{ route('exports.choix') }}" aria-label="Reporting — accueil">
        <span class="u-topbar__logo" aria-hidden="true"><i class="fa-solid fa-chart-column"></i></span>
        <span>
            <span class="u-topbar__name">Reporting</span>
            <span class="u-topbar__sub">Dashboard</span>
        </span>
    </a>

    <nav class="u-topbar__nav" aria-label="Navigation principale" data-u-nav>
        <span class="u-topbar__indicator" data-u-nav-indicator aria-hidden="true"></span>
        @foreach ($links as $link)
            <a href="{{ $link['href'] }}"
               class="u-topbar__link {{ $active === $link['key'] ? 'is-active' : '' }}"
               @if ($active === $link['key']) aria-current="page" @endif>
                <i class="fa-solid {{ $link['icon'] }}" aria-hidden="true"></i>{{ $link['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="u-topbar__right">
        <span class="u-topbar__user">
            <span class="u-topbar__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($access->displayName, 0, 1)) }}</span>
            <span class="u-topbar__who">
                <span class="u-topbar__who-name">{{ $access->displayName }}</span>
                <span class="u-topbar__who-role">{{ $access->roleLabel }}</span>
            </span>
        </span>
        <form action="{{ route('logout') }}" method="POST" class="u-topbar__logout-form">
            @csrf
            <button type="submit" class="u-topbar__logout u-press" data-u-magnetic="0.3" title="Déconnexion">
                <i class="fa-solid fa-power-off" aria-hidden="true"></i><span>Déconnexion</span>
            </button>
        </form>
    </div>
</header>
