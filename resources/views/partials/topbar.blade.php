{{-- Barre de navigation latérale commune (Bleu Professionnel · Boutons Blancs · Dark/Light Mode). Usage : @include('partials.topbar') --}}
<script>
    (function () {
        try {
            var savedTheme = localStorage.getItem('dashboard_theme');
            if (savedTheme === 'dark' || savedTheme === 'light') {
                document.documentElement.setAttribute('data-theme', savedTheme);
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        } catch (e) {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
</script>

@php
    $tbUser    = auth()->user();
    $tbIsAdmin = $tbUser && $tbUser->role === 'admin';
    $tbKyntus  = $tbIsAdmin || ($tbUser && ($tbUser->can_kyntus ?? false));
    $tbTesseo  = $tbIsAdmin || ($tbUser && ($tbUser->can_tesseo ?? false));
    $tbRole    = ['admin' => 'Administrateur', 'manager' => 'Manager'][$tbUser->role ?? ''] ?? 'Utilisateur';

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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    /* Décalage automatique du contenu sur toutes les pages */
    @media (min-width: 781px) {
        body {
            padding-left: 108px;
        }
    }

    @media (max-width: 780px) {
        body {
            padding-bottom: 92px;
        }
    }

    .tb-sidebar {
        --tb-navy-top: #0e264d;
        --tb-navy-bot: #091834;
        --tb-border: rgba(147, 197, 253, 0.24);
        --tb-w: 76px;

        position: fixed;
        top: 18px;
        bottom: 18px;
        left: 18px;
        width: var(--tb-w);
        z-index: 90;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        padding: 14px 10px;
        font-family: 'Inter', -apple-system, 'Segoe UI', sans-serif;
        background: linear-gradient(180deg, var(--tb-navy-top) 0%, var(--tb-navy-bot) 100%);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--tb-border);
        border-radius: 24px;
        box-shadow:
            0 24px 55px -16px rgba(9, 24, 52, 0.58),
            inset 0 1px 0 rgba(255, 255, 255, 0.14);
        box-sizing: border-box;
        opacity: 0;
        transform: translateX(-20px);
        animation: tb-slide-in 0.55s cubic-bezier(.22, 1, .36, 1) forwards;
        transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
    }

    html[data-theme="dark"] .tb-sidebar {
        background: linear-gradient(180deg, #0b1c3c 0%, #050c1a 100%);
        border-color: rgba(96, 165, 250, 0.3);
        box-shadow:
            0 28px 60px -16px rgba(0, 0, 0, 0.78),
            0 0 28px -12px rgba(37, 99, 235, 0.38),
            inset 0 1px 0 rgba(147, 197, 253, 0.18);
    }

    .tb-sidebar * {
        box-sizing: border-box;
    }

    @keyframes tb-slide-in {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes tb-flash-blue {
        0%   { box-shadow: 0 0 0 0 rgba(96, 165, 250, 0.95), 0 0 24px 3px rgba(37, 99, 235, 0.9); }
        100% { box-shadow: 0 0 0 14px rgba(96, 165, 250, 0), 0 0 28px 2px rgba(37, 99, 235, 0.25); }
    }

    @keyframes tb-flash-rose {
        0%   { box-shadow: 0 0 0 0 rgba(251, 113, 133, 0.9), 0 0 22px 2px rgba(244, 63, 94, 0.85); }
        100% { box-shadow: 0 0 0 14px rgba(251, 113, 133, 0), 0 0 26px 2px rgba(244, 63, 94, 0.25); }
    }

    @keyframes tb-theme-spin {
        0%   { transform: rotate(-90deg) scale(0.7); opacity: 0.4; }
        100% { transform: rotate(0deg) scale(1); opacity: 1; }
    }

    /* Logo = Bouton Accueil unique */
    .tb-brand {
        position: relative;
        width: 48px;
        height: 48px;
        border-radius: 15px;
        display: grid;
        place-items: center;
        color: #0d2247;
        font-size: 19px;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.95);
        box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.42);
        transition: all 0.3s cubic-bezier(.34, 1.56, .64, 1);
        flex-shrink: 0;
    }

    .tb-brand:hover {
        transform: rotate(-8deg) scale(1.09);
        background: #eff6ff;
        color: #1d4ed8;
        box-shadow: 0 0 24px -2px rgba(96, 165, 250, 0.85);
    }

    .tb-brand.tb-active {
        background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.65);
        box-shadow:
            0 10px 24px -4px rgba(37, 99, 235, 0.85),
            inset 0 1px 0 rgba(255, 255, 255, 0.35);
    }

    .tb-brand.tb-active::before {
        content: "";
        position: absolute;
        left: -13px;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 24px;
        border-radius: 0 6px 6px 0;
        background: #ffffff;
        box-shadow: 0 0 12px rgba(255, 255, 255, 0.95);
    }

    .tb-brand:active,
    .tb-brand.tb-glow-click {
        transform: scale(0.92);
        animation: tb-flash-blue 0.52s ease-out;
    }

    .tb-divider {
        width: 32px;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
        margin: 10px 0;
        flex-shrink: 0;
    }

    .tb-nav {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        width: 100%;
        margin: auto 0;
    }

    .tb-bottom {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        width: 100%;
        flex-shrink: 0;
    }

    /* Boutons de navigation en BLANC pour une visibilité maximale */
    .tb-btn {
        position: relative;
        width: 46px;
        height: 46px;
        padding: 0;
        border-radius: 14px;
        display: grid;
        place-items: center;
        color: #0d2247;
        font-size: 17px;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.95);
        box-shadow: 0 6px 16px -6px rgba(0, 0, 0, 0.45);
        cursor: pointer;
        overflow: visible;
        transition: all 0.26s cubic-bezier(.34, 1.56, .64, 1);
    }

    .tb-btn:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
        transform: scale(1.1);
        box-shadow: 0 0 22px -2px rgba(96, 165, 250, 0.9);
    }

    .tb-btn.tb-active {
        background: linear-gradient(135deg, #2563eb, #0284c7);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.65);
        box-shadow:
            0 10px 24px -6px rgba(37, 99, 235, 0.9),
            inset 0 1px 0 rgba(255, 255, 255, 0.35);
    }

    .tb-btn.tb-active::before {
        content: "";
        position: absolute;
        left: -13px;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 22px;
        border-radius: 0 6px 6px 0;
        background: #ffffff;
        box-shadow: 0 0 12px rgba(255, 255, 255, 0.95);
    }

    .tb-btn:not(.tb-theme-btn):active,
    .tb-btn:not(.tb-theme-btn).tb-glow-click {
        transform: scale(0.92);
        background: linear-gradient(135deg, #2563eb, #38bdf8);
        color: #ffffff;
        animation: tb-flash-blue 0.52s ease-out;
    }

    /* Bouton Dark / Light Mode (toujours en blanc pour la lisibilité) */
    .tb-btn.tb-theme-btn {
        background: #ffffff;
        border-color: rgba(255, 255, 255, 0.95);
        color: #0d2247;
    }

    .tb-btn.tb-theme-btn:hover {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #93c5fd;
        box-shadow: 0 0 22px -2px rgba(96, 165, 250, 0.9);
    }

    html[data-theme="dark"] .tb-btn.tb-theme-btn {
        background: #ffffff;
        color: #d97706;
        border-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 0 18px -4px rgba(251, 191, 36, 0.55);
    }

    html[data-theme="dark"] .tb-btn.tb-theme-btn:hover {
        background: #fffbeb;
        color: #b45309;
        border-color: #fcd34d;
        box-shadow: 0 0 24px -2px rgba(251, 191, 36, 0.85);
    }

    .tb-btn.tb-theme-btn i.tb-icon-anim {
        animation: tb-theme-spin 0.35s cubic-bezier(.34, 1.56, .64, 1);
    }

    .tb-btn.tb-role-btn {
        background: #ffffff;
        border-color: rgba(255, 255, 255, 0.95);
        color: #1d4ed8;
        cursor: default;
    }

    .tb-btn.tb-role-btn:hover {
        transform: none;
        background: #ffffff;
        border-color: rgba(255, 255, 255, 0.95);
        color: #1d4ed8;
        box-shadow: 0 6px 16px -6px rgba(0, 0, 0, 0.45);
    }

    .tb-btn.tb-logout {
        background: #ffffff;
        border-color: rgba(255, 255, 255, 0.95);
        color: #e11d48;
    }

    .tb-btn.tb-logout:hover {
        background: linear-gradient(135deg, #e11d48, #f43f5e);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 0 22px -2px rgba(244, 63, 94, 0.85);
    }

    .tb-btn.tb-logout:active,
    .tb-btn.tb-logout.tb-glow-click {
        background: linear-gradient(135deg, #e11d48, #f43f5e);
        color: #ffffff;
        animation: tb-flash-rose 0.52s ease-out;
    }

    /* Tooltip animée au survol */
    .tb-has-tip::after {
        content: attr(data-label);
        position: absolute;
        left: calc(100% + 16px);
        top: 50%;
        transform: translateY(-50%) translateX(-10px) scale(0.92);
        padding: 8px 14px;
        border-radius: 12px;
        background: #0d2247;
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        letter-spacing: 0.2px;
        border: 1px solid rgba(147, 197, 253, 0.35);
        box-shadow: 0 14px 30px -8px rgba(9, 24, 52, 0.55);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: all 0.24s cubic-bezier(.34, 1.56, .64, 1);
        z-index: 120;
    }

    html[data-theme="dark"] .tb-has-tip::after {
        background: #102a56;
        border-color: rgba(96, 165, 250, 0.45);
        box-shadow: 0 14px 32px -8px rgba(0, 0, 0, 0.72);
    }

    .tb-has-tip:hover::after {
        opacity: 1;
        visibility: visible;
        transform: translateY(-50%) translateX(0) scale(1);
    }

    /* =========================================
       DARK MODE GLOBAL (pour toutes les pages)
       :where() évite d'écraser le CSS dark custom des pages qui l'ont déjà
       ========================================= */
    html[data-theme="dark"] {
        --white: #0c1b36;
        --bg-ice: #060f21;
        --blue-50: rgba(37, 99, 235, 0.18);
        --blue-100: rgba(96, 165, 250, 0.26);

        --ink-900: #f1f5f9;
        --ink-700: #cbd5e1;
        --ink-500: #94a3b8;
        --ink-400: #64748b;

        --line: rgba(148, 163, 184, 0.14);
        --line-strong: rgba(96, 165, 250, 0.42);
        --shadow-sm: 0 12px 28px -12px rgba(0, 0, 0, 0.58);
        --shadow-md: 0 22px 46px -18px rgba(0, 0, 0, 0.68);

        /* Compatibilité Bootstrap 5 */
        --bs-body-bg: #060f21;
        --bs-body-color: #f1f5f9;
        --bs-card-bg: #0c1b36;
        --bs-border-color: rgba(148, 163, 184, 0.16);
        --bs-table-bg: transparent;
        --bs-table-color: #e2e8f0;
        color-scheme: dark;
    }

    html[data-theme="dark"] :where(body) {
        background: #060f21;
        color: #f1f5f9;
    }

    html[data-theme="dark"] :where(.bg-scene) {
        background: linear-gradient(180deg, #050d1c 0%, #091833 100%);
    }

    html[data-theme="dark"] :where(.bg-grid) {
        background-image:
            linear-gradient(rgba(96, 165, 250, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(96, 165, 250, 0.06) 1px, transparent 1px);
    }

    html[data-theme="dark"] :where(.orb-1) {
        background: radial-gradient(circle, rgba(37, 99, 235, 0.45), rgba(37, 99, 235, 0));
        opacity: 0.42;
    }

    html[data-theme="dark"] :where(.orb-2) {
        background: radial-gradient(circle, rgba(2, 132, 199, 0.4), rgba(2, 132, 199, 0));
        opacity: 0.38;
    }

    html[data-theme="dark"] :where(.particle) {
        background: #60a5fa;
        opacity: 0.2;
    }

    html[data-theme="dark"] :where(.hero) {
        background: linear-gradient(135deg, #0c1d3a 0%, #09162e 65%, #0f254a 100%);
        border-color: rgba(96, 165, 250, 0.22);
    }

    html[data-theme="dark"] :where(
        .card, .panel, .box, .stat, .kpi, .kpi-card, .stat-card,
        .chart-card, .table-card, .table-box, .filter-card, .filter-bar,
        .modal-content, .modal-card, .modal-box, .dropdown-menu,
        .bg-white, .bg-light, .surface, .sheet, .paper
    ):not(.tb-sidebar):not(.tb-sidebar *) {
        background-image: none;
        background-color: #0c1b36;
        border-color: rgba(148, 163, 184, 0.16);
        color: #f1f5f9;
    }

    html[data-theme="dark"] :where(
        .card-header, .card-footer, .modal-header, .modal-footer, .panel-header, .table-head
    ):not(.tb-sidebar *) {
        background-color: #0f2244;
        border-color: rgba(148, 163, 184, 0.16);
        color: #f1f5f9;
    }

    html[data-theme="dark"] :where(h1, h2, h3, h4, h5, h6):not(.tb-sidebar *) {
        color: #f1f5f9;
    }

    html[data-theme="dark"] :where(p, label, .text-dark, .text-body):not(.tb-sidebar *) {
        color: #cbd5e1;
    }

    html[data-theme="dark"] :where(.text-muted, .text-secondary):not(.tb-sidebar *) {
        color: #94a3b8;
    }

    html[data-theme="dark"] :where(
        input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]):not(.search-input),
        select,
        textarea,
        .form-control,
        .form-select
    ):not(.tb-sidebar *) {
        background-color: #09162e;
        border-color: rgba(148, 163, 184, 0.24);
        color: #f1f5f9;
    }

    html[data-theme="dark"] :where(input, textarea):not(.tb-sidebar *)::placeholder {
        color: #64748b;
    }

    html[data-theme="dark"] :where(table, .table):not(.tb-sidebar *) {
        color: #e2e8f0;
        border-color: rgba(148, 163, 184, 0.14);
    }

    html[data-theme="dark"] :where(thead, thead th, table th):not(.tb-sidebar *) {
        background-color: #102447;
        color: #bfdbfe;
        border-color: rgba(148, 163, 184, 0.18);
    }

    html[data-theme="dark"] :where(tbody tr, tbody td, table td):not(.tb-sidebar *) {
        background-color: transparent;
        color: #e2e8f0;
        border-color: rgba(148, 163, 184, 0.12);
    }

    html[data-theme="dark"] :where(tbody tr:hover td):not(.tb-sidebar *) {
        background-color: rgba(37, 99, 235, 0.14);
    }

    html[data-theme="dark"] :where(.btn-light, .btn-outline-secondary, .page-link):not(.tb-sidebar *) {
        background-color: #102447;
        border-color: rgba(148, 163, 184, 0.22);
        color: #e2e8f0;
    }

    /* Dock en bas sur mobile */
    @media (max-width: 780px) {
        .tb-sidebar {
            top: auto;
            bottom: 12px;
            left: 12px;
            right: 12px;
            width: auto;
            height: 64px;
            flex-direction: row;
            justify-content: flex-start;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 20px;
            overflow-x: auto;
            scrollbar-width: none;
            transform: translateY(20px);
        }

        .tb-sidebar::-webkit-scrollbar {
            display: none;
        }

        @keyframes tb-slide-in {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tb-brand,
        .tb-btn {
            width: 42px;
            height: 42px;
            font-size: 16px;
            flex-shrink: 0;
        }

        .tb-divider {
            display: none;
        }

        .tb-nav,
        .tb-bottom {
            flex-direction: row;
            width: auto;
            margin: 0;
            gap: 8px;
            flex-shrink: 0;
        }

        .tb-bottom {
            margin-left: auto;
        }

        .tb-brand.tb-active::before,
        .tb-btn.tb-active::before {
            left: 50%;
            top: -9px;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            border-radius: 0 0 6px 6px;
        }

        .tb-has-tip::after {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .tb-sidebar,
        .tb-brand,
        .tb-btn,
        .tb-btn.tb-theme-btn i.tb-icon-anim {
            animation: none !important;
            transition: none !important;
        }

        .tb-sidebar {
            opacity: 1;
            transform: none;
        }
    }
</style>

<aside class="tb-sidebar" aria-label="Navigation principale">
    <!-- Logo unique qui mène à l'Accueil -->
    <a class="tb-brand tb-glow-btn tb-has-tip {{ $tbActive === 'home' ? 'tb-active' : '' }}"
       href="{{ url('/') }}"
       data-label="Accueil · Dashboard"
       aria-label="Accueil Dashboard">
        <i class="fa-solid fa-chart-column"></i>
    </a>

    <div class="tb-divider"></div>

    <nav class="tb-nav">
        @if($tbKyntus)
            <a href="{{ route('exports.index', ['societe' => 'kyntus']) }}"
               class="tb-btn tb-glow-btn tb-has-tip {{ $tbActive === 'kyntus' ? 'tb-active' : '' }}"
               data-label="Kyntus" aria-label="Kyntus">
                <i class="fa-solid fa-building"></i>
            </a>
        @endif

        @if($tbTesseo)
            <a href="{{ route('exports.index', ['societe' => 'tesseo']) }}"
               class="tb-btn tb-glow-btn tb-has-tip {{ $tbActive === 'tesseo' ? 'tb-active' : '' }}"
               data-label="Tisseo" aria-label="Tisseo">
                <i class="fa-solid fa-city"></i>
            </a>
        @endif

        @if(\Illuminate\Support\Facades\Route::has('ptt.index'))
            <a href="{{ route('ptt.index') }}"
               class="tb-btn tb-glow-btn tb-has-tip {{ $tbActive === 'ptt' ? 'tb-active' : '' }}"
               data-label="PTT" aria-label="PTT">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </a>
        @endif

        @if(\Illuminate\Support\Facades\Route::has('penalites.index'))
            <a href="{{ route('penalites.index') }}"
               class="tb-btn tb-glow-btn tb-has-tip {{ $tbActive === 'penalites' ? 'tb-active' : '' }}"
               data-label="Pénalités" aria-label="Pénalités">
                <i class="fa-solid fa-gavel"></i>
            </a>
        @endif

        @if($tbIsAdmin)
            <a href="{{ route('suivi.index') }}"
               class="tb-btn tb-glow-btn tb-has-tip {{ $tbActive === 'suivi' ? 'tb-active' : '' }}"
               data-label="Suivi mensuel" aria-label="Suivi mensuel">
                <i class="fa-solid fa-table-list"></i>
            </a>
        @endif

        @if($tbIsAdmin)
            <a href="{{ route('admin.users.index') }}"
               class="tb-btn tb-glow-btn tb-has-tip {{ $tbActive === 'users' ? 'tb-active' : '' }}"
               data-label="Utilisateurs" aria-label="Utilisateurs">
                <i class="fa-solid fa-users-gear"></i>
            </a>
        @endif
    </nav>

    <div class="tb-divider"></div>

    <div class="tb-bottom">
        <!-- Bouton Dark / Light Mode -->
        <button type="button"
                class="tb-btn tb-theme-btn tb-has-tip"
                id="tbThemeToggle"
                data-label="Mode sombre"
                aria-label="Activer le mode sombre"
                aria-pressed="false">
            <i class="fa-solid fa-moon" id="tbThemeIcon"></i>
        </button>

        <span class="tb-btn tb-role-btn tb-has-tip" data-label="{{ strtoupper($tbRole) }}" aria-label="{{ strtoupper($tbRole) }}">
            <i class="fa-regular fa-user"></i>
        </span>

        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="tb-btn tb-logout tb-glow-btn tb-has-tip" data-label="Déconnexion" aria-label="Déconnexion">
                <i class="fa-solid fa-power-off"></i>
            </button>
        </form>
    </div>
</aside>

<script>
    (function () {
        if (!window.__tbGlowBound) {
            window.__tbGlowBound = true;
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.tb-glow-btn');
                if (!btn) return;
                btn.classList.remove('tb-glow-click');
                void btn.offsetWidth;
                btn.classList.add('tb-glow-click');
                setTimeout(() => btn.classList.remove('tb-glow-click'), 520);
            });
        }

        const toggleBtn = document.getElementById('tbThemeToggle');
        const toggleIcon = document.getElementById('tbThemeIcon');

        function applyThemeUI(theme, animate) {
            const isDark = theme === 'dark';
            document.documentElement.setAttribute('data-theme', theme);
            if (!toggleBtn || !toggleIcon) return;

            toggleIcon.classList.toggle('fa-sun', isDark);
            toggleIcon.classList.toggle('fa-moon', !isDark);
            if (animate) {
                toggleIcon.classList.remove('tb-icon-anim');
                void toggleIcon.offsetWidth;
                toggleIcon.classList.add('tb-icon-anim');
            }

            toggleBtn.setAttribute('data-label', isDark ? 'Mode clair' : 'Mode sombre');
            toggleBtn.setAttribute('aria-label', isDark ? 'Activer le mode clair' : 'Activer le mode sombre');
            toggleBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        }

        let currentTheme = 'light';
        try {
            const stored = localStorage.getItem('dashboard_theme');
            if (stored === 'dark' || stored === 'light') {
                currentTheme = stored;
            }
        } catch (e) {}

        applyThemeUI(currentTheme, false);

        if (toggleBtn && !window.__tbThemeBound) {
            window.__tbThemeBound = true;
            toggleBtn.addEventListener('click', function () {
                const active = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                const next = active === 'dark' ? 'light' : 'dark';
                try {
                    localStorage.setItem('dashboard_theme', next);
                } catch (e) {}
                applyThemeUI(next, true);
            });
        }
    })();
</script>