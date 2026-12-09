<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Synthèse VF &amp; Évolution mensuelle - Reporting / Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=JetBrains+Mono:wght@700;800&display=swap');

        :root {
            --bg: #eef2f9;
            --white: #ffffff;
            --ink-900: #09132b;
            --ink-700: #1e2f52;
            --ink-500: #475b82;
            --ink-400: #7587a8;
            --line: #dbe3f2;
            --line-strong: #c0cde6;
            --navy: #0a1f52;
            --blue: #1a47d6;
            --blue-50: #ebf2ff;
            --blue-100: #d6e4ff;
            --green: #047857;
            --green-soft: #e6f7f1;
            --amber: #b45309;
            --slate-soft: #e9eff7;
            --teal: #0d9488;
            --teal-soft: #ecfdf5;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, 'Segoe UI', sans-serif;
            font-weight: 800;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeSpeed;
        }

        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(1000px 550px at 5% -5%, rgba(26, 71, 214, 0.14), transparent 60%),
                radial-gradient(900px 550px at 98% 100%, rgba(13, 148, 136, 0.12), transparent 60%),
                linear-gradient(rgba(26, 71, 214, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(26, 71, 214, 0.04) 1px, transparent 1px);
            background-size: auto, auto, 44px 44px, 44px 44px;
        }

        .wrap {
            position: relative;
            z-index: 2;
            max-width: 1480px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        /* ===================== EN-TÊTE ===================== */
        .head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin: 0 4px 22px;
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--green-soft);
            border: 1.5px solid #6ee7b7;
            color: var(--green);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .head h1 {
            margin: 12px 0 4px;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--ink-900);
        }

        .head h1 span { color: var(--green); }
        .head p { margin: 0; font-size: 13px; font-weight: 800; color: var(--ink-500); }

        .tools { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 12px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-900);
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 6px 18px -10px rgba(10, 31, 82, 0.25);
            transition: 0.18s;
        }
        .btn-back:hover { background: var(--blue-50); border-color: var(--blue); color: var(--blue); transform: translateY(-1px); }

        select.yr {
            padding: 9px 32px 9px 13px;
            border-radius: 12px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            color: var(--ink-900);
            cursor: pointer;
            box-shadow: 0 6px 18px -10px rgba(10, 31, 82, 0.25);
        }

        /* =========================================================
           1. BLOC SYNTHÈSE — CARTE EXTERNE CLAIRE + COLONNES SOMBRES
           ========================================================= */
        .sy-card {
            position: relative;
            padding: 20px 22px 22px;
            margin-bottom: 20px;
            border-radius: 20px;
            background: linear-gradient(180deg, #ffffff 0%, #f6f9ff 100%);
            border: 1px solid rgba(192, 205, 230, 0.6);
            box-shadow:
                0 20px 42px -26px rgba(10, 31, 82, 0.26),
                0 4px 12px -6px rgba(10, 31, 82, 0.08);
            color: var(--ink-900);
            overflow: hidden;
        }

        .sy-card::before {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(26, 71, 214, 0.07), transparent 70%);
            pointer-events: none;
        }
        .sy-card::after {
            content: '';
            position: absolute;
            bottom: -100px; right: -100px;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.06), transparent 70%);
            pointer-events: none;
        }

        .sy-head {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px dashed rgba(192, 205, 230, 0.7);
        }

        .sy-title-wrap { display: flex; align-items: center; gap: 11px; }

        .sy-title-ic {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #6ee7b7;
            color: #047857;
            font-size: 15px;
            box-shadow: 0 4px 10px -4px rgba(4, 120, 87, 0.3);
        }

        .sy-head h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #030712;
            letter-spacing: -0.2px;
        }

        .sy-head p {
            margin: 2px 0 0;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
        }

        .sy-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
            align-items: start;
        }

        /* =========================================================
           COLONNES SOCIÉTÉ — THÈME SOMBRE (comme le graphe)
           ========================================================= */
        .sy-col {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            background: radial-gradient(700px 300px at 20% 0%, #142a5c 0%, #0b1830 55%, #060e20 100%);
            border: 1px solid #1e3364;
            box-shadow:
                0 14px 30px -18px rgba(6, 14, 32, 0.6),
                0 2px 8px -2px rgba(6, 14, 32, 0.3);
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.26s ease,
                        box-shadow 0.26s ease;
            animation: fadeInUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
            will-change: transform;
        }

        .sy-col:nth-child(2) { animation-delay: 70ms; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .sy-col:hover {
            transform: translateY(-2px);
            border-color: #3b82f6;
            box-shadow:
                0 22px 40px -20px rgba(37, 99, 235, 0.5),
                0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .sy-col.tesseo:hover {
            border-color: #14b8a6;
            box-shadow:
                0 22px 40px -20px rgba(20, 184, 166, 0.5),
                0 0 0 3px rgba(20, 184, 166, 0.12);
        }

        /* ------ En-tête de colonne sombre ------ */
        .sy-col-h {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(15, 29, 61, 0.85);
            border-bottom: 1px solid rgba(96, 165, 250, 0.2);
        }

        .sy-col.tesseo .sy-col-h {
            background: rgba(15, 45, 45, 0.85);
            border-bottom-color: rgba(45, 212, 191, 0.2);
        }

        .sy-soc-name {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.1px;
        }

        .sy-soc-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.25), 0 0 10px 2px rgba(96, 165, 250, 0.5);
        }

        .sy-col.tesseo .sy-soc-dot {
            background: #2dd4bf;
            box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.25), 0 0 10px 2px rgba(45, 212, 191, 0.5);
        }

        .sy-yr-badge {
            padding: 3px 9px;
            border-radius: 999px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 800;
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(96, 165, 250, 0.35);
            color: #93c5fd;
        }

        .sy-col.tesseo .sy-yr-badge {
            background: rgba(45, 212, 191, 0.15);
            border-color: rgba(45, 212, 191, 0.35);
            color: #5eead4;
        }

        /* ------ Ligne catégorie sombre ------ */
        .sy-row {
            display: block;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.08);
            text-decoration: none;
            color: #f8fafc;
            background: transparent;
            transition: background 0.18s ease;
            animation: rowIn 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .sy-row:nth-child(2) { animation-delay: 35ms; }
        .sy-row:nth-child(3) { animation-delay: 70ms; }
        .sy-row:nth-child(4) { animation-delay: 105ms; }
        .sy-row:nth-child(5) { animation-delay: 140ms; }
        .sy-row:nth-child(6) { animation-delay: 175ms; }

        @keyframes rowIn {
            from { opacity: 0; transform: translateY(3px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        a.sy-row:hover { background: rgba(59, 130, 246, 0.08); }
        .sy-col.tesseo a.sy-row:hover { background: rgba(20, 184, 166, 0.08); }

        .sy-row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .sy-cat-label {
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex: 1;
            min-width: 0;
        }

        .sy-cat-name {
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.2px;
            line-height: 1.2;
        }

        .sy-cat-sub {
            font-size: 10.5px;
            font-weight: 700;
            color: #8ba0c7;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            font-family: 'JetBrains Mono', monospace;
        }

        /* Montant principal */
        .sy-val-wrap {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .sy-row b {
            font-family: 'JetBrains Mono', monospace;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.4px;
            font-variant-numeric: tabular-nums;
            color: #ffffff;
        }

        /* 🔥 PASTILLE BLANCHE POUR LE PRIX (Contraste Maximal) */
        .sy-row b.has-val {
            padding: 5px 11px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #ffffff;
            color: #0a1f52; /* Bleu marine très foncé pour Kyntus */
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.4);
        }

        .sy-col.tesseo .sy-row b.has-val {
            background: #ffffff;
            border-color: #ffffff;
            color: #064e3b; /* Vert très foncé pour Tisseo */
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.4);
        }

        .sy-row b.is-zero {
            color: #475569;
            font-size: 14px;
            font-weight: 700;
        }

        .sy-arrow {
            font-size: 10px;
            color: #475569;
            transition: transform 0.18s ease, color 0.18s ease;
        }

        a.sy-row:hover .sy-arrow { transform: translateX(2px); color: #60a5fa; }
        .sy-col.tesseo a.sy-row:hover .sy-arrow { color: #2dd4bf; }

        /* Barre de progression glow */
        .sy-bar-track {
            margin-top: 9px;
            width: 100%;
            height: 5px;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.12);
            overflow: hidden;
        }

        .sy-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: width;
            box-shadow: 0 0 10px -1px currentColor;
        }

        /* ------ Total (pastille verte éclatante) ------ */
        .sy-tot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 16px;
            background: rgba(15, 29, 61, 0.9);
            border-top: 1px solid rgba(96, 165, 250, 0.2);
            font-weight: 800;
        }

        .sy-col.tesseo .sy-tot {
            background: rgba(15, 45, 45, 0.9);
            border-top-color: rgba(45, 212, 191, 0.2);
        }

        .sy-tot > span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10.5px;
            font-family: 'JetBrains Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #8ba0c7;
        }

        .sy-tot b {
            font-family: 'JetBrains Mono', monospace;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #ffffff;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            border: 1px solid #34d399;
            padding: 6px 13px;
            border-radius: 10px;
            box-shadow:
                0 4px 14px -4px rgba(16, 185, 129, 0.6),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* ------ Skeleton shimmer sombre ------ */
        .sk-shimmer {
            display: inline-block;
            height: 18px;
            width: 90px;
            border-radius: 6px;
            background: linear-gradient(90deg, rgba(148, 163, 184, 0.1) 25%, rgba(148, 163, 184, 0.2) 50%, rgba(148, 163, 184, 0.1) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.2s linear infinite;
            vertical-align: middle;
        }
        .sk-shimmer.sm { height: 11px; width: 60px; }
        .sk-shimmer.lg { height: 18px; width: 110px; }

        @keyframes shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* =========================================================
           2. BLOC GRAPHE
           ========================================================= */
        .chart-card {
            position: relative;
            margin: 0;
            padding: 22px 24px 20px;
            border-radius: 20px;
            background:
                radial-gradient(900px 380px at 15% 0%, #142a5c 0%, #0b1830 55%, #060e20 100%);
            border: 1px solid #1e3364;
            box-shadow:
                0 24px 54px -26px rgba(6, 14, 32, 0.8),
                0 4px 12px -4px rgba(6, 14, 32, 0.4);
            color: #f8fafc;
            animation: fadeInUp 0.42s 0.1s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .chart-card::before {
            content: '';
            position: absolute;
            top: -60px; right: 10%;
            width: 320px; height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.14), transparent 70%);
            pointer-events: none;
        }

        .chart-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .chart-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.2px;
        }

        .chart-title i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(59, 130, 246, 0.1));
            border: 1px solid rgba(96, 165, 250, 0.3);
            color: #93c5fd;
            font-size: 12px;
        }

        .chart-sub {
            margin: 0;
            font-size: 12px;
            font-weight: 700;
            color: #8ba0c7;
        }

        .chart-controls {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .c-pill-group {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            padding: 4px;
            border-radius: 999px;
            background: rgba(15, 29, 61, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .c-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            border: 0;
            background: transparent;
            color: #cbd5e1;
            font: 800 11.5px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: color 0.16s, background 0.16s, transform 0.12s;
            -webkit-tap-highlight-color: transparent;
        }

        .c-pill:active { transform: scale(0.96); }
        .c-pill:hover { color: #fff; background: rgba(255, 255, 255, 0.06); }
        .c-pill.on {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            box-shadow:
                0 4px 14px -3px rgba(37, 99, 235, 0.8),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .c-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }

        .chart-legends {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .c-leg {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 10px;
            background: rgba(15, 29, 61, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #e2e8f0;
            font-size: 11.5px;
            font-weight: 800;
            cursor: pointer;
            transition: border-color 0.16s, opacity 0.16s, transform 0.12s;
            user-select: none;
        }

        .c-leg:active { transform: scale(0.97); }
        .c-leg:hover { border-color: rgba(148, 163, 184, 0.4); }
        .c-leg.off { opacity: 0.38; }
        .c-leg .line-ic { width: 13px; height: 3px; border-radius: 99px; display: inline-block; }
        .c-leg b { font-family: 'JetBrains Mono', monospace; color: #fff; font-size: 11.5px; }

        .chart-stage {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 280px;
        }

        .chart-stage svg {
            width: 100%;
            height: 100%;
            display: block;
            overflow: visible;
        }

        .chart-tip {
            position: absolute;
            z-index: 15;
            pointer-events: none;
            display: none;
            min-width: 200px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(9, 19, 43, 0.97);
            border: 1px solid rgba(96, 165, 250, 0.35);
            box-shadow: 0 16px 34px -10px rgba(0, 0, 0, 0.75);
            color: #f8fafc;
            font-size: 11.5px;
            opacity: 0;
            transform: translateY(4px);
            transition: opacity 0.12s ease, transform 0.12s ease;
        }

        .chart-tip.show { display: block; opacity: 1; transform: translateY(0); }
        .chart-tip .tt-h { font-size: 12px; font-weight: 800; color: #93c5fd; margin-bottom: 6px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 5px; }
        .chart-tip .tt-r { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 3px 0; font-size: 11px; }
        .chart-tip .tt-l { display: inline-flex; align-items: center; gap: 6px; color: #cbd5e1; }
        .chart-tip .tt-v { font-family: 'JetBrains Mono', monospace; color: #fff; }

        .chart-skeleton {
            position: absolute;
            inset: 18px 24px 36px 74px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            pointer-events: none;
            opacity: 1;
            transition: opacity 0.3s;
        }
        .chart-skeleton.hidden { opacity: 0; }
        .chart-skeleton .sk-line {
            height: 1px;
            background: rgba(148, 163, 184, 0.11);
            border-radius: 2px;
        }

        @media(max-width: 600px) {
            .head h1 { font-size: 22px; }
            .chart-stage { height: 230px; }
            .sy-card, .chart-card { padding: 16px 14px; border-radius: 16px; }
            .sy-row { padding: 10px 12px; }
            .sy-row b { font-size: 16px; }
            .sy-tot b { font-size: 15px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
@php
    $u   = auth()->user();
    $okK = (($u->role ?? '') === 'admin' or ($u->can_kyntus ?? false));
    $okT = (($u->role ?? '') === 'admin' or ($u->can_tesseo ?? false));

    $societe    = $societe ?? ($okK ? 'kyntus' : 'tesseo');
    $annee      = (int) ($annee ?? date('Y'));
    $activeType = $type ?? 'RACC';

    $defaultYears = array_values(array_unique([2024, 2025, 2026, $annee]));
    sort($defaultYears);

    $synthPageConfig = [
        'curSoc'     => $societe,
        'annee'      => $annee,
        'activeType' => $activeType,
        'okK'        => (bool) $okK,
        'okT'        => (bool) $okT,
        'baseUrl'    => route('suivi.index'),
        'synthUrl'   => route('suivi.synthese'),
    ];
@endphp

<div class="bg" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'suivi', 'tbMax' => 2200])

<div class="wrap">
    <div class="head">
        <div>
            <span class="kicker"><i class="fa-solid fa-coins"></i> Synthèse &amp; Évolution</span>
            <h1>Synthèse VF <span>· {{ $annee }}</span></h1>
            <p>Récapitulatif Kyntus &amp; Tisseo et évolution mensuelle par catégorie.</p>
        </div>

        <div class="tools">
            <a class="btn-back" href="{{ route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $activeType]) }}">
                <i class="fa-solid fa-arrow-left"></i> Retour au suivi mensuel
            </a>
            <select class="yr" id="syYearSelect" onchange="location.href=this.value">
                @foreach($defaultYears as $y)
                    <option value="{{ route('suivi.synthese', ['societe' => $societe, 'annee' => $y, 'type' => $activeType]) }}" {{ (int) $y === $annee ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- 1. SYNTHÈSE MT VALIDÉ VF -->
    <section class="sy-card" aria-label="Synthèse MT validé VF">
        <div class="sy-head">
            <div class="sy-title-wrap">
                <span class="sy-title-ic"><i class="fa-solid fa-coins"></i></span>
                <div>
                    <h2>Synthèse MT validé VF · {{ $annee }}</h2>
                    <p>Cliquez sur une catégorie pour ouvrir le détail mensuel correspondant</p>
                </div>
            </div>
        </div>
        <div class="sy-grid" id="syGrid"></div>
    </section>

    <!-- 2. GRAPHE ÉVOLUTION MENSUELLE -->
    <section class="chart-card" id="chartSection" aria-label="Évolution mensuelle par catégorie">
        <div class="chart-top">
            <div>
                <h2 class="chart-title"><i class="fa-solid fa-chart-line"></i> Évolution mensuelle par catégorie (M01 → M12)</h2>
                <p class="chart-sub" id="chartSub">Comparez les courbes sur les 12 mois ({{ $annee }})</p>
            </div>
            <div class="c-pill-group" id="chartSocPills">
                @if($okK)
                    <button type="button" class="c-pill {{ $societe === 'kyntus' ? 'on' : '' }}" data-csoc="kyntus">Kyntus</button>
                @endif
                @if($okT)
                    <button type="button" class="c-pill {{ $societe === 'tesseo' ? 'on' : '' }}" data-csoc="tesseo">Tisseo</button>
                @endif
                @if($okK && $okT)
                    <button type="button" class="c-pill" data-csoc="all">Kyntus + Tisseo</button>
                @endif
            </div>
        </div>

        <div class="chart-controls">
            <div class="c-pill-group" id="chartCatPills"></div>
            <div class="c-pill-group" id="chartMetricPills">
                <button type="button" class="c-pill on" data-cmetric="valide">MT validé VF</button>
                <button type="button" class="c-pill" data-cmetric="att">MT Attachement</button>
            </div>
        </div>

        <div class="chart-legends" id="chartLegends"></div>

        <div class="chart-stage" id="chartStage">
            <svg id="chartSvg" viewBox="0 0 1000 280" preserveAspectRatio="none"></svg>
            <div class="chart-skeleton" id="chartSkeleton">
                <div class="sk-line"></div><div class="sk-line"></div><div class="sk-line"></div>
                <div class="sk-line"></div><div class="sk-line"></div><div class="sk-line"></div>
            </div>
            <div class="chart-tip" id="chartTip"></div>
        </div>
    </section>
</div>

<script>
(function () {
    'use strict';

    /* ===================== CONFIG ===================== */
    var CFG         = @json($synthPageConfig);
    var CUR_SOC     = CFG.curSoc;
    var ANNEE       = CFG.annee;
    var ACTIVE_TYPE = CFG.activeType;
    var OK_K        = CFG.okK;
    var OK_T        = CFG.okT;
    var BASE_URL    = CFG.baseUrl;
    var SYNTH_URL   = CFG.synthUrl;

    var DEFAULT_TYPES_K = ['RACC', 'SAV', 'PRESTA', 'B2B RACC', 'B2B SAV'];
    var DEFAULT_TYPES_T = ['RACC', 'SAV', 'PRESTA', 'B2B RACC'];

    var SOC_TYPES = {
        kyntus: DEFAULT_TYPES_K.slice(),
        tesseo: DEFAULT_TYPES_T.slice()
    };
    var STORE      = {};
    var FETCHING   = {};
    var SERIES_CACHE = {};
    var CACHE_VERSION = 0;

    var COLORS = {
        'RACC': '#3b82f6',
        'SAV': '#f59e0b',
        'PRESTA': '#10b981',
        'B2B RACC': '#8b5cf6',
        'B2B SAV': '#ec4899'
    };
    var FALLBACK_COLORS = ['#06b6d4', '#f97316', '#84cc16', '#e11d48'];
    function getColor(t, idx) { return COLORS[t] || FALLBACK_COLORS[idx % FALLBACK_COLORS.length]; }

    function getTypesForSoc(socMode) {
        if (socMode === 'kyntus') return SOC_TYPES.kyntus || DEFAULT_TYPES_K;
        if (socMode === 'tesseo') return SOC_TYPES.tesseo || DEFAULT_TYPES_T;
        var merged = [];
        if (OK_K) (SOC_TYPES.kyntus || DEFAULT_TYPES_K).forEach(function (t) { if (merged.indexOf(t) === -1) merged.push(t); });
        if (OK_T) (SOC_TYPES.tesseo || DEFAULT_TYPES_T).forEach(function (t) { if (merged.indexOf(t) === -1) merged.push(t); });
        return merged.length ? merged : DEFAULT_TYPES_K;
    }

    var MOIS_SHORT = ['M01','M02','M03','M04','M05','M06','M07','M08','M09','M10','M11','M12'];
    var MOIS_FULL  = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];

    var fmtEur = function (n) {
        return (Number(n) || 0).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).replace(/[\u202f\u00a0]/g, ' ') + ' €';
    };
    var fmtShortEur = function (n) {
        var v = Number(n) || 0;
        if (Math.abs(v) >= 1000000) return (v / 1000000).toLocaleString('fr-FR', { maximumFractionDigits: 2 }).replace(/[\u202f\u00a0]/g, ' ') + ' M€';
        if (Math.abs(v) >= 1000) return (v / 1000).toLocaleString('fr-FR', { maximumFractionDigits: 1 }).replace(/[\u202f\u00a0]/g, ' ') + ' k€';
        return Math.round(v).toLocaleString('fr-FR').replace(/[\u202f\u00a0]/g, ' ') + ' €';
    };

    /* ===================== FETCH ===================== */
    function fetchSocData(targetSoc) {
        if (STORE[targetSoc]) return Promise.resolve(STORE[targetSoc]);
        if (FETCHING[targetSoc]) return FETCHING[targetSoc];

        var url = BASE_URL + '?societe=' + encodeURIComponent(targetSoc) + '&annee=' + encodeURIComponent(ANNEE) + '&type=' + encodeURIComponent(ACTIVE_TYPE);
        FETCHING[targetSoc] = fetch(url, { credentials: 'same-origin' })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var el = doc.getElementById('suiviSynthData');
                if (el) {
                    try {
                        var j = JSON.parse(el.textContent || '{}');
                        if (Array.isArray(j.types) && j.types.length) SOC_TYPES[targetSoc] = j.types;
                        STORE[targetSoc] = j.data || {};
                    } catch (e) { STORE[targetSoc] = {}; }
                } else {
                    STORE[targetSoc] = {};
                }
                CACHE_VERSION++;
                SERIES_CACHE = {};
                FETCHING[targetSoc] = null;
                return STORE[targetSoc];
            })
            .catch(function () {
                STORE[targetSoc] = {};
                FETCHING[targetSoc] = null;
                return STORE[targetSoc];
            });
        return FETCHING[targetSoc];
    }

    /* ===================== SYNTH CARDS ===================== */
    var syGrid = document.getElementById('syGrid');

    function renderSynthCards() {
        if (!syGrid) return;
        var cols = [];
        if (OK_K) cols.push({ key: 'kyntus', label: 'Kyntus', cls: '' });
        if (OK_T) cols.push({ key: 'tesseo', label: 'Tisseo', cls: 'tesseo' });

        var html = '';
        cols.forEach(function (c) {
            var d = STORE[c.key];
            var loading = !d;
            var colTypes = getTypesForSoc(c.key);
            var socSum = 0;

            colTypes.forEach(function (t) {
                var item = d && d[t] ? d[t] : null;
                socSum += item ? (Number(item.totalVal) || 0) : 0;
            });

            html += '<div class="sy-col ' + c.cls + '">';
            html += '<div class="sy-col-h">'
                  + '<span class="sy-soc-name"><span class="sy-soc-dot"></span>' + c.label + '</span>'
                  + '<span class="sy-yr-badge">' + ANNEE + '</span>'
                  + '</div>';

            colTypes.forEach(function (t, idx) {
                var item = d && d[t] ? d[t] : null;
                var val = item ? (Number(item.totalVal) || 0) : 0;
                var col = getColor(t, idx);
                var pct = (!loading && socSum > 0) ? Math.min(100, Math.max(0, (val / socSum) * 100)) : 0;
                var href = BASE_URL + '?societe=' + encodeURIComponent(c.key) + '&annee=' + ANNEE + '&type=' + encodeURIComponent(t);
                var valCls = loading ? '' : (val !== 0 ? 'has-val' : 'is-zero');

                var valHtml = loading
                    ? '<span class="sk-shimmer"></span>'
                    : fmtEur(val);

                var subHtml = loading
                    ? '<span class="sk-shimmer sm"></span>'
                    : (socSum > 0 ? pct.toFixed(1).replace('.', ',') + ' % du total' : 'Aucune donnée');

                html += '<a class="sy-row" href="' + href + '">'
                      + '<div class="sy-row-top">'
                      +   '<div class="sy-cat-label">'
                      +     '<span class="sy-cat-name">' + t + '</span>'
                      +     '<span class="sy-cat-sub">' + subHtml + '</span>'
                      +   '</div>'
                      +   '<span class="sy-val-wrap">'
                      +     '<b class="' + valCls + '">' + valHtml + '</b>'
                      +     '<i class="fa-solid fa-chevron-right sy-arrow"></i>'
                      +   '</span>'
                      + '</div>'
                      + '<div class="sy-bar-track"><div class="sy-bar-fill" style="width:' + pct.toFixed(1) + '%;background:linear-gradient(90deg,' + col + 'aa,' + col + ');color:' + col + '"></div></div>'
                      + '</a>';
            });

            var totHtml = loading ? '<span class="sk-shimmer lg"></span>' : fmtEur(socSum);
            html += '<div class="sy-tot">'
                  + '<span><i class="fa-solid fa-calculator"></i> Total ' + c.label + '</span>'
                  + '<b>' + totHtml + '</b>'
                  + '</div>';
            html += '</div>';
        });

        syGrid.innerHTML = html;
    }

    /* ===================== CHART ===================== */
    var chartSoc    = CUR_SOC;
    var chartCat    = 'ALL';
    var chartMetric = 'valide';
    var hiddenCats  = {};

    var catPillsEl   = document.getElementById('chartCatPills');
    var legContainer = document.getElementById('chartLegends');
    var svgEl        = document.getElementById('chartSvg');
    var tipEl        = document.getElementById('chartTip');
    var stageEl      = document.getElementById('chartStage');
    var chartSubEl   = document.getElementById('chartSub');
    var chartSkelEl  = document.getElementById('chartSkeleton');

    function getSeriesFor(socMode, metric) {
        var cacheKey = CACHE_VERSION + '|' + socMode + '|' + metric;
        if (SERIES_CACHE[cacheKey]) return SERIES_CACHE[cacheKey];

        var series = [];
        var list = getTypesForSoc(socMode);
        list.forEach(function (t, idx) {
            var arr = [0,0,0,0,0,0,0,0,0,0,0,0];
            var socs = socMode === 'all' ? ['kyntus', 'tesseo'] : [socMode];
            socs.forEach(function (sKey) {
                var d = STORE[sKey] && STORE[sKey][t];
                if (d && Array.isArray(d[metric])) {
                    for (var i = 0; i < 12; i++) arr[i] += Number(d[metric][i]) || 0;
                }
            });
            var sum = arr.reduce(function (a, b) { return a + b; }, 0);
            series.push({
                type: t,
                color: getColor(t, idx),
                values: arr,
                total: Math.round(sum * 100) / 100
            });
        });
        SERIES_CACHE[cacheKey] = series;
        return series;
    }

    function renderCatPills() {
        if (!catPillsEl) return;
        var list = getTypesForSoc(chartSoc);
        if (chartCat !== 'ALL' && list.indexOf(chartCat) === -1) chartCat = 'ALL';

        if (chartSubEl) {
            var labelList = list.length > 1
                ? list.slice(0, -1).join(', ') + ' et ' + list[list.length - 1]
                : (list[0] || '');
            chartSubEl.textContent = 'Comparez les courbes ' + labelList + ' sur les 12 mois (' + ANNEE + ')';
        }

        var html = '<button type="button" class="c-pill ' + (chartCat === 'ALL' ? 'on' : '') + '" data-ccat="ALL">Tous</button>';
        list.forEach(function (t, idx) {
            var col = getColor(t, idx);
            html += '<button type="button" class="c-pill ' + (chartCat === t ? 'on' : '') + '" data-ccat="' + t + '">'
                  + '<span class="c-dot" style="background:' + col + '"></span>' + t + '</button>';
        });
        catPillsEl.innerHTML = html;
    }

    function renderChart() {
        if (!svgEl) return;
        var allSeries = getSeriesFor(chartSoc, chartMetric);

        if (legContainer) {
            legContainer.innerHTML = allSeries.map(function (s) {
                var isOff = (chartCat !== 'ALL' && chartCat !== s.type) || !!hiddenCats[s.type];
                return '<div class="c-leg ' + (isOff ? 'off' : '') + '" data-lcat="' + s.type + '">'
                     + '<span class="line-ic" style="background:' + s.color + '"></span>'
                     + '<span>' + s.type + '</span>'
                     + '<b>' + fmtShortEur(s.total) + '</b>'
                     + '</div>';
            }).join('');
        }

        var visible = allSeries.filter(function (s) {
            if (chartCat !== 'ALL') return s.type === chartCat;
            return !hiddenCats[s.type];
        });

        var maxVal = 0;
        visible.forEach(function (s) {
            s.values.forEach(function (v) { if (v > maxVal) maxVal = v; });
        });

        var yMax = 1000;
        if (maxVal > 0) {
            var rawStep = maxVal / 5;
            var mag = Math.pow(10, Math.floor(Math.log10(rawStep)));
            var norm = rawStep / mag;
            var step = norm <= 1 ? mag : norm <= 2 ? 2 * mag : norm <= 5 ? 5 * mag : 10 * mag;
            yMax = step * 5;
        }

        var W = 1000, H = 280;
        var padL = 74, padR = 24, padT = 18, padB = 36;
        var plotW = W - padL - padR;
        var plotH = H - padT - padB;

        var xAt = function (i) { return padL + (plotW * i) / 11; };
        var yAt = function (v) {
            var clamped = Math.max(0, v);
            return padT + plotH - (clamped / yMax) * plotH;
        };

        var out = '';
        out += '<defs><filter id="lineGlow" x="-10%" y="-30%" width="120%" height="160%">'
             + '<feGaussianBlur stdDeviation="2.5" result="blur"/>'
             + '<feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>'
             + '</filter></defs>';

        for (var g = 0; g <= 5; g++) {
            var valTick = (yMax / 5) * g;
            var yy = yAt(valTick);
            out += '<line x1="' + padL + '" y1="' + yy.toFixed(1) + '" x2="' + (W - padR) + '" y2="' + yy.toFixed(1) + '" stroke="rgba(148,163,184,0.11)" stroke-width="1"/>';
            out += '<text x="' + (padL - 12) + '" y="' + (yy + 4).toFixed(1) + '" text-anchor="end" fill="#64748b" font-family="JetBrains Mono, monospace" font-size="11" font-weight="800">' + fmtShortEur(valTick) + '</text>';
        }

        for (var m = 0; m < 12; m++) {
            var xx = xAt(m);
            out += '<line x1="' + xx.toFixed(1) + '" y1="' + padT + '" x2="' + xx.toFixed(1) + '" y2="' + (padT + plotH) + '" stroke="rgba(148,163,184,0.07)" stroke-width="1"/>';
            out += '<text x="' + xx.toFixed(1) + '" y="' + (H - 10) + '" text-anchor="middle" fill="#7c92ba" font-family="JetBrains Mono, monospace" font-size="11" font-weight="800">' + MOIS_SHORT[m] + '</text>';
        }

        out += '<line id="cHoverLine" x1="0" y1="' + padT + '" x2="0" y2="' + (padT + plotH) + '" stroke="rgba(96,165,250,0.45)" stroke-width="1.5" stroke-dasharray="4 4" style="display:none"/>';

        visible.forEach(function (s) {
            var pts = s.values.map(function (v, idx) {
                return xAt(idx).toFixed(1) + ',' + yAt(v).toFixed(1);
            }).join(' ');
            out += '<polyline fill="none" stroke="' + s.color + '" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" filter="url(#lineGlow)" points="' + pts + '"/>';
            s.values.forEach(function (v, idx) {
                if (v > 0) {
                    out += '<circle cx="' + xAt(idx).toFixed(1) + '" cy="' + yAt(v).toFixed(1) + '" r="3.6" fill="' + s.color + '" stroke="#09142c" stroke-width="1.5"/>';
                }
            });
        });

        var colW = plotW / 11;
        for (var h = 0; h < 12; h++) {
            var rx = xAt(h) - colW / 2;
            out += '<rect class="c-hit" data-midx="' + h + '" x="' + rx.toFixed(1) + '" y="' + padT + '" width="' + colW.toFixed(1) + '" height="' + plotH + '" fill="transparent" style="cursor:crosshair"/>';
        }

        svgEl.innerHTML = out;

        if (chartSkelEl) chartSkelEl.classList.add('hidden');

        var hLine = document.getElementById('cHoverLine');

        if (!svgEl._hoverBound) {
            svgEl._hoverBound = true;

            svgEl.addEventListener('mouseover', function (e) {
                var rect = e.target.closest('.c-hit');
                if (!rect) return;
                var idx = parseInt(rect.getAttribute('data-midx'), 10);

                var visSeries = getSeriesFor(chartSoc, chartMetric).filter(function (s) {
                    if (chartCat !== 'ALL') return s.type === chartCat;
                    return !hiddenCats[s.type];
                });

                var cx = xAt(idx);
                if (hLine) {
                    hLine.setAttribute('x1', cx.toFixed(1));
                    hLine.setAttribute('x2', cx.toFixed(1));
                    hLine.style.display = '';
                }

                if (tipEl) {
                    var rowsHtml = visSeries.map(function (s) {
                        return '<div class="tt-r">'
                             + '<span class="tt-l"><span class="c-dot" style="background:' + s.color + '"></span>' + s.type + '</span>'
                             + '<b class="tt-v">' + fmtEur(s.values[idx]) + '</b>'
                             + '</div>';
                    }).join('');
                    tipEl.innerHTML = '<div class="tt-h">' + MOIS_FULL[idx] + ' (' + MOIS_SHORT[idx] + ') · ' + ANNEE + '</div>' + (rowsHtml || '<div class="tt-r">Aucune courbe active</div>');
                    tipEl.classList.add('show');

                    var pct = (cx / W) * 100;
                    tipEl.style.top = '14px';
                    if (pct > 68) {
                        tipEl.style.left = 'auto';
                        tipEl.style.right = ((100 - pct) + 2) + '%';
                    } else {
                        tipEl.style.right = 'auto';
                        tipEl.style.left = (pct + 2) + '%';
                    }
                }
            });

            svgEl.addEventListener('mouseleave', function () {
                if (hLine) hLine.style.display = 'none';
                if (tipEl) tipEl.classList.remove('show');
            });
        }
    }

    /* ===================== ÉVÉNEMENTS ===================== */
    var socPillsEl = document.getElementById('chartSocPills');
    if (socPillsEl) {
        socPillsEl.addEventListener('click', function (e) {
            var b = e.target.closest('[data-csoc]');
            if (!b) return;
            chartSoc = b.getAttribute('data-csoc');
            hiddenCats = {};
            socPillsEl.querySelectorAll('.c-pill').forEach(function (x) { x.classList.toggle('on', x === b); });
            renderCatPills();
            renderChart();
        });
    }

    if (catPillsEl) {
        catPillsEl.addEventListener('click', function (e) {
            var b = e.target.closest('[data-ccat]');
            if (!b) return;
            chartCat = b.getAttribute('data-ccat');
            hiddenCats = {};
            renderCatPills();
            renderChart();
        });
    }

    var metricPillsEl = document.getElementById('chartMetricPills');
    if (metricPillsEl) {
        metricPillsEl.addEventListener('click', function (e) {
            var b = e.target.closest('[data-cmetric]');
            if (!b) return;
            chartMetric = b.getAttribute('data-cmetric');
            metricPillsEl.querySelectorAll('.c-pill').forEach(function (x) { x.classList.toggle('on', x === b); });
            renderChart();
        });
    }

    if (legContainer) {
        legContainer.addEventListener('click', function (e) {
            var item = e.target.closest('[data-lcat]');
            if (!item) return;
            var t = item.getAttribute('data-lcat');
            if (chartCat !== 'ALL') {
                chartCat = 'ALL';
                hiddenCats = {};
                renderCatPills();
            } else {
                hiddenCats[t] = !hiddenCats[t];
            }
            renderChart();
        });
    }

    /* ===================== INIT ===================== */
    renderSynthCards();
    renderCatPills();
    renderChart();

    var jobs = [];
    if (OK_K) jobs.push(fetchSocData('kyntus').then(function () { renderSynthCards(); renderCatPills(); renderChart(); }));
    if (OK_T) jobs.push(fetchSocData('tesseo').then(function () { renderSynthCards(); renderCatPills(); renderChart(); }));
    if (jobs.length) Promise.all(jobs).catch(function () {});
})();
</script>
</body>
</html>