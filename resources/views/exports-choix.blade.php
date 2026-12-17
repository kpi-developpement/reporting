
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Reporting / Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg:#f3f6fc;
            --white:#fff;
            --ink-900:#0b1c3f;
            --ink-700:#33486e;
            --ink-500:#64789c;
            --ink-400:#8a9bb8;
            --line:#e3eaf6;
            --line-strong:#cfdaee;
            --navy:#0f2a66;
            --blue:#1d4ed8;
            --blue-50:#eff5ff;
            --blue-100:#dbe8ff;

            --kyntus-1:#1e40af;
            --kyntus-2:#3b82f6;
            --kyntus-soft:#eef4ff;

            --tesseo-1:#0f766e;
            --tesseo-2:#14b8a6;
            --tesseo-soft:#ecfdf9;

            --green:#059669;
            --green-soft:#ecfdf5;
            --rose:#e11d48;
        }

        * {
            box-sizing:border-box;
        }

        html,body {
            margin:0;
            min-height:100vh;
            background:var(--bg);
            color:var(--ink-900);
            font-family:'Inter',sans-serif;
            -webkit-font-smoothing:antialiased;
        }

        .bg {
            position:fixed;
            inset:0;
            z-index:0;
            pointer-events:none;
            background:
                radial-gradient(900px 500px at 8% -5%,rgba(59,130,246,.14),transparent 60%),
                radial-gradient(800px 500px at 100% 100%,rgba(20,184,166,.12),transparent 60%),
                linear-gradient(rgba(29,78,216,.045) 1px,transparent 1px),
                linear-gradient(90deg,rgba(29,78,216,.045) 1px,transparent 1px);
            background-size:auto,auto,48px 48px,48px 48px;
        }

        .shell {
            position:relative;
            z-index:2;
            width:100%;
            max-width:1100px;
            margin:0 auto;
            padding:18px 24px 30px;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        /* NAVIGATION */

        .topbar {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            flex-wrap:wrap;
            padding:12px 18px;
            margin-bottom:26px;
            background:rgba(255,255,255,.92);
            backdrop-filter:blur(14px);
            border:1px solid var(--line);
            border-radius:18px;
            box-shadow:0 10px 30px -14px rgba(15,42,102,.18);
        }

        .brand {
            display:flex;
            align-items:center;
            gap:12px;
            text-decoration:none;
        }

        .brand-ico {
            width:42px;
            height:42px;
            border-radius:12px;
            display:grid;
            place-items:center;
            color:#fff;
            font-size:17px;
            background:linear-gradient(135deg,var(--navy),var(--blue));
        }

        .brand-name {
            font-family:'Manrope',sans-serif;
            font-weight:800;
            font-size:17px;
            color:var(--ink-900);
        }

        .brand-sub {
            font-family:'JetBrains Mono',monospace;
            font-size:9.5px;
            letter-spacing:2px;
            color:var(--ink-400);
            text-transform:uppercase;
        }

        .nav {
            display:flex;
            align-items:center;
            gap:6px;
            flex-wrap:wrap;
        }

        .nav a {
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:9px 12px;
            border-radius:11px;
            font-size:12px;
            font-weight:600;
            color:var(--ink-700);
            text-decoration:none;
            transition:.2s;
            border:1px solid transparent;
        }

        .nav a:hover {
            background:var(--blue-50);
            color:var(--blue);
        }

        .nav a.active {
            background:var(--blue-50);
            color:var(--blue);
            border-color:var(--blue-100);
            box-shadow:inset 0 -2px 0 var(--blue);
        }

        .right {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .chip {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:7px 12px;
            border-radius:999px;
            background:#fff;
            border:1px solid var(--line);
            color:var(--ink-700);
            font-family:'JetBrains Mono',monospace;
            font-size:11px;
            font-weight:700;
        }

        .btn-logout {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:8px 14px;
            border-radius:999px;
            cursor:pointer;
            border:1px solid #fecdd3;
            background:#fff1f2;
            color:#be123c;
            font:700 12.5px 'Inter',sans-serif;
        }

        .btn-logout:hover {
            background:var(--rose);
            color:#fff;
        }

        /* DASHBOARD */

        .main-block {
            margin-top:clamp(8px,4vh,40px);
            margin-bottom:auto;
            padding-bottom:40px;
        }

        .stats {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:14px;
            margin-bottom:22px;
        }

        .stat {
            display:flex;
            align-items:center;
            gap:13px;
            padding:16px 18px;
            background:#fff;
            border:1px solid var(--line);
            border-radius:16px;
            box-shadow:0 10px 26px -18px rgba(15,42,102,.25);
            transition:.25s;
        }

        .stat:hover {
            transform:translateY(-3px);
            border-color:var(--blue-100);
        }

        .stat-ico {
            width:40px;
            height:40px;
            border-radius:12px;
            display:grid;
            place-items:center;
            font-size:16px;
            color:var(--blue);
            background:var(--blue-50);
            border:1px solid var(--blue-100);
            flex:none;
        }

        .stat b {
            display:block;
            font-family:'Manrope',sans-serif;
            font-size:19px;
            font-weight:800;
        }

        .stat span {
            font-size:11.5px;
            color:var(--ink-500);
        }

        .sec-head {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin:0 4px 14px;
        }

        .sec-head h3 {
            margin:0;
            font-family:'Manrope',sans-serif;
            font-size:15px;
            font-weight:800;
        }

        .sec-head small {
            font-family:'JetBrains Mono',monospace;
            font-size:10px;
            letter-spacing:1.4px;
            text-transform:uppercase;
            color:var(--ink-400);
        }

        /* CARDS */

        .soc-grid {
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:20px;
        }

        .soc {
            position:relative;
            display:flex;
            flex-direction:column;
            padding:28px 30px 26px;
            overflow:hidden;
            background:#fff;
            border:1px solid var(--line);
            border-radius:22px;
            text-decoration:none;
            color:inherit;
            box-shadow:0 12px 32px -18px rgba(15,42,102,.22);
            transition:.3s;
        }

        .soc::before {
            content:"";
            position:absolute;
            top:0;
            left:0;
            right:0;
            height:5px;
            background:linear-gradient(90deg,var(--s1),var(--s2));
        }

        .soc::after {
            content:"";
            position:absolute;
            right:-60px;
            top:-60px;
            width:220px;
            height:220px;
            border-radius:50%;
            background:radial-gradient(circle,var(--ss),transparent 70%);
            pointer-events:none;
        }

        a.soc:hover {
            transform:translateY(-6px);
            border-color:var(--s2);
            box-shadow:0 28px 50px -22px rgba(15,42,102,.35);
        }

        .soc.kyntus {
            --s1:#1e40af;
            --s2:#3b82f6;
            --ss:#eef4ff;
        }

        .soc.tesseo {
            --s1:#0f766e;
            --s2:#14b8a6;
            --ss:#ecfdf9;
        }

        .soc.ptt {
            --s1:#b45309;
            --s2:#f59e0b;
            --ss:#fff7ed;
        }

        /* PENALITES CARD */

        .soc.penalite {
            --s1:#7c3aed;
            --s2:#a78bfa;
            --ss:#f5f3ff;
        }

        .soc-top {
            position:relative;
            z-index:1;
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:18px;
        }

        .soc-ico {
            width:54px;
            height:54px;
            border-radius:16px;
            display:grid;
            place-items:center;
            font-size:22px;
            color:#fff;
            background:linear-gradient(135deg,var(--s1),var(--s2));
            box-shadow:0 12px 22px -10px var(--s1);
        }

        .access {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:5px 11px;
            border-radius:999px;
            font-family:'JetBrains Mono',monospace;
            font-size:10px;
            font-weight:700;
            letter-spacing:1px;
            text-transform:uppercase;
        }

        .access.on {
            background:var(--green-soft);
            color:var(--green);
            border:1px solid #a7f3d0;
        }

        .access.off {
            background:#f1f5f9;
            color:var(--ink-400);
            border:1px solid var(--line-strong);
        }

        .soc h2 {
            position:relative;
            z-index:1;
            margin:0 0 6px;
            font-family:'Manrope',sans-serif;
            font-weight:800;
            font-size:28px;
        }

        .soc-desc {
            position:relative;
            z-index:1;
            margin:0 0 22px;
            font-size:13px;
            color:var(--ink-500);
            line-height:1.6;
        }

        .soc-meta {
            display:flex;
            gap:8px;
            flex-wrap:wrap;
            margin:0 0 20px;
            position:relative;
            z-index:1;
        }

        .soc-meta span {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:5px 10px;
            border-radius:8px;
            background:#f5f8fd;
            border:1px solid var(--line);
            font-size:11.5px;
            font-weight:600;
            color:var(--ink-700);
        }

        .soc-meta i {
            color:var(--s2);
        }

        .soc-foot {
            position:relative;
            z-index:1;
            margin-top:auto;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            flex-wrap:wrap;
        }

        .last {
            font-size:12px;
            color:var(--ink-500);
        }

        .last b {
            color:var(--ink-700);
        }

        .open {
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:11px 18px;
            border-radius:12px;
            color:#fff;
            font-weight:700;
            font-size:13.5px;
            background:linear-gradient(135deg,var(--s1),var(--s2));
            box-shadow:0 10px 20px -10px var(--s1);
        }

        .soc.locked {
            opacity:.65;
            cursor:not-allowed;
            background:#f8fafc;
        }

        .soc.locked::before {
            background:var(--line-strong);
        }

        .soc.locked::after {
            display:none;
        }

        .soc.locked .soc-ico {
            background:#cbd5e1;
            box-shadow:none;
        }

        .soc.locked .open {
            background:#e2e8f0;
            color:#94a3b8;
            box-shadow:none;
        }

        .footer {
            margin-top:0;
            text-align:center;
            font-size:11.5px;
            color:var(--ink-400);
            font-family:'JetBrains Mono',monospace;
            letter-spacing:.6px;
        }

        .rise {
            opacity:0;
            transform:translateY(14px);
            animation:rise .6s cubic-bezier(.22,1,.36,1) forwards;
            animation-delay:var(--d,0ms);
        }

        @keyframes rise {
            to {
                opacity:1;
                transform:none;
            }
        }

        @media(max-width:900px) {
            .stats {
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:760px) {
            .shell {
                padding:12px 12px 40px;
            }

            .soc-grid {
                grid-template-columns:1fr;
            }

            .nav {
                display:none;
            }

            .chip.hide-sm {
                display:none;
            }
        }

        @media(max-width:480px) {
            .stats {
                grid-template-columns:1fr;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after {
                animation:none!important;
                transition:none!important;
            }

            .rise {
                opacity:1;
                transform:none;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $isAdmin = $user && $user->role === 'admin';

    $canKyntus = $isAdmin || ($user && ($user->can_kyntus ?? false));
    $canTesseo = $isAdmin || ($user && ($user->can_tesseo ?? false));

    // Route penalites.index est protégée par auth et access.
    $canPenalites = $user !== null;

    $roleLabel = [
        'admin' => 'Administrateur',
        'manager' => 'Manager'
    ][$user->role ?? ''] ?? 'Utilisateur';

    /* Kyntus et Tisseo */

    $last = [
        'kyntus' => null,
        'tesseo' => null
    ];

    $count = [
        'kyntus' => 0,
        'tesseo' => 0
    ];

    $monthCount = 0;

    try {
        $rows = \Illuminate\Support\Facades\DB::table('export_batches')
            ->selectRaw('societe, MAX(created_at) as last_at, COUNT(*) as n')
            ->groupBy('societe')
            ->get();

        foreach ($rows as $r) {
            $s = strtolower((string) $r->societe);

            if (array_key_exists($s, $last)) {
                $last[$s] = $r->last_at;
                $count[$s] = (int) $r->n;
            }
        }

        $monthCount = (int) \Illuminate\Support\Facades\DB::table('export_batches')
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

    } catch (\Throwable $e) {
        // Pas d'import disponible
    }

    /* PTT */

    $canPtt = $user && $user->is_active &&
        in_array($user->role, ['admin', 'viewer'], true);

    $pttCount = 0;
    $pttLast = null;

    if ($canPtt) {
        try {
            $pttCount = (int) \Illuminate\Support\Facades\DB::table('ptt_batches')->count();

            $pttLast = \Illuminate\Support\Facades\DB::table('ptt_batches')
                ->max('created_at');

        } catch (\Throwable $e) {
            // Table PTT indisponible
        }
    }

    /* PENALITES */

    $penaliteCount = 0;
    $penaliteLast = null;

    if ($canPenalites) {
        try {
            $penaliteCount = (int) \Illuminate\Support\Facades\DB::table('penalite_batches')->count();

            $penaliteLast = \Illuminate\Support\Facades\DB::table('penalite_batches')
                ->max('created_at');

        } catch (\Throwable $e) {
            // Table Pénalités indisponible
        }
    }

    $lastAny = collect($last)->filter()->sort()->last();

    $nbAccess = (int) $canKyntus + (int) $canTesseo;

    $fmt = fn ($d) => $d
        ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y à H:i')
        : '—';
@endphp

<div class="bg" aria-hidden="true"></div>

<div class="shell">

    <!-- TOPBAR -->

    <header class="topbar rise">

        <a class="brand" href="{{ url('/') }}">
            <span class="brand-ico">
                <i class="fa-solid fa-chart-column"></i>
            </span>

            <span>
                <div class="brand-name">Reporting</div>
                <div class="brand-sub">Dashboard</div>
            </span>
        </a>

        <nav class="nav">

            <a href="{{ url('/') }}" class="active">
                <i class="fa-solid fa-house"></i>
                Accueil
            </a>

            @if($canKyntus)
                <a href="{{ route('exports.index', ['societe' => 'kyntus']) }}">
                    <i class="fa-solid fa-building"></i>
                    Kyntus
                </a>
            @endif

            @if($canTesseo)
                <a href="{{ route('exports.index', ['societe' => 'tesseo']) }}">
                    <i class="fa-solid fa-city"></i>
                    Tisseo
                </a>
            @endif

            @if($canPtt)
                <a href="{{ route('ptt.index') }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    PTT
                </a>
            @endif

            @if($canPenalites)
                <a href="{{ route('penalites.index') }}">
                    <i class="fa-solid fa-gavel"></i>
                    Pénalités
                </a>
            @endif

            @if($isAdmin)
                <a href="{{ route('suivi.index', ['societe' => $canKyntus ? 'kyntus' : 'tesseo']) }}">
                    <i class="fa-solid fa-table-list"></i>
                    Suivi mensuel
                </a>
            @endif

            @if($isAdmin)
                <a href="{{ route('admin.users.index') }}">
                    <i class="fa-solid fa-users-gear"></i>
                    Utilisateurs
                </a>
            @endif

        </nav>

        <div class="right">

            <span class="chip hide-sm">
                <i class="fa-regular fa-user"></i>
                {{ strtoupper($roleLabel) }}
            </span>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf

                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-power-off"></i>
                    Déconnexion
                </button>
            </form>

        </div>
    </header>

    <!-- MAIN -->

    <div class="main-block">

        <!-- STATISTIQUES -->

        <section class="stats rise" style="--d:80ms">

            <div class="stat">
                <span class="stat-ico">
                    <i class="fa-solid fa-building-circle-check"></i>
                </span>

                <div>
                    <b>{{ $nbAccess }}</b>
                    <span>Société(s) accessible(s)</span>
                </div>
            </div>

            <div class="stat">
                <span class="stat-ico">
                    <i class="fa-solid fa-file-import"></i>
                </span>

                <div>
                    <b>{{ array_sum($count) }}</b>
                    <span>Imports au total</span>
                </div>
            </div>

            <div class="stat">
                <span class="stat-ico">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>

                <div>
                    <b>{{ $monthCount }}</b>
                    <span>Imports ce mois-ci</span>
                </div>
            </div>

            <div class="stat">
                <span class="stat-ico">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>

                <div>
                    <b style="font-size:14px;padding-top:3px">
                        {{ $fmt($lastAny) }}
                    </b>
                    <span>Dernier import</span>
                </div>
            </div>

        </section>

        <div class="sec-head rise" style="--d:110ms">
            <h3>Vos sociétés et applications</h3>
            <small>Sélectionnez pour ouvrir</small>
        </div>

        <!-- CARTES -->

        <section class="soc-grid">

            <!-- KYNTUS ET TISSEO -->

            @foreach ([
                'kyntus' => ['Kyntus', 'fa-building', $canKyntus],
                'tesseo' => ['Tisseo', 'fa-city', $canTesseo]
            ] as $key => [$label, $icon, $allowed])

                @if($allowed)
                    <a class="soc {{ $key }} rise"
                       style="--d:{{ $key === 'kyntus' ? 140 : 200 }}ms"
                       href="{{ route('exports.index', ['societe' => $key]) }}">
                @else
                    <div class="soc {{ $key }} locked rise"
                         style="--d:{{ $key === 'kyntus' ? 140 : 200 }}ms"
                         title="Accès non autorisé">
                @endif

                    <div class="soc-top">

                        <span class="soc-ico">
                            <i class="fa-solid {{ $icon }}"></i>
                        </span>

                        <span class="access {{ $allowed ? 'on' : 'off' }}">
                            <i class="fa-solid {{ $allowed ? 'fa-circle-check' : 'fa-lock' }}"></i>
                            {{ $allowed ? 'Accès autorisé' : 'Verrouillé' }}
                        </span>

                    </div>

                    <h2>{{ $label }}</h2>

                    <p class="soc-desc">
                        Exports RACC, SAV et PRESTA, contrôle qualité et évolution mensuelle.
                    </p>

                    <div class="soc-meta">
                        <span>
                            <i class="fa-solid fa-file-import"></i>
                            {{ $count[$key] }} import(s)
                        </span>

                        <span>
                            <i class="fa-solid fa-chart-line"></i>
                            Courbes mensuelles
                        </span>

                        <span>
                            <i class="fa-solid fa-shield-halved"></i>
                            Contrôle qualité
                        </span>
                    </div>

                    <div class="soc-foot">

                        <span class="last">
                            Dernier import :
                            <b>{{ $fmt($last[$key]) }}</b>
                        </span>

                        <span class="open">
                            @if($allowed)
                                Ouvrir <i class="fa-solid fa-arrow-right"></i>
                            @else
                                Accès refusé <i class="fa-solid fa-lock"></i>
                            @endif
                        </span>

                    </div>

                @if($allowed)
                    </a>
                @else
                    </div>
                @endif

            @endforeach

            <!-- CARTE PTT -->

            @if($canPtt)

                <a class="soc ptt rise"
                   style="--d:260ms"
                   href="{{ route('ptt.index') }}">

                    <div class="soc-top">

                        <span class="soc-ico">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </span>

                        <span class="access on">
                            <i class="fa-solid fa-circle-check"></i>
                            Accès autorisé
                        </span>

                    </div>

                    <h2>PTT</h2>

                    <p class="soc-desc">
                        Exports PTT par mois : injection, consultation, recherche exacte et montants.
                    </p>

                    <div class="soc-meta">

                        <span>
                            <i class="fa-solid fa-file-import"></i>
                            {{ $pttCount }} export(s)
                        </span>

                        <span>
                            <i class="fa-solid fa-calendar-days"></i>
                            Classement par mois
                        </span>

                        <span>
                            <i class="fa-solid fa-magnifying-glass"></i>
                            Recherche exacte
                        </span>

                    </div>

                    <div class="soc-foot">

                        <span class="last">
                            Dernier import :
                            <b>{{ $fmt($pttLast) }}</b>
                        </span>

                        <span class="open">
                            Ouvrir <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>

            @endif

            <!-- CARTE PENALITES -->

            @if($canPenalites)

                <a class="soc penalite rise"
                   style="--d:320ms"
                   href="{{ route('penalites.index') }}">

                    <div class="soc-top">

                        <span class="soc-ico">
                            <i class="fa-solid fa-gavel"></i>
                        </span>

                        <span class="access on">
                            <i class="fa-solid fa-circle-check"></i>
                            Accès autorisé
                        </span>

                    </div>

                    <h2>Pénalités</h2>

                    <p class="soc-desc">
                        Gestion des pénalités mensuelles, consultation des feuilles,
                        suivi annuel et export des données.
                    </p>

                    <div class="soc-meta">

                        <span>
                            <i class="fa-solid fa-file-import"></i>
                            {{ $penaliteCount }} import(s)
                        </span>

                        <span>
                            <i class="fa-solid fa-calendar-days"></i>
                            Suivi mensuel
                        </span>

                        <span>
                            <i class="fa-solid fa-chart-line"></i>
                            Suivi annuel
                        </span>

                    </div>

                    <div class="soc-foot">

                        <span class="last">
                            Dernier import :
                            <b>{{ $fmt($penaliteLast) }}</b>
                        </span>

                        <span class="open">
                            Ouvrir <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>

                </a>

            @endif

        </section>

    </div>

    <div class="footer">
        © {{ date('Y') }} · Reporting / Dashboard
    </div>

</div>

</body>
</html>
