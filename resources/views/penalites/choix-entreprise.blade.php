<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir une entreprise · Pénalités</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@600;700;800&display=swap');

        :root {
            --bg: #f4f8ff;
            --navy-950: #091834;
            --navy-900: #0d2247;
            --blue-700: #1d4ed8;
            --blue-600: #2563eb;
            --sky-600: #0284c7;
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --ink-900: #0c1c38;
            --ink-700: #334a70;
            --ink-500: #607599;
            --ink-400: #8da0bf;
            --line: rgba(13, 34, 71, 0.09);
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, 'Segoe UI', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .page-stage {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px 24px;
        }

        /* ================= ANIMATED AMBIENT CANVAS ================= */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(1100px 620px at 50% -12%, rgba(255, 255, 255, .95), transparent 70%),
                linear-gradient(180deg, #ffffff 0%, #f1f6ff 100%);
        }
        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(37, 99, 235, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37, 99, 235, 0.045) 1px, transparent 1px);
            background-size: 46px 46px;
            mask-image: radial-gradient(ellipse 75% 75% at 50% 45%, #000 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 75% 75% at 50% 45%, #000 30%, transparent 100%);
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(85px);
            will-change: transform, opacity;
            transition: opacity .6s var(--ease), transform .8s var(--ease);
        }
        .orb-blue {
            width: 600px; height: 600px;
            top: -170px; left: -100px;
            background: radial-gradient(circle, rgba(37, 99, 235, .36), rgba(37, 99, 235, 0) 70%);
            opacity: .42;
            animation: drift1 18s ease-in-out infinite alternate;
        }
        .orb-sky {
            width: 580px; height: 580px;
            bottom: -170px; right: -100px;
            background: radial-gradient(circle, rgba(2, 132, 199, .34), rgba(2, 132, 199, 0) 70%);
            opacity: .4;
            animation: drift2 21s ease-in-out infinite alternate;
        }

        body[data-hover="kyntus"] .orb-blue { opacity: .68; }
        body[data-hover="kyntus"] .orb-sky  { opacity: .20; }
        body[data-hover="tisseo"] .orb-sky  { opacity: .68; }
        body[data-hover="tisseo"] .orb-blue { opacity: .20; }

        @keyframes drift1 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(90px, 70px, 0) scale(1.12); }
        }
        @keyframes drift2 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-90px, -65px, 0) scale(1.1); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.45); opacity: .5; }
        }

        /* ================= MAIN WRAPPER ================= */
        .wrap {
            position: relative;
            z-index: 2;
            width: min(880px, 100%);
        }

        /* ================= HEADER ================= */
        .head {
            text-align: center;
            margin-bottom: 34px;
            animation: fadeUp .55s var(--ease) both;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            margin-bottom: 18px;
            border-radius: 999px;
            background: var(--navy-900);
            color: #ffffff;
            box-shadow: 0 10px 24px -10px rgba(13, 34, 71, .45);
            font: 700 10.5px 'JetBrains Mono', monospace;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .eyebrow .dot {
            width: 7px; height: 7px; border-radius: 50%; background: #38bdf8;
            animation: pulseDot 2s ease-in-out infinite;
        }

        .ico-wrap {
            position: relative;
            width: 74px; height: 74px;
            margin: 0 auto 18px;
            display: grid; place-items: center;
        }
        .ico-ring {
            position: absolute;
            inset: -6px;
            border-radius: 26px;
            background: conic-gradient(from 0deg, rgba(13, 34, 71, .45), rgba(37, 99, 235, .55), rgba(56, 189, 248, .45), rgba(13, 34, 71, .45));
            filter: blur(8px);
            opacity: .55;
            animation: spinSlow 10s linear infinite;
        }
        .head .ico {
            position: relative;
            width: 68px; height: 68px;
            border-radius: 22px;
            background: linear-gradient(135deg, var(--navy-900), var(--blue-600));
            border: 1.5px solid rgba(255, 255, 255, .3);
            color: #ffffff;
            display: grid; place-items: center;
            font-size: 27px;
            box-shadow: 0 18px 34px -14px rgba(37, 99, 235, .55);
            transition: transform .35s var(--ease);
        }
        .ico-wrap:hover .ico { transform: scale(1.08) rotate(-5deg); }

        h1 {
            margin: 0;
            font-size: 33px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: var(--ink-900);
        }
        h1 span {
            background: linear-gradient(135deg, var(--navy-900) 0%, var(--blue-600) 55%, var(--sky-600) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .head p {
            color: var(--ink-500);
            font-size: 14.5px;
            font-weight: 600;
            margin: 10px auto 0;
            max-width: 500px;
            line-height: 1.55;
        }

        /* ================= 3D FLIP CARDS (100% CLIQUABLES) ================= */
        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        /* Outer anchor stays flat so hover never flickers during the 3D flip */
        .card {
            --c: #2563eb;
            --c2: #0d2247;
            --glow: #60a5fa;
            --back-bg: linear-gradient(155deg, #0c2147 0%, #091834 55%, #123166 100%);
            --fill-bg: linear-gradient(135deg, #2563eb, #3b82f6);
            --bmx: 50%;
            --bmy: 50%;
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            border-radius: 26px;
            perspective: 1300px;
            -webkit-tap-highlight-color: transparent;
            animation: fadeUp .6s var(--ease) backwards;
        }
        .card.kyntus {
            --c: #2563eb;
            --c2: #0d2247;
            --glow: #60a5fa;
            --back-bg: linear-gradient(155deg, #0c2147 0%, #091834 55%, #123166 100%);
            --fill-bg: linear-gradient(135deg, #2563eb, #3b82f6);
            animation-delay: .08s;
        }
        .card.tisseo {
            --c: #0284c7;
            --c2: #0c3154;
            --glow: #38bdf8;
            --back-bg: linear-gradient(155deg, #092a4a 0%, #071b34 55%, #0c3c66 100%);
            --fill-bg: linear-gradient(135deg, #0284c7, #38bdf8);
            animation-delay: .16s;
        }

        .card:focus-visible {
            outline: 3px solid var(--c);
            outline-offset: 6px;
        }

        .card-inner {
            position: relative;
            display: grid;
            width: 100%;
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform .72s cubic-bezier(.22, 1, .36, 1);
        }

        @media (hover: hover) and (pointer: fine) {
            .card:hover .card-inner {
                transform: rotateY(180deg);
            }
            .card:hover:active .card-inner {
                transform: rotateY(180deg) scale(.985);
                transition-duration: .12s;
            }
        }
        .card:focus-visible .card-inner {
            transform: rotateY(180deg);
        }
        .card:not(:hover):active .card-inner {
            transform: scale(.985);
            transition-duration: .12s;
        }

        /* Shared Face Rules */
        .card-face {
            grid-area: 1 / 1;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-radius: 26px;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        /* ================= FRONT FACE ================= */
        .card-front {
            transform: rotateY(0deg) translateZ(1px);
            background: rgba(255, 255, 255, .95);
            border: 1px solid var(--line);
            padding: 30px 28px 26px;
            text-align: center;
            box-shadow: 0 20px 44px -26px rgba(13, 34, 71, .24);
            transition: border-color .35s var(--ease), box-shadow .35s var(--ease);
        }

        .card-front::before {
            content: "";
            position: absolute;
            top: 0; left: 24px; right: 24px; height: 4px;
            pointer-events: none;
            border-radius: 0 0 8px 8px;
            background: linear-gradient(90deg, transparent, var(--c2), var(--c), transparent);
            opacity: .8;
        }

        .card-top-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0 auto 20px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--c);
            font: 800 10.5px 'JetBrains Mono', monospace;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .logo {
            position: relative;
            width: 68px; height: 68px;
            border-radius: 20px;
            margin: 0 auto 18px;
            display: grid; place-items: center;
            font-size: 26px;
            background: linear-gradient(135deg, var(--c2), var(--c));
            color: #ffffff;
            box-shadow: 0 14px 28px -12px rgba(13, 34, 71, .55);
        }

        .card-front h2 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.45px;
            color: var(--ink-900);
        }

        .card-front p {
            color: var(--ink-500);
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.55;
            margin: 0 auto 18px;
            max-width: 300px;
            min-height: 42px;
        }

        .tags {
            display: flex;
            justify-content: center;
            gap: 7px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 9px;
            background: #f7faff;
            border: 1px solid var(--line);
            color: var(--ink-700);
            font-size: 11.5px;
            font-weight: 700;
        }
        .tag i { color: var(--c); font-size: 10.5px; }

        /* Compact stats pill shown only on touch devices (no hover) */
        .mobile-stats-chip {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin: -10px auto 16px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--ink-700);
            font: 700 11px 'JetBrains Mono', monospace;
        }
        .mobile-stats-chip i { color: var(--c); }
        @media (hover: none) {
            .mobile-stats-chip { display: inline-flex; }
        }

        /* ================= BACK FACE (STATS & 12 MOIS) ================= */
        .card-back {
            transform: rotateY(180deg) translateZ(1px);
            background: var(--back-bg);
            border: 1.5px solid color-mix(in srgb, var(--glow) 52%, transparent);
            padding: 24px 24px 22px;
            color: #ffffff;
            text-align: left;
            box-shadow:
                0 30px 60px -20px rgba(9, 24, 52, .62),
                0 0 32px -10px color-mix(in srgb, var(--c) 55%, transparent),
                inset 0 1px 0 rgba(147, 197, 253, .24);
        }

        .card-back::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            pointer-events: none;
            background: linear-gradient(90deg, var(--c), var(--glow), var(--c));
        }

        .card-back::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(320px circle at var(--bmx) var(--bmy), rgba(96, 165, 250, .20), transparent 64%);
        }

        .card-back > * {
            position: relative;
            z-index: 2;
        }

        .back-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .back-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .5px;
            color: #ffffff;
        }
        .back-brand i {
            width: 28px; height: 28px;
            border-radius: 9px;
            display: grid; place-items: center;
            font-size: 12px;
            background: var(--fill-bg);
            box-shadow: 0 6px 14px -4px rgba(56, 189, 248, .45);
        }

        .back-year-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(147, 197, 253, .26);
            font: 700 10.5px 'JetBrains Mono', monospace;
            color: #e0f2fe;
        }
        .status-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #64748b;
        }
        .status-dot.is-active {
            background: #34d399;
            box-shadow: 0 0 8px rgba(52, 211, 153, .85);
        }

        .back-kpi {
            margin-bottom: 14px;
            text-align: center;
        }
        .back-kpi-num {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 5px;
            line-height: 1;
        }
        .back-kpi-num b {
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -1.5px;
            color: #ffffff;
            text-shadow: 0 0 24px color-mix(in srgb, var(--glow) 60%, transparent);
        }
        .back-kpi-num span {
            font: 700 16px 'JetBrains Mono', monospace;
            color: #93c5fd;
        }
        .back-kpi-label {
            margin-top: 5px;
            font-size: 12px;
            font-weight: 600;
            color: #cbd5e1;
        }

        .back-substats {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            flex-wrap: wrap;
            margin-top: 9px;
        }
        .back-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 8px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(147, 197, 253, .20);
            font: 700 10.5px 'JetBrains Mono', monospace;
            color: #e2e8f0;
        }
        .back-pill i { color: var(--glow); font-size: 10px; }

        .months-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 7px;
            font: 700 10px 'JetBrains Mono', monospace;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #94a3b8;
        }
        .months-legend {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .months-legend span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .lg-dot {
            width: 7px; height: 7px;
            border-radius: 2px;
            display: inline-block;
        }
        .lg-dot.full  { background: var(--glow); }
        .lg-dot.empty { background: rgba(148, 163, 184, .25); border: 1px dashed rgba(148, 163, 184, .45); }

        .months-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 6px;
            margin-bottom: 16px;
        }
        .m-cell {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
            height: 30px;
            padding: 0 8px;
            border-radius: 9px;
            font: 700 10.5px 'JetBrains Mono', monospace;
            background: rgba(255, 255, 255, .04);
            border: 1px dashed rgba(148, 163, 184, .24);
            color: #64748b;
        }
        .m-cell.is-filled {
            background: var(--fill-bg);
            border: 1px solid rgba(191, 219, 254, .42);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px color-mix(in srgb, var(--glow) 60%, transparent);
        }
        .m-count {
            display: inline-grid;
            place-items: center;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .24);
            font-size: 9.5px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1;
        }

        .back-total-note {
            margin: -10px 0 12px;
            text-align: center;
            font: 600 10px 'JetBrains Mono', monospace;
            color: #93c5fd;
            opacity: .9;
        }

        /* ================= CTA BUTTON ================= */
        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 48px;
            padding: 0 22px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--navy-900), var(--c2));
            color: #fff;
            font-weight: 800;
            font-size: 13.5px;
            width: 100%;
            box-shadow: 0 14px 28px -14px rgba(13, 34, 71, .65);
            transition: transform .25s var(--ease), box-shadow .25s var(--ease), background .3s var(--ease);
        }
        .btn-back {
            background: var(--fill-bg);
            box-shadow: 0 14px 26px -10px color-mix(in srgb, var(--glow) 65%, transparent);
        }
        .btn::after {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 65%; height: 100%;
            background: linear-gradient(110deg, transparent, rgba(255, 255, 255, .36), transparent);
            transition: left .65s var(--ease);
        }
        .card:hover .btn-back::after { left: 135%; }
        .btn i { transition: transform .25s var(--ease); }
        .card:hover .btn-back i,
        .card:focus-visible .btn-back i { transform: translateX(5px); }

        /* ================= FOOTER NOTE ================= */
        .foot {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            color: var(--ink-400);
            font-size: 12.5px;
            font-weight: 600;
            margin-top: 28px;
            animation: fadeUp .65s var(--ease) .24s both;
        }
        .foot i { color: var(--blue-600); opacity: .8; }

        @media (max-width: 680px) {
            .page-stage { padding: 20px 14px 30px; }
            .cards { grid-template-columns: 1fr; }
            h1 { font-size: 25px; }
            .card-front { padding: 24px 20px; }
            .card-back { padding: 20px 18px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
            }
        }
    </style>
    @include('partials.favicon')
