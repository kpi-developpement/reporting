<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Reporting / Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --white: #ffffff;
            --bg-ice: #f4f8ff;
            --navy-950: #091834;
            --navy-900: #0d2247;
            --navy-800: #163366;
            --blue-700: #1d4ed8;
            --blue-600: #2563eb;
            --blue-500: #3b82f6;
            --blue-400: #60a5fa;
            --sky-500: #0284c7;
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;

            --ink-900: #0c1c38;
            --ink-700: #334a70;
            --ink-500: #607599;
            --ink-400: #8da0bf;

            --line: rgba(13, 34, 71, 0.09);
            --line-strong: rgba(37, 99, 235, 0.24);
            --shadow-sm: 0 8px 24px -12px rgba(13, 34, 71, 0.14);
            --shadow-md: 0 18px 40px -18px rgba(13, 34, 71, 0.18);
            --shadow-blue: 0 24px 48px -18px rgba(37, 99, 235, 0.36);
        }

        /* =========================================
           DARK MODE VARIABLES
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
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-ice);
            color: var(--ink-900);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            transition: background-color 0.35s ease, color 0.35s ease;
        }

        /* =========================================
           BACKGROUND
           ========================================= */
        .bg-scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background: linear-gradient(180deg, #ffffff 0%, #f3f7ff 100%);
            transition: background 0.35s ease;
        }

        html[data-theme="dark"] .bg-scene {
            background: linear-gradient(180deg, #050d1c 0%, #091833 100%);
        }

        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(37, 99, 235, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37, 99, 235, 0.045) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 85% 80% at 50% 30%, #000 35%, transparent 100%);
        }

        html[data-theme="dark"] .bg-grid {
            background-image:
                linear-gradient(rgba(96, 165, 250, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(96, 165, 250, 0.06) 1px, transparent 1px);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.32;
            animation: floatOrb 16s ease-in-out infinite alternate;
            will-change: transform;
        }

        .orb-1 {
            width: 540px;
            height: 540px;
            top: -210px;
            left: -100px;
            background: radial-gradient(circle, #93c5fd, #dbeafe);
            animation-duration: 18s;
        }

        .orb-2 {
            width: 460px;
            height: 460px;
            bottom: -180px;
            right: -100px;
            background: radial-gradient(circle, #bae6fd, #bfdbfe);
            animation-duration: 21s;
            animation-delay: -6s;
        }

        html[data-theme="dark"] .orb-1 {
            background: radial-gradient(circle, rgba(37, 99, 235, 0.45), rgba(37, 99, 235, 0));
            opacity: 0.42;
        }

        html[data-theme="dark"] .orb-2 {
            background: radial-gradient(circle, rgba(2, 132, 199, 0.4), rgba(2, 132, 199, 0));
            opacity: 0.38;
        }

        @keyframes floatOrb {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(45px, -30px) scale(1.08); }
            100% { transform: translate(-35px, 40px) scale(0.95); }
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.25;
            animation: riseParticle linear infinite;
        }

        html[data-theme="dark"] .particle {
            background: #60a5fa !important;
            opacity: 0.2;
        }

        @keyframes riseParticle {
            0%   { transform: translateY(105vh) scale(0.6); opacity: 0; }
            15%  { opacity: 0.35; }
            85%  { opacity: 0.35; }
            100% { transform: translateY(-10vh) scale(1.1); opacity: 0; }
        }

        /* =========================================
           MAIN LAYOUT
           ========================================= */
        .shell {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            padding: 18px 26px 26px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* =========================================
           HERO BANNER
           ========================================= */
        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding: 20px 28px;
            margin-bottom: 18px;
            border-radius: 22px;
            background: linear-gradient(135deg, #ffffff 0%, #f7faff 60%, #edf4ff 100%);
            border: 1px solid var(--blue-100);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }

        html[data-theme="dark"] .hero {
            background: linear-gradient(135deg, #0c1d3a 0%, #09162e 65%, #0f254a 100%);
            border-color: rgba(96, 165, 250, 0.22);
        }

        .hero::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 5px;
            background: linear-gradient(180deg, var(--navy-900), var(--blue-600), #38bdf8);
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(105deg, transparent, rgba(255, 255, 255, 0.85), transparent);
            animation: heroSweep 7s ease-in-out infinite;
            pointer-events: none;
        }

        html[data-theme="dark"] .hero::before {
            background: linear-gradient(105deg, transparent, rgba(96, 165, 250, 0.14), transparent);
        }

        @keyframes heroSweep {
            0%   { left: -80%; }
            45%  { left: 140%; }
            100% { left: 140%; }
        }

        .hero-left { position: relative; z-index: 1; }

        .hero-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--navy-900);
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            box-shadow: 0 8px 18px -6px rgba(13, 34, 71, 0.45);
        }

        html[data-theme="dark"] .live-badge {
            background: #173466;
            border: 1px solid rgba(96, 165, 250, 0.32);
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue-700);
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        html[data-theme="dark"] .role-pill {
            color: #93c5fd;
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75);
            animation: pulseDot 1.9s infinite;
        }

        @keyframes pulseDot {
            0%   { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75); }
            70%  { box-shadow: 0 0 0 8px rgba(56, 189, 248, 0); }
            100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
        }

        .hero h1 {
            margin: 0 0 4px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(20px, 2.5vw, 27px);
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--ink-900);
        }

        .hero h1 span {
            background: linear-gradient(90deg, var(--navy-900), var(--blue-600), #0284c7, var(--navy-900));
            background-size: 250% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradText 6s linear infinite;
        }

        html[data-theme="dark"] .hero h1 span {
            background: linear-gradient(90deg, #e0f2fe, #60a5fa, #38bdf8, #e0f2fe);
            background-size: 250% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes gradText { to { background-position: 250% center; } }

        .hero p {
            margin: 0;
            font-size: 13px;
            color: var(--ink-500);
        }

        .hero-clock {
            position: relative;
            z-index: 1;
            text-align: right;
            padding: 12px 18px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--navy-900), var(--navy-950));
            color: #ffffff;
            border: 1px solid rgba(147, 197, 253, 0.22);
            box-shadow: 0 16px 32px -14px rgba(13, 34, 71, 0.52);
            min-width: 190px;
        }

        html[data-theme="dark"] .hero-clock {
            background: linear-gradient(135deg, #061022, #0b1c3d);
            border-color: rgba(96, 165, 250, 0.32);
        }

        .clock-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 2px;
        }

        .clock-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .clock-date {
            font-size: 11px;
            color: #cbd5e1;
            text-transform: capitalize;
            margin-top: 2px;
        }

        /* =========================================
           KPI STATS + SPARKLINES SVG (SOMBRE AU SURVOL)
           ========================================= */
        .main-block {
            margin-bottom: auto;
            padding-bottom: 22px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat {
            --spark-color: var(--blue-600);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 16px 12px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(.34, 1.56, .64, 1),
                        background-color 0.35s ease,
                        border-color 0.3s ease,
                        box-shadow 0.35s ease;
        }

        html[data-theme="dark"] .stat {
            --spark-color: #60a5fa;
        }

        .stat::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue-600), #38bdf8);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s cubic-bezier(.22, 1, .36, 1);
        }

        .stat:hover {
            --spark-color: #38bdf8;
            transform: translateY(-5px);
            background-color: #0b1f42;
            border-color: rgba(96, 165, 250, 0.45);
            box-shadow: 0 20px 38px -14px rgba(9, 24, 52, 0.55);
        }

        html[data-theme="dark"] .stat:hover {
            --spark-color: #38bdf8;
            background-color: #132d5c;
            border-color: rgba(96, 165, 250, 0.62);
            box-shadow: 0 20px 42px -14px rgba(0, 0, 0, 0.72), 0 0 22px -8px rgba(56, 189, 248, 0.45);
        }

        .stat:hover::after { transform: scaleX(1); }

        .stat-top {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .stat-info {
            min-width: 0;
        }

        .stat-ico {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 16px;
            color: var(--blue-600);
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            flex: none;
            transition: all 0.35s cubic-bezier(.34, 1.56, .64, 1);
        }

        html[data-theme="dark"] .stat-ico {
            color: #60a5fa;
        }

        .stat:hover .stat-ico {
            transform: scale(1.1) rotate(-7deg);
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 10px 20px -6px rgba(56, 189, 248, 0.55);
        }

        .stat-info > b {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: var(--ink-900);
            line-height: 1.2;
            transition: color 0.3s ease;
        }

        .stat-info > b.is-date {
            font-size: 13px;
            padding-top: 2px;
        }

        .stat-info > span {
            display: block;
            font-size: 11.5px;
            color: var(--ink-500);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .stat:hover .stat-info > b { color: #ffffff; }
        .stat:hover .stat-info > span { color: #93c5fd; }

        /* Mini-graphiques SVG */
        .stat-spark-box {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-top: 8px;
            border-top: 1px solid var(--line);
            transition: border-color 0.3s ease;
        }

        .stat:hover .stat-spark-box {
            border-top-color: rgba(147, 197, 253, 0.16);
        }

        .spark-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 0.35px;
            color: var(--ink-400);
            transition: color 0.3s ease;
        }

        .spark-meta strong {
            font-weight: 700;
            color: var(--blue-700);
            white-space: nowrap;
            transition: color 0.3s ease;
        }

        html[data-theme="dark"] .spark-meta strong {
            color: #93c5fd;
        }

        .stat:hover .spark-meta {
            color: #94a3b8;
        }

        .stat:hover .spark-meta strong {
            color: #7dd3fc;
        }

        .spark-wrap {
            position: relative;
            width: 100%;
            height: 28px;
        }

        .spark-svg {
            display: block;
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .spark-stop-top {
            stop-color: var(--spark-color);
            stop-opacity: 0.24;
            transition: stop-color 0.3s ease, stop-opacity 0.3s ease;
        }

        .stat:hover .spark-stop-top {
            stop-opacity: 0.36;
        }

        .spark-stop-bot {
            stop-color: var(--spark-color);
            stop-opacity: 0;
        }

        .spark-line {
            fill: none;
            stroke: var(--spark-color);
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
            vector-effect: non-scaling-stroke;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            animation: drawSpark 0.9s cubic-bezier(.22, 1, .36, 1) forwards;
            animation-delay: var(--sd, 160ms);
            transition: stroke 0.3s ease;
        }

        .spark-dot {
            position: absolute;
            width: 6.5px;
            height: 6.5px;
            border-radius: 50%;
            background: var(--spark-color);
            border: 1.5px solid var(--white);
            transform: translate(-50%, -50%) scale(0);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
            animation: popSparkDot 0.35s cubic-bezier(.34, 1.56, .64, 1) forwards;
            animation-delay: calc(var(--sd, 160ms) + 700ms);
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
            pointer-events: none;
        }

        .stat:hover .spark-dot {
            border-color: #0b1f42;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.28), 0 0 10px rgba(56, 189, 248, 0.65);
        }

        html[data-theme="dark"] .stat:hover .spark-dot {
            border-color: #132d5c;
        }

        @keyframes drawSpark {
            to { stroke-dashoffset: 0; }
        }

        @keyframes popSparkDot {
            to { transform: translate(-50%, -50%) scale(1); }
        }

        /* =========================================
           SECTION HEADER & BARRE DE RECHERCHE CENTRÉE
           ========================================= */
        .sec-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0 4px 12px;
        }

        .sec-head h3 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 9px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--ink-900);
        }

        .sec-head h3::before {
            content: "";
            width: 4px;
            height: 18px;
            border-radius: 99px;
            background: linear-gradient(180deg, var(--navy-900), var(--blue-600));
        }

        html[data-theme="dark"] .sec-head h3::before {
            background: linear-gradient(180deg, #60a5fa, #2563eb);
        }

        .sec-head small {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--ink-400);
        }

        .search-bar {
            width: 100%;
            max-width: 520px;
            margin: 0 auto 18px;
        }

        .search-wrap {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 14px;
            height: 46px;
            border-radius: 15px;
            background: var(--white);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-sm);
            transition: background-color 0.3s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .search-wrap:focus-within {
            border-color: var(--blue-500);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.16), var(--shadow-sm);
        }

        html[data-theme="dark"] .search-wrap {
            border-color: rgba(96, 165, 250, 0.22);
        }

        html[data-theme="dark"] .search-wrap:focus-within {
            border-color: #60a5fa;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.24), var(--shadow-sm);
        }

        .search-ico {
            color: var(--blue-600);
            font-size: 14px;
            flex-shrink: 0;
        }

        html[data-theme="dark"] .search-ico {
            color: #60a5fa;
        }

        .search-input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink-900);
            font-family: 'Inter', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
        }

        .search-input::placeholder {
            color: var(--ink-400);
        }

        .search-count {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            color: var(--ink-500);
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            padding: 3px 9px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        html[data-theme="dark"] .search-count {
            color: #93c5fd;
        }

        .search-clear {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            border: 0;
            display: grid;
            place-items: center;
            cursor: pointer;
            background: #f1f5f9;
            color: var(--ink-500);
            font-size: 12px;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .search-clear[hidden] {
            display: none;
        }

        .search-clear:hover {
            background: var(--blue-600);
            color: #ffffff;
        }

        html[data-theme="dark"] .search-clear {
            background: rgba(148, 163, 184, 0.16);
            color: #cbd5e1;
        }

        html[data-theme="dark"] .search-clear:hover {
            background: #3b82f6;
            color: #ffffff;
        }

        /* =========================================
           COMPACT CARDS (REVEAL SOMBRE PROGRESSIF + WATERMARK FLUIDE)
           ========================================= */
        .soc-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            perspective: 1200px;
        }

        .soc.is-hidden {
            display: none !important;
        }

        .no-results {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 38px 20px;
            text-align: center;
            border-radius: 20px;
            background: var(--white);
            border: 1px dashed var(--line-strong);
            color: var(--ink-500);
            box-shadow: var(--shadow-sm);
        }

        .no-results[hidden] {
            display: none;
        }

        .no-results i {
            font-size: 28px;
            color: var(--blue-500);
            opacity: 0.8;
        }

        .no-results p {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink-700);
        }

        .no-results button {
            margin-top: 4px;
            padding: 8px 16px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            font-size: 12.5px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, var(--blue-600), var(--sky-500));
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.5);
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .no-results button:hover {
            transform: translateY(-2px);
        }

        .soc {
            --mx: 50%;
            --my: 50%;
            --s1: #0d2247;
            --s2: #2563eb;
            --s3: #38bdf8;
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 20px 22px 18px;
            overflow: hidden;
            background-color: var(--white);
            border: 1px solid var(--line);
            border-radius: 20px;
            text-decoration: none;
            color: inherit;
            box-shadow: var(--shadow-sm);
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.25s ease-out,
                        background-color 0.35s ease,
                        border-color 0.35s ease,
                        box-shadow 0.35s ease;
        }

        a.soc:focus-visible {
            outline: 3px solid var(--blue-500);
            outline-offset: 3px;
        }

        .soc.kyntus   { --s1: #0d2247; --s2: #2563eb; --s3: #60a5fa; }
        .soc.tesseo   { --s1: #0c3154; --s2: #0284c7; --s3: #38bdf8; }
        .soc.ptt      { --s1: #162b5c; --s2: #1d4ed8; --s3: #60a5fa; }
        .soc.penalite { --s1: #102042; --s2: #3b82f6; --s3: #93c5fd; }

        .soc::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            z-index: 6;
            background: linear-gradient(90deg, var(--s1), var(--s2), var(--s3), var(--s1));
            background-size: 240% 100%;
            animation: barFlow 4.2s linear infinite;
        }

        @keyframes barFlow {
            0%   { background-position: 0% 50%; }
            100% { background-position: 240% 50%; }
        }

        /* Watermark caché dans la couche claire, affiché uniquement dans la couche sombre */
        .soc > .soc-bg-text {
            display: none;
        }

        /* Couche sombre clonée découpée par le cercle qui grandit vers le centre */
        .soc-dark-clone {
            position: absolute;
            inset: 0;
            z-index: 4;
            display: flex;
            flex-direction: column;
            padding: inherit;
            background-color: #0b1f42;
            border-radius: inherit;
            overflow: hidden;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
            clip-path: circle(0px at 50% 50%);
            -webkit-clip-path: circle(0px at 50% 50%);
            will-change: clip-path;
        }

        html[data-theme="dark"] .soc-dark-clone {
            background-color: #122b57;
        }

        .soc-dark-clone::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background: radial-gradient(340px circle at var(--mx) var(--my), rgba(59, 130, 246, 0.28), transparent 65%);
            pointer-events: none;
        }

        /* Watermark fluide qui suit la souris à l'intérieur du cercle sombre */
        .soc-bg-text {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
            white-space: nowrap;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(46px, 5.8vw, 80px);
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(96, 165, 250, 0.16);
            -webkit-text-stroke: 1.5px rgba(147, 197, 253, 0.42);
            text-shadow: 0 0 36px rgba(59, 130, 246, 0.35);
            will-change: transform;
            transform: translate3d(var(--bgx, 50%), var(--bgy, 50%), 0)
                       translate(-50%, -50%)
                       rotate(var(--bg-rot, 0deg))
                       scale(var(--bg-scale, 0.72));
        }

        html[data-theme="dark"] .soc-bg-text {
            color: rgba(96, 165, 250, 0.22);
            -webkit-text-stroke-color: rgba(147, 197, 253, 0.5);
        }

        /* Click Ripple Wave */
        .card-ripple {
            position: absolute;
            border-radius: 50%;
            transform: scale(0);
            background: radial-gradient(circle, rgba(56, 189, 248, 0.42) 0%, rgba(37, 99, 235, 0.18) 55%, transparent 100%);
            animation: cardRipple 0.65s ease-out forwards;
            pointer-events: none;
            z-index: 5;
        }

        @keyframes cardRipple {
            to { transform: scale(3.5); opacity: 0; }
        }

        .soc-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .soc-ico {
            position: relative;
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--s1), var(--s2));
            box-shadow: 0 10px 20px -8px rgba(13, 34, 71, 0.55);
            transition: transform 0.45s cubic-bezier(.34, 1.56, .64, 1),
                        background 0.35s ease,
                        box-shadow 0.35s ease;
        }

        .soc-ico::after {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 16px;
            border: 2px solid #38bdf8;
            opacity: 0;
            transform: scale(0.85);
            transition: all 0.4s ease;
        }

        @keyframes icoRingPulse {
            0%   { transform: scale(1); opacity: 0.55; }
            100% { transform: scale(1.35); opacity: 0; }
        }

        .access {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            transition: color 0.3s ease, background-color 0.3s ease, border-color 0.3s ease;
        }

        .access.on {
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
        }

        html[data-theme="dark"] .access.on {
            color: #93c5fd;
        }

        .access.on .dot-ok {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--blue-600);
            box-shadow: 0 0 8px rgba(37, 99, 235, 0.75);
            animation: pulseDot 2s infinite;
        }

        html[data-theme="dark"] .access.on .dot-ok {
            background: #38bdf8;
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.85);
        }

        .access.off {
            background: #f1f5f9;
            color: var(--ink-400);
            border: 1px solid var(--line);
        }

        html[data-theme="dark"] .access.off {
            background: rgba(148, 163, 184, 0.12);
            color: #94a3b8;
        }

        .soc h2 {
            position: relative;
            z-index: 2;
            margin: 0 0 6px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.4px;
            color: var(--ink-900);
            transform-origin: left center;
            transition: color 0.3s ease,
                        transform 0.38s cubic-bezier(.34, 1.56, .64, 1),
                        letter-spacing 0.35s ease,
                        text-shadow 0.35s ease;
        }

        .soc-desc {
            position: relative;
            z-index: 2;
            margin: 0 0 13px;
            font-size: 12.5px;
            color: var(--ink-500);
            line-height: 1.5;
        }

        .soc-meta {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin: 0 0 14px;
        }

        .soc-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 8px;
            background: #f7faff;
            border: 1px solid var(--line);
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-700);
            transition: transform 0.3s cubic-bezier(.34, 1.56, .64, 1),
                        background-color 0.25s ease,
                        border-color 0.25s ease,
                        color 0.25s ease;
        }

        html[data-theme="dark"] .soc-meta span {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(148, 163, 184, 0.16);
            color: #cbd5e1;
        }

        .soc-meta i {
            color: var(--s2);
            font-size: 10.5px;
            transition: color 0.25s ease;
        }

        html[data-theme="dark"] .soc-meta i {
            color: #60a5fa;
        }

        .soc-foot {
            position: relative;
            z-index: 2;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .last {
            font-size: 11px;
            color: var(--ink-500);
        }

        .last b {
            display: block;
            margin-top: 1px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: var(--navy-900);
        }

        html[data-theme="dark"] .last b {
            color: #e2e8f0;
        }

        .open {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 11px;
            color: #ffffff;
            font-weight: 700;
            font-size: 12.5px;
            background: linear-gradient(135deg, var(--navy-900), var(--navy-800));
            box-shadow: 0 8px 18px -8px rgba(13, 34, 71, 0.55);
            transition: all 0.32s cubic-bezier(.34, 1.56, .64, 1);
        }

        html[data-theme="dark"] .open {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.55);
        }

        .open::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.42), transparent);
            animation: btnAutoShine 5.5s ease-in-out infinite;
        }

        @keyframes btnAutoShine {
            0%, 72% { left: -120%; }
            100%    { left: 140%; }
        }

        .open i {
            font-size: 11.5px;
            transition: transform 0.35s cubic-bezier(.34, 1.56, .64, 1);
        }

        @keyframes arrowBounce {
            0%, 100% { transform: translateX(0); }
            50%      { transform: translateX(5px); }
        }

        /* =========================================
           STYLES DE LA COUCHE SOMBRE (.soc-dark-clone)
           ========================================= */
        .soc-dark-clone h2 {
            z-index: 3;
            color: #ffffff;
            text-shadow: 0 0 24px rgba(96, 165, 250, 0.65);
        }

        .soc-dark-clone .soc-ico {
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            box-shadow: 0 12px 28px -4px rgba(56, 189, 248, 0.55);
        }

        .soc-dark-clone .access.on {
            background: rgba(59, 130, 246, 0.18);
            border-color: rgba(147, 197, 253, 0.35);
            color: #93c5fd;
        }

        .soc-dark-clone .access.on .dot-ok {
            background: #38bdf8;
            box-shadow: 0 0 10px #38bdf8;
        }

        .soc-dark-clone .soc-desc {
            color: #cbd5e1;
        }

        .soc-dark-clone .soc-meta span {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(147, 197, 253, 0.25);
            color: #e2e8f0;
        }

        .soc-dark-clone .soc-meta i {
            color: #60a5fa;
        }

        .soc-dark-clone .soc-foot {
            border-top-color: rgba(255, 255, 255, 0.12);
        }

        .soc-dark-clone .last {
            color: #94a3b8;
        }

        .soc-dark-clone .last b {
            color: #ffffff;
        }

        .soc-dark-clone .open {
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: #ffffff;
            box-shadow: 0 12px 26px -6px rgba(56, 189, 248, 0.6);
        }

        /* =========================================
           ANIMATIONS SYNCHRONISÉES AU SURVOL
           ========================================= */
        a.soc:hover {
            border-color: rgba(59, 130, 246, 0.36);
            box-shadow: 0 22px 46px -18px rgba(13, 34, 71, 0.32);
        }

        a.soc.is-full-dark {
            border-color: rgba(96, 165, 250, 0.55);
            box-shadow:
                0 26px 52px -16px rgba(9, 24, 52, 0.6),
                0 0 28px -6px rgba(37, 99, 235, 0.45),
                inset 0 1px 0 rgba(147, 197, 253, 0.22);
        }

        html[data-theme="dark"] a.soc.is-full-dark {
            border-color: rgba(96, 165, 250, 0.72);
            box-shadow:
                0 26px 56px -14px rgba(0, 0, 0, 0.78),
                0 0 34px -6px rgba(56, 189, 248, 0.45),
                inset 0 1px 0 rgba(147, 197, 253, 0.3);
        }

        a.soc:active { transform: scale(0.985) !important; }

        a.soc:hover .soc-ico {
            transform: scale(1.12) rotate(-8deg);
        }

        a.soc:hover .soc-dark-clone .soc-ico::after {
            opacity: 0.55;
            animation: icoRingPulse 1.4s ease-out infinite;
        }

        a.soc:hover h2 {
            transform: scale(1.22) translateX(3px);
            letter-spacing: 0.3px;
        }

        a.soc:hover .soc-meta span:nth-child(1) { transition-delay: 0ms; }
        a.soc:hover .soc-meta span:nth-child(2) { transition-delay: 45ms; }
        a.soc:hover .soc-meta span:nth-child(3) { transition-delay: 90ms; }

        a.soc:hover .soc-meta span {
            transform: translateY(-3px);
        }

        a.soc:hover .open {
            transform: scale(1.06) translateX(2px);
        }

        a.soc:hover .open i {
            animation: arrowBounce 0.8s ease-in-out infinite;
        }

        /* Locked State */
        .soc.locked {
            opacity: 0.6;
            cursor: not-allowed;
            background: #f8fafc;
            filter: grayscale(0.7);
        }
        html[data-theme="dark"] .soc.locked {
            background: #0a152a;
        }
        .soc.locked::before { background: #cbd5e1; animation: none; }
        html[data-theme="dark"] .soc.locked::before { background: #334155; }
        .soc.locked .soc-ico { background: #cbd5e1; box-shadow: none; }
        html[data-theme="dark"] .soc.locked .soc-ico { background: #1e293b; color: #64748b; }
        .soc.locked .open { background: #e2e8f0; color: #94a3b8; box-shadow: none; }
        html[data-theme="dark"] .soc.locked .open { background: #1e293b; color: #64748b; }
        .soc.locked .open::before { display: none; }

        /* =========================================
           FOOTER & ANIMATIONS
           ========================================= */
        .footer {
            margin-top: 6px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 11px;
            color: var(--ink-400);
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.5px;
        }

        .rise {
            opacity: 0;
            transform: translateY(20px) scale(0.97);
            animation: riseIn 0.6s cubic-bezier(.22, 1, .36, 1) forwards;
            animation-delay: var(--d, 0ms);
        }

        @keyframes riseIn {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 960px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 780px) {
            .shell { padding: 14px 14px 30px; }
            .soc-grid { grid-template-columns: 1fr; }
            .hero-clock {
                width: 100%;
                text-align: left;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
        }

        @media (max-width: 480px) {
            .stats { grid-template-columns: 1fr; }
            .hero { padding: 18px; }
            .soc { padding: 18px; }
            .soc-bg-text { font-size: 46px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .rise { opacity: 1; transform: none; }
            .spark-line { stroke-dashoffset: 0 !important; }
            .spark-dot { transform: translate(-50%, -50%) scale(1) !important; }
        }
    </style>
    @include('partials.favicon')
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

    /* Données par défaut pour les sparklines SVG (7j / 30j / cumul mois) */
    $today = now()->startOfDay();
    $monthStart = now()->startOfMonth()->startOfDay();
    $d30Start = $today->copy()->subDays(29);
    $queryStart = $d30Start->lt($monthStart) ? $d30Start : $monthStart;
    $monthDaysCount = (int) $monthStart->diffInDays($today) + 1;

    $socs7Vals = array_fill(0, 7, 0);
    $days7Vals = array_fill(0, 7, 0);
    $days30Vals = array_fill(0, 30, 0);
    $monthCumVals = array_fill(0, $monthDaysCount, 0);
    $activeDays7 = 0;
    $sum7 = 0;
    $sum30 = 0;
    $avgPerDayMonth = '0';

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
            ->where('created_at', '>=', $monthStart)
            ->count();

        /* Historique léger en une seule requête pour les mini-graphiques SVG */
        $recentRows = \Illuminate\Support\Facades\DB::table('export_batches')
            ->where('created_at', '>=', $queryStart)
            ->get(['societe', 'created_at']);

        $dailyCounts = [];
        $dailySocs = [];

        foreach ($recentRows as $rr) {
            if (empty($rr->created_at)) {
                continue;
            }
            $dayKey = \Illuminate\Support\Carbon::parse($rr->created_at)->toDateString();
            $dailyCounts[$dayKey] = ($dailyCounts[$dayKey] ?? 0) + 1;
            $socKey = strtolower((string) ($rr->societe ?? ''));
            if ($socKey !== '') {
                $dailySocs[$dayKey][$socKey] = true;
            }
        }

        $socs7Vals = [];
        $days7Vals = [];
        for ($i = 6; $i >= 0; $i--) {
            $k = $today->copy()->subDays($i)->toDateString();
            $c = (int) ($dailyCounts[$k] ?? 0);
            $sc = isset($dailySocs[$k]) ? count($dailySocs[$k]) : 0;
            $days7Vals[] = $c;
            $socs7Vals[] = $sc;
            if ($sc > 0) {
                $activeDays7++;
            }
        }
        $sum7 = array_sum($days7Vals);

        $days30Vals = [];
        for ($i = 29; $i >= 0; $i--) {
            $k = $today->copy()->subDays($i)->toDateString();
            $days30Vals[] = (int) ($dailyCounts[$k] ?? 0);
        }
        $sum30 = array_sum($days30Vals);

        $monthCumVals = [];
        $running = 0;
        for ($i = 0; $i < $monthDaysCount; $i++) {
            $k = $monthStart->copy()->addDays($i)->toDateString();
            $running += (int) ($dailyCounts[$k] ?? 0);
            $monthCumVals[] = $running;
        }
        $avgPerDayMonth = number_format($running / max(1, $monthDaysCount), 1, ',', ' ');

    } catch (\Throwable $e) {
        // Pas d'import disponible
    }

    /* Générateur de courbe SVG lissée (Catmull-Rom -> Bézier cubique, sans dépendance) */
    $buildSpark = function (array $vals, int $w = 200, int $h = 28, int $padY = 4): array {
        $vals = array_values(array_map('floatval', $vals));
        if (count($vals) === 0) {
            $vals = [0, 0];
        } elseif (count($vals) === 1) {
            $vals = [0, $vals[0]];
        }

        $n = count($vals);
        $max = max($vals);
        $usableH = max(1, $h - $padY * 2);

        $pts = [];
        foreach ($vals as $i => $v) {
            $x = ($i / ($n - 1)) * $w;
            $y = $max > 0
                ? $h - $padY - ($v / $max) * $usableH
                : $h - $padY;
            $pts[] = [round($x, 2), round($y, 2)];
        }

        $line = "M {$pts[0][0]} {$pts[0][1]}";
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $pts[max(0, $i - 1)];
            $p1 = $pts[$i];
            $p2 = $pts[$i + 1];
            $p3 = $pts[min($n - 1, $i + 2)];

            $cp1x = round($p1[0] + ($p2[0] - $p0[0]) / 6, 2);
            $cp1y = round(max($padY - 1, min($h - $padY + 1, $p1[1] + ($p2[1] - $p0[1]) / 6)), 2);
            $cp2x = round($p2[0] - ($p3[0] - $p1[0]) / 6, 2);
            $cp2y = round(max($padY - 1, min($h - $padY + 1, $p2[1] - ($p3[1] - $p1[1]) / 6)), 2);

            $line .= " C {$cp1x} {$cp1y}, {$cp2x} {$cp2y}, {$p2[0]} {$p2[1]}";
        }

        $lastPt = $pts[$n - 1];
        $firstPt = $pts[0];
        $area = "{$line} L {$lastPt[0]} {$h} L {$firstPt[0]} {$h} Z";

        return [
            'w' => $w,
            'h' => $h,
            'line' => $line,
            'area' => $area,
            'dotX' => round(($lastPt[0] / $w) * 100, 2),
            'dotY' => round(($lastPt[1] / $h) * 100, 2),
        ];
    };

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

    $statCards = [
        [
            'icon' => 'fa-building-circle-check',
            'value' => $nbAccess,
            'isCountUp' => true,
            'isDate' => false,
            'label' => 'Société(s) accessible(s)',
            'metaLeft' => 'Activité 7j',
            'metaRight' => $activeDays7 . '/7 j actifs',
            'title' => 'Nombre de sociétés avec au moins 1 import par jour sur les 7 derniers jours',
            'spark' => $buildSpark($socs7Vals),
            'grad' => 'sparkGrad0',
            'delay' => '160ms',
        ],
        [
            'icon' => 'fa-file-import',
            'value' => array_sum($count),
            'isCountUp' => true,
            'isDate' => false,
            'label' => 'Imports au total',
            'metaLeft' => '30 derniers jours',
            'metaRight' => '+' . $sum30,
            'title' => 'Volume quotidien des imports sur les 30 derniers jours',
            'spark' => $buildSpark($days30Vals),
            'grad' => 'sparkGrad1',
            'delay' => '230ms',
        ],
        [
            'icon' => 'fa-calendar-check',
            'value' => $monthCount,
            'isCountUp' => true,
            'isDate' => false,
            'label' => 'Imports ce mois-ci',
            'metaLeft' => 'Cumul mois',
            'metaRight' => 'moy. ' . $avgPerDayMonth . '/j',
            'title' => 'Progression cumulée des imports depuis le début du mois',
            'spark' => $buildSpark($monthCumVals),
            'grad' => 'sparkGrad2',
            'delay' => '300ms',
        ],
        [
            'icon' => 'fa-clock-rotate-left',
            'value' => $fmt($lastAny),
            'isCountUp' => false,
            'isDate' => true,
            'label' => 'Dernier import',
            'metaLeft' => '7 derniers jours',
            'metaRight' => $sum7 . ' import(s)',
            'title' => 'Cadence des imports sur les 7 derniers jours',
            'spark' => $buildSpark($days7Vals),
            'grad' => 'sparkGrad3',
            'delay' => '370ms',
        ],
    ];
@endphp

<!-- SIDEBAR COMMUNE BLEU PRO (BOUTONS BLANCS + DARK MODE) -->
@include('partials.topbar', ['active' => 'home'])

<!-- BACKGROUND -->
<div class="bg-scene" aria-hidden="true" id="bgScene">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="bg-grid"></div>
</div>

<!-- MAIN CONTENT -->
<div class="shell">

    <!-- HERO BANNER -->
    <section class="hero rise" style="--d: 40ms">
        <div class="hero-left">
            <div class="hero-badges">
                <div class="live-badge">
                    <span class="pulse-dot"></span>
                    Système opérationnel
                </div>
                <div class="role-pill">
                    <i class="fa-regular fa-user"></i>
                    {{ $roleLabel }}
                </div>
            </div>
            <h1>
                <span id="greetingText">Bonjour</span>{{ $user && $user->name ? ', ' . $user->name : '' }}
            </h1>
            <p>Espace centralisé de reporting, suivi des imports et contrôle qualité.</p>
        </div>

        <div class="hero-clock">
            <div class="clock-label">Heure locale</div>
            <div class="clock-time" id="liveTime">--:--:--</div>
            <div class="clock-date" id="liveDate">Chargement...</div>
        </div>
    </section>

    <!-- MAIN -->
    <div class="main-block">

        <!-- STATISTIQUES + SPARKLINES SVG -->
        <section class="stats rise" style="--d: 90ms">
            @foreach ($statCards as $sc)
                <div class="stat" style="--sd: {{ $sc['delay'] }}" title="{{ $sc['title'] }}">
                    <div class="stat-top">
                        <span class="stat-ico"><i class="fa-solid {{ $sc['icon'] }}"></i></span>
                        <div class="stat-info">
                            @if($sc['isCountUp'])
                                <b class="count-up" data-target="{{ $sc['value'] }}">{{ $sc['value'] }}</b>
                            @else
                                <b class="{{ $sc['isDate'] ? 'is-date' : '' }}">{{ $sc['value'] }}</b>
                            @endif
                            <span>{{ $sc['label'] }}</span>
                        </div>
                    </div>

                    <div class="stat-spark-box" aria-hidden="true">
                        <div class="spark-meta">
                            <span>{{ $sc['metaLeft'] }}</span>
                            <strong>{{ $sc['metaRight'] }}</strong>
                        </div>
                        <div class="spark-wrap">
                            <svg class="spark-svg"
                                 viewBox="0 0 {{ $sc['spark']['w'] }} {{ $sc['spark']['h'] }}"
                                 preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="{{ $sc['grad'] }}" x1="0" y1="0" x2="0" y2="1">
                                        <stop class="spark-stop-top" offset="0%"></stop>
                                        <stop class="spark-stop-bot" offset="100%"></stop>
                                    </linearGradient>
                                </defs>
                                <path d="{{ $sc['spark']['area'] }}" fill="url(#{{ $sc['grad'] }})"></path>
                                <path class="spark-line" pathLength="1" d="{{ $sc['spark']['line'] }}"></path>
                            </svg>
                            <span class="spark-dot"
                                  style="left: {{ $sc['spark']['dotX'] }}%; top: {{ $sc['spark']['dotY'] }}%;"></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        <div class="sec-head rise" style="--d: 130ms">
            <h3>Vos sociétés et applications</h3>
            <small>Sélectionnez un espace</small>
        </div>

        <!-- BARRE DE RECHERCHE CENTRÉE -->
        <div class="search-bar rise" style="--d: 145ms">
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass search-ico" aria-hidden="true"></i>
                <input type="text"
                       id="cardSearch"
                       class="search-input"
                       placeholder="Rechercher une carte (ex : Kyntus, Tisseo, PTT, Pénalités)..."
                       autocomplete="off"
                       aria-label="Rechercher une carte par nom">
                <span class="search-count" id="searchCount">0 / 0</span>
                <button type="button" class="search-clear" id="searchClear" aria-label="Effacer la recherche" hidden>
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- CARTES -->
        <section class="soc-grid" id="socGrid">

            <!-- KYNTUS ET TISSEO -->
            @foreach ([
                'kyntus' => ['Kyntus', 'fa-building', $canKyntus],
                'tesseo' => ['Tisseo', 'fa-city', $canTesseo]
            ] as $key => [$label, $icon, $allowed])

                @if($allowed)
                    <a class="soc {{ $key }} rise tilt-card"
                       data-name="{{ $label }}"
                       style="--d:{{ $key === 'kyntus' ? 160 : 210 }}ms"
                       href="{{ route('exports.index', ['societe' => $key]) }}">
                @else
                    <div class="soc {{ $key }} locked rise"
                         data-name="{{ $label }}"
                         style="--d:{{ $key === 'kyntus' ? 160 : 210 }}ms"
                         title="Accès non autorisé">
                @endif

                    <span class="soc-bg-text" aria-hidden="true">{{ $label }}</span>

                    <div class="soc-top">
                        <span class="soc-ico">
                            <i class="fa-solid {{ $icon }}"></i>
                        </span>

                        <span class="access {{ $allowed ? 'on' : 'off' }}">
                            @if($allowed)
                                <span class="dot-ok"></span>
                                Accès autorisé
                            @else
                                <i class="fa-solid fa-lock"></i>
                                Verrouillé
                            @endif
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
                            Dernier import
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
                <a class="soc ptt rise tilt-card"
                   data-name="PTT"
                   style="--d: 260ms"
                   href="{{ route('ptt.index') }}">

                    <span class="soc-bg-text" aria-hidden="true">PTT</span>

                    <div class="soc-top">
                        <span class="soc-ico">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </span>

                        <span class="access on">
                            <span class="dot-ok"></span>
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
                            Dernier import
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
                <a class="soc penalite rise tilt-card"
                   data-name="Pénalités"
                   style="--d: 310ms"
                   href="{{ route('penalites.index') }}">

                    <span class="soc-bg-text" aria-hidden="true">Pénalités</span>

                    <div class="soc-top">
                        <span class="soc-ico">
                            <i class="fa-solid fa-gavel"></i>
                        </span>

                        <span class="access on">
                            <span class="dot-ok"></span>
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
                            Dernier import
                            <b>{{ $fmt($penaliteLast) }}</b>
                        </span>

                        <span class="open">
                            Ouvrir <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @endif

            <!-- État vide si aucun résultat -->
            <div class="no-results" id="noResults" hidden>
                <i class="fa-solid fa-folder-open"></i>
                <p id="noResultsText">Aucune carte trouvée.</p>
                <button type="button" id="resetSearchBtn">Afficher toutes les cartes</button>
            </div>

        </section>

    </div>

    <footer class="footer">
        <span>© {{ date('Y') }} · Reporting / Dashboard</span>
        <span>Interface Temps Réel</span>
    </footer>

</div>

<script>
    const bgScene = document.getElementById('bgScene');
    const colors = ['#0d2247', '#2563eb', '#60a5fa', '#0284c7'];
    for (let i = 0; i < 14; i++) {
        const p = document.createElement('span');
        p.className = 'particle';
        const size = Math.random() * 7 + 4;
        p.style.width = `${size}px`;
        p.style.height = `${size}px`;
        p.style.left = `${Math.random() * 100}%`;
        p.style.background = colors[i % colors.length];
        p.style.animationDuration = `${Math.random() * 14 + 13}s`;
        p.style.animationDelay = `-${Math.random() * 15}s`;
        bgScene.appendChild(p);
    }

    function updateClock() {
        const now = new Date();
        const h = now.getHours();
        document.getElementById('greetingText').textContent = (h >= 18 || h < 5) ? 'Bonsoir' : 'Bonjour';
        document.getElementById('liveTime').textContent = now.toLocaleTimeString('fr-FR', {
            hour: '2-digit', minute: '2-digit', second: '2-digit'
        });
        document.getElementById('liveDate').textContent = now.toLocaleDateString('fr-FR', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);

    document.querySelectorAll('.tilt-card').forEach(card => {
        /* Couche sombre clonée découpée par un cercle qui grandit vers le centre */
        const clone = document.createElement('div');
        clone.className = 'soc-dark-clone';
        clone.setAttribute('aria-hidden', 'true');
        clone.innerHTML = card.innerHTML;
        clone.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
        clone.querySelectorAll('a, button, input').forEach(el => el.setAttribute('tabindex', '-1'));
        card.appendChild(clone);

        const bgText = clone.querySelector('.soc-bg-text');

        let targetX = 0, targetY = 0;
        let curX = 0, curY = 0;
        let curCircleX = 0, curCircleY = 0;
        let curScale = 0.72, targetScale = 0.72;
        let curRot = 0;
        let curR = 0, targetR = 0;
        let isInside = false;
        let rafId = null;

        function getLocalPos(e) {
            const rect = card.getBoundingClientRect();
            const scaleX = rect.width ? card.offsetWidth / rect.width : 1;
            const scaleY = rect.height ? card.offsetHeight / rect.height : 1;
            return {
                x: (e.clientX - rect.left) * scaleX,
                y: (e.clientY - rect.top) * scaleY,
                w: card.offsetWidth,
                h: card.offsetHeight,
                rect
            };
        }

        function computeDarkRadius(x, y, w, h) {
            const dx = Math.min(Math.max(x, 0), w);
            const dy = Math.min(Math.max(y, 0), h);
            const edgeX = Math.min(dx, w - dx) / (w / 2);
            const edgeY = Math.min(dy, h - dy) / (h / 2);
            const centerProgress = Math.max(0, Math.min(1, Math.min(edgeX, edgeY)));

            /* 0 au bord -> 1 une fois dans la zone centrale (65% vers le centre) */
            const t = Math.max(0, Math.min(1, centerProgress / 0.65));
            const eased = Math.pow(t, 1.85);
            const minR = 72;
            const maxR = Math.hypot(Math.max(dx, w - dx), Math.max(dy, h - dy)) + 24;

            return {
                r: minR + (maxR - minR) * eased,
                t
            };
        }

        function applyVisuals() {
            const rVal = Math.max(0, curR).toFixed(2);
            const cx = curCircleX.toFixed(2);
            const cy = curCircleY.toFixed(2);
            const clip = `circle(${rVal}px at ${cx}px ${cy}px)`;
            clone.style.clipPath = clip;
            clone.style.webkitClipPath = clip;

            if (bgText) {
                bgText.style.setProperty('--bgx', `${curX.toFixed(2)}px`);
                bgText.style.setProperty('--bgy', `${curY.toFixed(2)}px`);
                bgText.style.setProperty('--bg-scale', curScale.toFixed(3));
                bgText.style.setProperty('--bg-rot', `${curRot.toFixed(2)}deg`);
            }
        }

        function tick() {
            const dx = targetX - curX;
            const dy = targetY - curY;
            curX += dx * 0.13;
            curY += dy * 0.13;
            curCircleX += (targetX - curCircleX) * 0.2;
            curCircleY += (targetY - curCircleY) * 0.2;
            curR += (targetR - curR) * 0.14;
            curScale += (targetScale - curScale) * 0.14;

            const desiredRot = Math.max(-10, Math.min(10, dx * 0.12));
            curRot += (desiredRot - curRot) * 0.15;

            if (!isInside && curR < 0.8) {
                curR = 0;
            }

            applyVisuals();

            if (
                Math.abs(dx) > 0.15 ||
                Math.abs(dy) > 0.15 ||
                Math.abs(targetX - curCircleX) > 0.15 ||
                Math.abs(targetY - curCircleY) > 0.15 ||
                Math.abs(targetR - curR) > 0.2 ||
                Math.abs(targetScale - curScale) > 0.002 ||
                Math.abs(curRot) > 0.05
            ) {
                rafId = requestAnimationFrame(tick);
            } else {
                rafId = null;
            }
        }

        function startLoop() {
            if (!rafId) rafId = requestAnimationFrame(tick);
        }

        card.addEventListener('pointerenter', (e) => {
            if (e.pointerType === 'touch') return;
            const { x, y, w, h } = getLocalPos(e);
            const info = computeDarkRadius(x, y, w, h);

            isInside = true;
            targetX = curX = curCircleX = x;
            targetY = curY = curCircleY = y;
            curScale = 0.72;
            targetScale = 1;
            curRot = 0;
            targetR = info.r;
            card.classList.toggle('is-full-dark', info.t >= 0.92);

            applyVisuals();
            startLoop();
        });

        card.addEventListener('pointermove', (e) => {
            if (e.pointerType === 'touch') return;
            const { x, y, w, h, rect } = getLocalPos(e);
            const rx = e.clientX - rect.left;
            const ry = e.clientY - rect.top;

            card.style.setProperty('--mx', `${(rx / rect.width) * 100}%`);
            card.style.setProperty('--my', `${(ry / rect.height) * 100}%`);

            if (!isInside) {
                isInside = true;
                curX = curCircleX = x;
                curY = curCircleY = y;
                curScale = 0.72;
            }

            const info = computeDarkRadius(x, y, w, h);
            targetX = x;
            targetY = y;
            targetR = info.r;
            targetScale = 1;
            card.classList.toggle('is-full-dark', info.t >= 0.92);
            startLoop();

            const rotateY = ((rx / rect.width) - 0.5) * 9;
            const rotateX = ((ry / rect.height) - 0.5) * -9;
            card.style.transform = `translateY(-6px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        card.addEventListener('pointerleave', () => {
            isInside = false;
            targetR = 0;
            targetScale = 0.76;
            card.classList.remove('is-full-dark');
            startLoop();
            card.style.transform = 'translateY(0) rotateX(0deg) rotateY(0deg)';
        });

        card.addEventListener('click', (e) => {
            const rect = card.getBoundingClientRect();
            const ripple = document.createElement('span');
            ripple.className = 'card-ripple';
            const size = Math.max(rect.width, rect.height) * 0.6;
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
            card.appendChild(ripple);
            setTimeout(() => ripple.remove(), 650);
        });
    });

    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseInt(el.dataset.target, 10) || 0;
        if (target === 0) return;
        const duration = 900;
        const start = performance.now();
        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            el.textContent = Math.round((1 - Math.pow(1 - progress, 3)) * target);
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });

    /* Filtrage en direct des cartes par nom */
    (function () {
        const searchInput = document.getElementById('cardSearch');
        const searchClear = document.getElementById('searchClear');
        const searchCount = document.getElementById('searchCount');
        const noResults = document.getElementById('noResults');
        const noResultsText = document.getElementById('noResultsText');
        const resetBtn = document.getElementById('resetSearchBtn');
        const cards = Array.from(document.querySelectorAll('#socGrid .soc'));

        const normalize = (str) => (str || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

        function filterCards() {
            const raw = searchInput.value;
            const q = normalize(raw);
            let visible = 0;

            cards.forEach(card => {
                const name = normalize(card.dataset.name || card.querySelector('h2')?.textContent || '');
                const match = q === '' || name.includes(q);
                card.classList.toggle('is-hidden', !match);
                if (match) visible++;
            });

            searchCount.textContent = `${visible} / ${cards.length}`;
            searchClear.hidden = raw.length === 0;

            if (visible === 0 && q !== '') {
                noResultsText.textContent = `Aucune carte trouvée pour « ${raw.trim()} ».`;
                noResults.hidden = false;
            } else {
                noResults.hidden = true;
            }
        }

        searchInput.addEventListener('input', filterCards);

        function clearAndFocus() {
            searchInput.value = '';
            filterCards();
            searchInput.focus();
        }

        searchClear.addEventListener('click', clearAndFocus);
        resetBtn.addEventListener('click', clearAndFocus);

        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && document.activeElement !== searchInput &&
                !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                searchInput.focus();
            } else if (e.key === 'Escape' && document.activeElement === searchInput) {
                searchInput.value = '';
                filterCards();
                searchInput.blur();
            }
        });

        filterCards();
    })();
</script>

</body>
</html>