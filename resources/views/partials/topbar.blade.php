{{-- Barre de navigation commune (Accueil, Kyntus, Tisseo, PTT, Pénalités, Suivi mensuel, Utilisateurs). Usage : @include('partials.topbar') --}}
@php
    $tbUser    = auth()->user();
    $tbIsAdmin = $tbUser && $tbUser->role === 'admin';
    $tbKyntus  = $tbIsAdmin || ($tbUser && ($tbUser->can_kyntus ?? false));
    $tbTesseo  = $tbIsAdmin || ($tbUser && ($tbUser->can_tesseo ?? false));
    $tbRole    = ['admin' => 'Administrateur', 'manager' => 'Manager'][$tbUser->role ?? ''] ?? 'Utilisateur';

    // société courante pour le lien « Suivi mensuel »
    $tbSoc = in_array(request('societe'), ['kyntus', 'tesseo'], true) ? request('societe') : ($tbKyntus ? 'kyntus' : 'tesseo');

    // onglet actif : passé en paramètre (home | kyntus | tesseo | ptt | penalites | suivi | users) ou détecté automatiquement
    $tbActive = $active ?? null;
    if (!$tbActive) {
        if (request()->routeIs('suivi.*')) {
            $tbActive = 'suivi';
        } elseif (request()->routeIs('ptt.*')) {
            $tbActive = 'ptt';
        } elseif (request()->routeIs('penalites.*')) {
            $tbActive = 'penalites';
        } elseif (request()->routeIs('admin.users.*')) {
            $tbActive = 'users';
        } elseif (request()->routeIs('exports.*')) {
            $tbActive = request('societe') === 'tesseo' ? 'tesseo' : (request('societe') === 'kyntus' ? 'kyntus' : null);
        } elseif (request()->is('/')) {
            $tbActive = 'home';
        }
    }
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .tb-shell{--tb-white:#fff;--tb-ink-900:#0b1c3f;--tb-ink-700:#33486e;--tb-ink-400:#8a9bb8;--tb-line:#e3eaf6;--tb-navy:#0f2a66;--tb-blue:#1d4ed8;--tb-blue-50:#eff5ff;--tb-blue-100:#dbe8ff;--tb-rose:#e11d48;
        position:relative;z-index:50;max-width:1100px;margin:0 auto;padding:18px 24px 0;font-family:'Inter',-apple-system,'Segoe UI',sans-serif}
    .tb-shell *{box-sizing:border-box}
    .tb-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:12px 18px;margin-bottom:26px;
        background:rgba(255,255,255,.92);backdrop-filter:blur(14px);border:1px solid var(--tb-line);border-radius:18px;box-shadow:0 10px 30px -14px rgba(15,42,102,.18);
        opacity:0;transform:translateY(14px);animation:tb-rise .6s cubic-bezier(.22,1,.36,1) forwards}
    @keyframes tb-rise{to{opacity:1;transform:none}}
    .tb-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
    .tb-brand-ico{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;color:#fff;font-size:17px;background:linear-gradient(135deg,var(--tb-navy),var(--tb-blue));box-shadow:0 8px 18px -6px rgba(29,78,216,.5)}
    .tb-brand-name{font-family:'Manrope',sans-serif;font-weight:800;font-size:17px;letter-spacing:.6px;color:var(--tb-ink-900);line-height:1.1}
    .tb-brand-sub{font-family:'JetBrains Mono',monospace;font-size:9.5px;letter-spacing:2px;color:var(--tb-ink-400);text-transform:uppercase;margin-top:3px}
    .tb-nav{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
    .tb-nav a{display:inline-flex;align-items:center;gap:8px;padding:9px 15px;border-radius:11px;font-size:13px;font-weight:600;color:var(--tb-ink-700);text-decoration:none;transition:.2s;border:1px solid transparent}
    .tb-nav a:hover{background:var(--tb-blue-50);color:var(--tb-blue);transform:none}
    .tb-nav a.active{background:var(--tb-blue-50);color:var(--tb-blue);border-color:var(--tb-blue-100);box-shadow:inset 0 -2px 0 var(--tb-blue)}
    .tb-right{display:flex;align-items:center;gap:10px}
    .tb-chip{display:inline-flex;align-items:center;gap:7px;padding:7px 12px;border-radius:999px;background:var(--tb-white);border:1px solid var(--tb-line);color:var(--tb-ink-700);font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:700;letter-spacing:.4px;white-space:nowrap}
    .tb-logout{display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border-radius:999px;cursor:pointer;border:1px solid #fecdd3;background:#fff1f2;color:#be123c;font:700 12.5px 'Inter',sans-serif;transition:.2s}
    .tb-logout:hover{background:var(--tb-rose);border-color:var(--tb-rose);color:#fff}
    @media(max-width:760px){.tb-shell{padding:12px 12px 0}.tb-nav{display:none}.tb-chip{display:none}}
    @media(prefers-reduced-motion:reduce){.tb-bar{animation:none;opacity:1;transform:none}}
</style>

<div class="tb-shell" @isset($tbMax) style="max-width:{{ (int) $tbMax }}px" @endisset>
    <header class="tb-bar">
        <a class="tb-brand" href="{{ url('/') }}">
            <span class="tb-brand-ico"><i class="fa-solid fa-chart-column"></i></span>
            <span>
                <div class="tb-brand-name">Reporting</div>
                <div class="tb-brand-sub">Dashboard</div>
            </span>
        </a>

        <nav class="tb-nav">
            <a href="{{ url('/') }}" class="{{ $tbActive === 'home' ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Accueil</a>
            @if($tbKyntus)
                <a href="{{ route('exports.index', ['societe' => 'kyntus']) }}" class="{{ $tbActive === 'kyntus' ? 'active' : '' }}"><i class="fa-solid fa-building"></i> Kyntus</a>
            @endif
            @if($tbTesseo)
                <a href="{{ route('exports.index', ['societe' => 'tesseo']) }}" class="{{ $tbActive === 'tesseo' ? 'active' : '' }}"><i class="fa-solid fa-city"></i> Tisseo</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('ptt.index'))
                <a href="{{ route('ptt.index') }}" class="{{ $tbActive === 'ptt' ? 'active' : '' }}"><i class="fa-solid fa-folder-open"></i> PTT</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('penalites.index'))
                <a href="{{ route('penalites.index') }}" class="{{ $tbActive === 'penalites' ? 'active' : '' }}"><i class="fa-solid fa-gavel"></i> Pénalités</a>
            @endif
            @if($tbIsAdmin)
                <a href="{{ route('suivi.index', ['societe' => $tbSoc]) }}" class="{{ $tbActive === 'suivi' ? 'active' : '' }}"><i class="fa-solid fa-table-list"></i> Suivi mensuel</a>
            @endif
            @if($tbIsAdmin)
                <a href="{{ route('admin.users.index') }}" class="{{ $tbActive === 'users' ? 'active' : '' }}"><i class="fa-solid fa-users-gear"></i> Utilisateurs</a>
            @endif
        </nav>

        <div class="tb-right">
            <span class="tb-chip"><i class="fa-regular fa-user"></i> {{ strtoupper($tbRole) }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="tb-logout"><i class="fa-solid fa-power-off"></i> Déconnexion</button>
            </form>
        </div>
    </header>
</div>