</head>
<body>

@php
    $currentYear = (int) now()->year;
    $monthShortNames = [
        1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juil', 8 => 'Aoû',
        9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc',
    ];
    $monthFullNames = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];

    $entStats = [
        'kyntus' => [
            'months_count' => 0,
            'year_months_count' => 0,
            'files_count' => 0,
            'year_files_count' => 0,
            'year_months' => array_fill(1, 12, 0),
            'display_year' => $currentYear,
            'last_at' => null,
        ],
        'tisseo' => [
            'months_count' => 0,
            'year_months_count' => 0,
            'files_count' => 0,
            'year_files_count' => 0,
            'year_months' => array_fill(1, 12, 0),
            'display_year' => $currentYear,
            'last_at' => null,
        ],
    ];

    try {
        $table = 'penalite_batches';

        if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
            $listing = \Illuminate\Support\Facades\Schema::getColumnListing($table);
            $colMap = [];
            foreach ($listing as $orig) {
                $colMap[strtolower($orig)] = $orig;
            }

            $pickCol = function (array $candidates) use ($colMap) {
                foreach ($candidates as $cand) {
                    $k = strtolower($cand);
                    if (isset($colMap[$k])) {
                        return $colMap[$k];
                    }
                }
                return null;
            };

            $entCol    = $pickCol(['entreprise', 'societe', 'company', 'entite']);
            $monthCol  = $pickCol(['mois', 'month', 'num_mois']);
            $yearCol   = $pickCol(['annee', 'year', 'exercice']);
            $periodCol = $pickCol(['periode', 'period', 'mois_annee', 'year_month', 'ym', 'date_mois']);
            $dateCol   = $pickCol(['created_at', 'imported_at', 'updated_at']);

            if ($entCol) {
                $selectCols = array_values(array_unique(array_filter([
                    $entCol, $monthCol, $yearCol, $periodCol, $dateCol
                ])));

                $rows = \Illuminate\Support\Facades\DB::table($table)->get($selectCols);

                $seenMonthsAll = ['kyntus' => [], 'tisseo' => []];
                $byYearMonth   = ['kyntus' => [], 'tisseo' => []];

                $parseYearMonth = function ($raw): array {
                    if ($raw === null || $raw === '') {
                        return [null, null];
                    }
                    $str = mb_strtolower(trim((string) $raw));
                    if (preg_match('/^(\d{4})[-\/](\d{1,2})(?:[-\/\s].*)?$/', $str, $mt)) {
                        $m = (int) $mt[2];
                        return [(int) $mt[1], ($m >= 1 && $m <= 12) ? $m : null];
                    }
                    if (preg_match('/^(\d{1,2})[-\/](\d{4})$/', $str, $mt)) {
                        $m = (int) $mt[1];
                        return [(int) $mt[2], ($m >= 1 && $m <= 12) ? $m : null];
                    }
                    if (preg_match('/^(\d{4})(\d{2})$/', $str, $mt)) {
                        $m = (int) $mt[2];
                        return [(int) $mt[1], ($m >= 1 && $m <= 12) ? $m : null];
                    }
                    if (is_numeric($str)) {
                        $m = (int) $str;
                        return [null, ($m >= 1 && $m <= 12) ? $m : null];
                    }
                    $map = [
                        'jan' => 1, 'fév' => 2, 'fev' => 2, 'feb' => 2,
                        'mar' => 3, 'avr' => 4, 'apr' => 4,
                        'mai' => 5, 'may' => 5, 'juil' => 7, 'jul' => 7,
                        'juin' => 6, 'jun' => 6, 'aoû' => 8, 'aou' => 8, 'aug' => 8,
                        'sep' => 9, 'oct' => 10, 'nov' => 11,
                        'déc' => 12, 'dec' => 12,
                    ];
                    foreach ($map as $prefix => $num) {
                        if (strpos($str, $prefix) === 0) {
                            $y = preg_match('/\b(20\d{2})\b/', $str, $ymt) ? (int) $ymt[1] : null;
                            return [$y, $num];
                        }
                    }
                    return [null, null];
                };

                foreach ($rows as $row) {
                    $rawEnt = strtolower(trim((string) ($row->{$entCol} ?? '')));
                    $ent = null;
                    if (strpos($rawEnt, 'kyntus') !== false) {
                        $ent = 'kyntus';
                    } elseif (strpos($rawEnt, 'tisseo') !== false || strpos($rawEnt, 'tesseo') !== false) {
                        $ent = 'tisseo';
                    }
                    if ($ent === null) {
                        continue;
                    }

                    $entStats[$ent]['files_count']++;

                    $rowDate = ($dateCol && !empty($row->{$dateCol}))
                        ? \Illuminate\Support\Carbon::parse($row->{$dateCol})
                        : null;
                    if ($rowDate && (!$entStats[$ent]['last_at'] || $rowDate->gt($entStats[$ent]['last_at']))) {
                        $entStats[$ent]['last_at'] = $rowDate;
                    }

                    $y = null;
                    $m = null;

                    if ($monthCol && isset($row->{$monthCol}) && $row->{$monthCol} !== '') {
                        [$py, $pm] = $parseYearMonth($row->{$monthCol});
                        $y = $y ?? $py;
                        $m = $m ?? $pm;
                    }
                    if ($yearCol && isset($row->{$yearCol}) && is_numeric($row->{$yearCol})) {
                        $y = (int) $row->{$yearCol};
                    }
                    if (($m === null || $y === null) && $periodCol && !empty($row->{$periodCol})) {
                        [$py, $pm] = $parseYearMonth($row->{$periodCol});
                        $y = $y ?? $py;
                        $m = $m ?? $pm;
                    }
                    if (($m === null || $y === null) && $rowDate) {
                        $y = $y ?? (int) $rowDate->year;
                        $m = $m ?? (int) $rowDate->month;
                    }

                    if ($y !== null && $m !== null && $m >= 1 && $m <= 12) {
                        $key = sprintf('%04d-%02d', $y, $m);
                        $seenMonthsAll[$ent][$key] = true;
                        $byYearMonth[$ent][$y][$m] = ($byYearMonth[$ent][$y][$m] ?? 0) + 1;
                    }
                }

                foreach (['kyntus', 'tisseo'] as $ent) {
                    $entStats[$ent]['months_count'] = count($seenMonthsAll[$ent]);

                    if (!empty($byYearMonth[$ent][$currentYear])) {
                        $dispY = $currentYear;
                    } elseif (!empty($byYearMonth[$ent])) {
                        $years = array_keys($byYearMonth[$ent]);
                        rsort($years);
                        $dispY = (int) $years[0];
                    } else {
                        $dispY = $currentYear;
                    }
                    $entStats[$ent]['display_year'] = $dispY;

                    $ym = array_fill(1, 12, 0);
                    if (!empty($byYearMonth[$ent][$dispY])) {
                        foreach ($byYearMonth[$ent][$dispY] as $mm => $cnt) {
                            $ym[$mm] = (int) $cnt;
                        }
                    }
                    $entStats[$ent]['year_months'] = $ym;
                    $entStats[$ent]['year_months_count'] = count(array_filter($ym, fn ($v) => $v > 0));
                    $entStats[$ent]['year_files_count'] = array_sum($ym);
                }
            }
        }
    } catch (\Throwable $e) {
        // Table pénalités ou colonnes indisponibles
    }

    $entities = [
        [
            'key'   => 'kyntus',
            'label' => 'KYNTUS',
            'badge' => 'Espace dédié',
            'badgeIcon' => 'fa-shield-halved',
            'logoIcon'  => 'fa-building',
            'desc'  => 'Importation, analyse par feuille et consultation complète des pénalités KYNTUS.',
        ],
        [
            'key'   => 'tisseo',
            'label' => 'TISSEO',
            'badge' => 'Espace isolé',
            'badgeIcon' => 'fa-layer-group',
            'logoIcon'  => 'fa-city',
            'desc'  => 'Même interface et mêmes fonctionnalités, avec des données strictement séparées.',
        ],
    ];
@endphp

{{-- Barre de navigation latérale commune --}}
@include('partials.topbar', ['active' => 'penalites'])

<div class="bg" aria-hidden="true">
    <div class="orb orb-blue"></div>
    <div class="orb orb-sky"></div>
    <div class="bg-grid"></div>
</div>

<div class="page-stage">
    <div class="wrap">
        <div class="head">
            <div class="eyebrow"><span class="dot"></span> Espace Pénalités · Multi-entités</div>
            <div class="ico-wrap">
                <div class="ico-ring"></div>
                <div class="ico"><i class="fa-solid fa-building-shield"></i></div>
            </div>
            <h1>Gestion des <span>pénalités</span></h1>
            <p>Choisissez l'entreprise pour accéder à son espace de suivi mensuel, ses contestations et son tableau annuel.</p>
        </div>

        <div class="cards">
            @foreach ($entities as $ent)
                @php $st = $entStats[$ent['key']]; @endphp
                <a class="card {{ $ent['key'] }}"
                   data-ent="{{ $ent['key'] }}"
                   href="{{ route('penalites.index', ['entreprise' => $ent['key']]) }}"
                   aria-label="Accéder aux pénalités {{ $ent['label'] }} — {{ $st['year_months_count'] }} mois remplis sur 12 en {{ $st['display_year'] }}, {{ $st['year_files_count'] }} fichier(s)">

                    <div class="card-inner">
                        <!-- ========== RECTO (FACE AVANT) ========== -->
                        <div class="card-face card-front">
                            <div>
                                <div class="card-top-badge">
                                    <i class="fa-solid {{ $ent['badgeIcon'] }}"></i> {{ $ent['badge'] }}
                                </div>
                                <div class="logo"><i class="fa-solid {{ $ent['logoIcon'] }}"></i></div>
                                <h2>{{ $ent['label'] }}</h2>
                                <p>{{ $ent['desc'] }}</p>
                                <div class="tags">
                                    <span class="tag"><i class="fa-solid fa-file-excel"></i> Import mensuel</span>
                                    <span class="tag"><i class="fa-solid fa-calendar-check"></i> Suivi annuel</span>
                                </div>
                                <div class="mobile-stats-chip">
                                    <i class="fa-solid fa-folder-open"></i>
                                    {{ $st['year_months_count'] }}/12 mois · {{ $st['year_files_count'] }} fich.
                                </div>
                            </div>
                            <span class="btn">
                                Accéder à {{ $ent['label'] }} <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>

                        <!-- ========== VERSO (MOIS REMPLIS & FICHIERS) ========== -->
                        <div class="card-face card-back" aria-hidden="true">
                            <div>
                                <div class="back-head">
                                    <span class="back-brand">
                                        <i class="fa-solid {{ $ent['logoIcon'] }}"></i>
                                        {{ $ent['label'] }}
                                    </span>
                                    <span class="back-year-pill">
                                        <span class="status-dot {{ $st['year_months_count'] > 0 ? 'is-active' : '' }}"></span>
                                        {{ $st['display_year'] }}
                                    </span>
                                </div>

                                <div class="back-kpi">
                                    <div class="back-kpi-num">
                                        <b>{{ $st['year_months_count'] }}</b>
                                        <span>/ 12</span>
                                    </div>
                                    <div class="back-kpi-label">
                                        mois rempli(s) avec fichiers
                                    </div>
                                    <div class="back-substats">
                                        <span class="back-pill">
                                            <i class="fa-solid fa-file-excel"></i>
                                            {{ $st['year_files_count'] }} fichier(s)
                                        </span>
                                        <span class="back-pill">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                            {{ $st['last_at'] ? $st['last_at']->format('d/m/Y') : 'Aucun import' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="months-head">
                                    <span>Calendrier {{ $st['display_year'] }}</span>
                                    <span class="months-legend">
                                        <span><i class="lg-dot full"></i> Rempli</span>
                                        <span><i class="lg-dot empty"></i> Vide</span>
                                    </span>
                                </div>

                                <div class="months-grid">
                                    @for ($m = 1; $m <= 12; $m++)
                                        @php $mCount = $st['year_months'][$m] ?? 0; @endphp
                                        <div class="m-cell {{ $mCount > 0 ? 'is-filled' : '' }}"
                                             title="{{ $monthFullNames[$m] }} {{ $st['display_year'] }} : {{ $mCount > 0 ? $mCount . ' fichier(s)' : 'vide' }}">
                                            <span>{{ $monthShortNames[$m] }}</span>
                                            @if ($mCount > 0)
                                                <span class="m-count">{{ $mCount }}</span>
                                            @endif
                                        </div>
                                    @endfor
                                </div>

                                @if ($st['months_count'] > $st['year_months_count'])
                                    <div class="back-total-note">
                                        Total historique : {{ $st['months_count'] }} mois · {{ $st['files_count'] }} fichier(s)
                                    </div>
                                @endif
                            </div>

                            <span class="btn btn-back">
                                Ouvrir {{ $ent['label'] }} <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="foot">
            <i class="fa-solid fa-lock"></i>
            <span>Les données et historiques de chaque entreprise sont conservés séparément.</span>
        </div>
    </div>
</div>

<script>
(function () {
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('pointerenter', e => {
            if (e.pointerType === 'touch') return;
            document.body.dataset.hover = card.dataset.ent || '';
        });
        card.addEventListener('pointermove', e => {
            if (e.pointerType === 'touch') return;
            const r = card.getBoundingClientRect();
            const x = e.clientX - r.left;
            const y = e.clientY - r.top;
            /* Miroir horizontal pour que la lumière suive la souris sur la face retournée */
            card.style.setProperty('--bmx', (r.width - x).toFixed(1) + 'px');
            card.style.setProperty('--bmy', y.toFixed(1) + 'px');
        });
        card.addEventListener('pointerleave', () => {
            delete document.body.dataset.hover;
        });
    });
})();
</script>
</body>
</html>