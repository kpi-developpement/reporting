<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Suivi annuel · {{ $entrepriseLabel }} ({{ $annee }})</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg: #eef2fa;
            --surface: rgba(255, 255, 255, .88);
            --white: #ffffff;
            --ink-900: #09132b;
            --ink-700: #1e2f52;
            --ink-500: #52658a;
            --ink-400: #7f91b2;
            --line: #dfe7f5;
            --line-strong: #c5d2ea;
            --navy: #0a1f52;
            --blue: #1a47d6;
            --blue-50: #edf3ff;
            --blue-100: #d8e5ff;
            --orange: #d97706;
            --green: #047857;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, 'Segoe UI', sans-serif;
            font-weight: 600;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ================= ANIMATED BACKGROUND ================= */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(1200px 600px at 50% -15%, rgba(255, 255, 255, .88), transparent 70%),
                linear-gradient(180deg, #f3f6fc 0%, #eaf0fa 100%);
        }
        .bg-grid {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(26, 71, 214, .11) 1.15px, transparent 1.15px);
            background-size: 28px 28px;
            mask-image: radial-gradient(ellipse 80% 70% at 50% 25%, #000 35%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 25%, #000 35%, transparent 100%);
            opacity: .75;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(78px);
            opacity: .42;
            will-change: transform;
        }
        .orb-1 {
            width: 580px; height: 580px; top: -180px; left: -120px;
            background: radial-gradient(circle, rgba(37, 99, 235, .5), rgba(37, 99, 235, 0) 70%);
            animation: float1 20s ease-in-out infinite alternate;
        }
        .orb-2 {
            width: 520px; height: 520px; right: -130px; top: 18%;
            background: radial-gradient(circle, rgba(16, 185, 129, .38), rgba(16, 185, 129, 0) 70%);
            animation: float2 24s ease-in-out infinite alternate;
        }
        .orb-3 {
            width: 500px; height: 500px; bottom: -170px; left: 32%;
            background: radial-gradient(circle, rgba(245, 158, 11, .28), rgba(245, 158, 11, 0) 70%);
            animation: float3 27s ease-in-out infinite alternate;
        }
        @keyframes float1 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(95px, 85px, 0) scale(1.12); }
        }
        @keyframes float2 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-90px, 60px, 0) scale(1.08); }
        }
        @keyframes float3 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(70px, -65px, 0) scale(1.1); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.45); opacity: .5; }
        }

        /* ================= CONTAINER ================= */
        .wrap {
            position: relative;
            z-index: 2;
            max-width: 1580px;
            margin: 0 auto;
            padding: 10px 22px 64px;
        }
        .reveal-1 { animation: fadeUp .46s var(--ease) both; }
        .reveal-2 { animation: fadeUp .52s var(--ease) .07s both; }
        .reveal-3 { animation: fadeUp .58s var(--ease) .14s both; }

        /* ================= ALERTS ================= */
        .alert {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 18px; border-radius: 14px; margin-bottom: 16px;
            font-size: 13px; font-weight: 700; backdrop-filter: blur(10px);
            animation: fadeUp .32s var(--ease) both;
        }
        .ok  { background: rgba(236, 253, 245, .94); border: 1.5px solid #6ee7b7; color: #065f46; }
        .err { background: rgba(255, 241, 242, .94); border: 1.5px solid #fda4af; color: #9f1239; }

        /* ================= COMMAND HEADER ================= */
        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            padding: 18px 22px;
            margin-bottom: 18px;
            background: var(--surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(255, 255, 255, .96);
            border-radius: 20px;
            box-shadow: 0 12px 32px -18px rgba(10, 31, 82, .22), inset 0 1px 0 rgba(255, 255, 255, .95);
        }
        .head-title-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ent-pill {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 4px 11px; border-radius: 999px;
            background: var(--blue-50); border: 1.5px solid var(--blue-100);
            color: var(--blue); font: 800 11px 'JetBrains Mono', monospace;
            letter-spacing: .7px; text-transform: uppercase;
        }
        .ent-pill .dot {
            width: 7px; height: 7px; border-radius: 50%; background: var(--blue);
            animation: pulseDot 2.2s ease-in-out infinite;
        }
        h1 { font-size: 24px; margin: 0; font-weight: 800; letter-spacing: -.55px; }
        h1 span { color: var(--blue); }
        .sub { font-size: 13px; color: var(--ink-500); font-weight: 600; margin-top: 5px; }

        .tools { display: flex; gap: 9px; align-items: center; flex-wrap: wrap; }
        .btn, .year-wrap select {
            position: relative;
            overflow: hidden;
            height: 40px;
            border-radius: 12px;
            font: 700 12.5px 'Plus Jakarta Sans', sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: transform .22s var(--ease), box-shadow .22s var(--ease), background .22s var(--ease), border-color .22s var(--ease), color .22s var(--ease);
        }
        .btn {
            padding: 0 15px;
            border: 1.5px solid var(--line-strong);
            background: #fff;
            color: var(--ink-700);
        }
        .btn i { transition: transform .25s var(--ease); }
        .btn:hover {
            border-color: var(--blue); color: var(--blue); background: var(--blue-50);
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -14px rgba(26, 71, 214, .45);
        }
        .btn:active { transform: translateY(0) scale(.97); }
        .btn-back:hover i { transform: translateX(-4px); }

        .btn-switch {
            background: linear-gradient(135deg, #f3f7ff, #ffffff);
            color: #1d4ed8;
            border-color: #c5dbff;
            font-weight: 800;
        }
        .btn-switch:hover {
            background: linear-gradient(135deg, #e0ecff, #f5f9ff);
            border-color: #60a5fa;
        }
        .btn-switch:hover .fa-right-left { transform: rotate(180deg); }

        .year-wrap { position: relative; display: inline-flex; align-items: center; }
        .year-wrap i {
            position: absolute; left: 13px; color: #fff; font-size: 13px; pointer-events: none; z-index: 2;
        }
        .year-wrap select {
            appearance: none; -webkit-appearance: none;
            padding: 0 32px 0 36px;
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #1a47d6, #2563eb);
            font: 800 13.5px 'JetBrains Mono', monospace;
            box-shadow: 0 10px 22px -10px rgba(26, 71, 214, .75);
            outline: none;
        }
        .year-wrap select option { color: var(--ink-900); background: #fff; }
        .year-wrap::after {
            content: "\f078";
            font-family: "Font Awesome 6 Free"; font-weight: 900; font-size: 10px;
            color: #fff; position: absolute; right: 12px; pointer-events: none;
        }
        .year-wrap select:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -10px rgba(26, 71, 214, .82); }

        /* ================= 3 INTERACTIVE KPI CARDS ================= */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }
        @media (max-width: 860px) { .summary { grid-template-columns: 1fr; } }

        .card {
            --c: #2563eb;
            --mx: 50%;
            --my: 50%;
            position: relative;
            overflow: hidden;
            background: var(--surface);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1.5px solid rgba(255, 255, 255, .96);
            border-radius: 20px;
            padding: 20px 22px;
            box-shadow: 0 14px 32px -20px rgba(10, 31, 82, .25), inset 0 1px 0 rgba(255, 255, 255, .95);
            transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .28s var(--ease);
        }
        .card.blue   { --c: #2563eb; }
        .card.orange { --c: #d97706; }
        .card.green  { --c: #059669; }

        .card::before {
            content: "";
            position: absolute; left: 0; top: 14px; bottom: 14px; width: 4.5px;
            border-radius: 0 6px 6px 0;
            background: var(--c);
            transition: top .28s var(--ease), bottom .28s var(--ease), width .28s var(--ease), box-shadow .28s var(--ease);
        }
        .card::after {
            content: "";
            position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(320px circle at var(--mx) var(--my), color-mix(in srgb, var(--c) 12%, transparent), transparent 65%);
            opacity: 0;
            transition: opacity .3s var(--ease);
        }
        .card:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--c) 40%, white);
            box-shadow: 0 22px 42px -20px color-mix(in srgb, var(--c) 36%, rgba(10, 31, 82, .35));
        }
        .card:hover::before { top: 0; bottom: 0; width: 6px; box-shadow: 0 0 16px color-mix(in srgb, var(--c) 55%, transparent); }
        .card:hover::after  { opacity: 1; }

        .card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
        .card small {
            font: 800 10.5px 'JetBrains Mono', monospace;
            color: var(--ink-500); text-transform: uppercase; letter-spacing: 1px;
        }
        .card-ico {
            width: 34px; height: 34px; border-radius: 10px;
            display: grid; place-items: center;
            background: color-mix(in srgb, var(--c) 12%, white);
            color: var(--c); font-size: 14px;
            transition: transform .28s var(--ease), background .28s var(--ease), color .28s var(--ease);
        }
        .card:hover .card-ico { transform: scale(1.12) rotate(-6deg); background: var(--c); color: #fff; }

        .card strong {
            display: flex; align-items: baseline; gap: 5px;
            font: 800 28px 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -.6px; font-variant-numeric: tabular-nums;
            color: var(--ink-900);
        }
        .card strong i { font-style: normal; font-size: 15px; opacity: .65; font-weight: 700; }

        .card-meta {
            margin-top: 10px;
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            font-size: 11.5px; font-weight: 700; color: var(--ink-500);
        }
        .bar-track {
            flex: 1; height: 6px; border-radius: 999px;
            background: rgba(148, 163, 184, .2); overflow: hidden;
        }
        .bar-fill {
            height: 100%; border-radius: 999px; background: var(--c);
            transition: width .55s var(--ease);
        }
        .pct-pill {
            font: 800 11px 'JetBrains Mono', monospace;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 11%, white);
            padding: 2px 8px; border-radius: 999px;
        }

        /* ================= ANNUAL MATRIX WORKSPACE ================= */
        .panel {
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(255, 255, 255, .98);
            border-radius: 22px;
            box-shadow: 0 22px 50px -26px rgba(10, 31, 82, .32), 0 0 0 1px rgba(197, 210, 234, .65);
            overflow: hidden;
        }

        /* Top bar inside workspace (Legend + Unsaved indicator + Quick Save) */
        .panel-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 14px 20px;
            background: linear-gradient(180deg, #f8faff 0%, #f1f5fc 100%);
            border-bottom: 1.5px solid var(--line);
        }
        .legend {
            display: flex; gap: 10px; align-items: center; flex-wrap: wrap;
            font-size: 12px; font-weight: 700; color: var(--ink-700);
        }
        .tag {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 5px 11px; border-radius: 999px;
            background: #fff; border: 1.5px solid var(--line);
        }
        .sq { width: 9px; height: 9px; border-radius: 50%; }
        .sq.orange { background: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, .2); }
        .sq.green  { background: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, .2); }
        .legend-tip { color: var(--ink-400); font-weight: 600; font-size: 12px; }

        .bar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .dirty-badge {
            display: none;
            align-items: center; gap: 7px;
            padding: 5px 12px; border-radius: 999px;
            background: #fffbeb; border: 1.5px solid #fcd34d; color: #b45309;
            font-size: 11.5px; font-weight: 800;
            animation: fadeUp .25s var(--ease) both;
        }
        .dirty-badge.show { display: inline-flex; }
        .dirty-badge .d {
            width: 7px; height: 7px; border-radius: 50%; background: #f59e0b;
            animation: pulseDot 1.4s ease-in-out infinite;
        }

        /* ================= MATRIX TABLE ================= */
        .table-wrap {
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #c5d2ea transparent;
        }
        table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            min-width: 1060px;
            table-layout: fixed;
        }

        thead th {
            position: relative;
            font-size: 11.5px; font-weight: 800; letter-spacing: .35px;
            text-transform: uppercase; text-align: center;
            padding: 14px 10px;
            border-bottom: 2px solid var(--line-strong);
            color: var(--navy);
            white-space: normal;
        }
        thead th::after {
            content: "";
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: var(--hc, transparent);
        }
        thead th:first-child  { background: linear-gradient(180deg, #eef3fc, #e4ecfa); width: 155px; text-align: left; padding-left: 18px; position: sticky; left: 0; z-index: 5; }
        thead th:nth-child(2) { --hc: #2563eb; background: linear-gradient(180deg, #eff5ff, #e4eeff); color: #1d4ed8; }
        thead th:nth-child(3) { --hc: #7c3aed; background: linear-gradient(180deg, #f5f1ff, #ebe3ff); color: #6d28d9; }
        thead th:nth-child(4) { --hc: #059669; background: linear-gradient(180deg, #ecfdf5, #dcfce7); color: #047857; }
        thead th:nth-child(5) { --hc: #d97706; background: linear-gradient(180deg, #fffbeb, #fef3c7); color: #b45309; }
        thead th:nth-child(6) { --hc: #db2777; background: linear-gradient(180deg, #fdf2f8, #fce7f3); color: #be185d; }

        tbody tr { transition: background .18s var(--ease); }
        tbody th {
            position: sticky; left: 0; z-index: 4;
            background: #f8faff;
            text-align: left;
            padding: 10px 14px 10px 18px;
            font-size: 13px; font-weight: 800;
            color: var(--ink-900);
            border-bottom: 1px solid var(--line);
            border-right: 1.5px solid var(--line);
            white-space: nowrap;
            transition: background .18s var(--ease), box-shadow .18s var(--ease), color .18s var(--ease);
        }
        .m-row { display: flex; align-items: center; gap: 10px; }
        .m-num {
            width: 28px; height: 28px; border-radius: 9px;
            display: grid; place-items: center; flex-shrink: 0;
            background: var(--blue-50); color: var(--blue);
            font: 800 11.5px 'JetBrains Mono', monospace;
            transition: background .2s var(--ease), color .2s var(--ease), transform .2s var(--ease);
        }
        .month-no { font: 700 10.5px 'JetBrains Mono', monospace; color: var(--ink-400); margin-top: 1px; }

        tbody td {
            padding: 8px 8px;
            border-bottom: 1px solid #edf1f9;
            background: #fff;
            transition: background .18s var(--ease);
        }
        tbody tr:nth-child(even) td { background: #fbfcff; }
        tbody tr:hover td { background: #f0f6ff; }
        tbody tr:hover th {
            background: #eaf1ff;
            color: var(--blue);
            box-shadow: inset 3.5px 0 0 var(--blue);
        }
        tbody tr:hover .m-num {
            background: var(--blue); color: #fff; transform: scale(1.08);
        }

        /* Unified Entry Control (Amount + Status Pill) */
        .entry {
            display: flex;
            gap: 5px;
            align-items: center;
            padding: 3px;
            border-radius: 11px;
            border: 1.5px solid var(--line);
            background: #ffffff;
            transition: border-color .2s var(--ease), box-shadow .2s var(--ease), transform .2s var(--ease), background .2s var(--ease);
        }
        .entry:hover { border-color: #b4c6e7; }
        .entry:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 3.5px rgba(26, 71, 214, .12);
            transform: translateY(-1px);
        }
        .entry.has-val { border-color: #c5d6f5; background: #fcfdff; }

        .amount {
            width: 100%; min-width: 68px; height: 32px;
            border: 0; border-radius: 7px;
            padding: 0 8px;
            text-align: right;
            font: 700 12px 'JetBrains Mono', monospace;
            color: var(--ink-900);
            background: transparent;
            outline: none;
        }
        .amount::placeholder { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; color: #a5b4cc; font-size: 11.5px; }

        .status {
            width: 114px; max-width: 46%; height: 32px;
            border: 1px solid #e2e8f0; border-radius: 8px;
            padding: 0 6px;
            font: 700 10.5px 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc; color: var(--ink-500);
            outline: none; cursor: pointer;
            transition: background .2s var(--ease), border-color .2s var(--ease), color .2s var(--ease);
        }
        .status:hover { border-color: #94a3b8; }
        .status.en-traitement {
            background: #fff7ed; border-color: #fdba74; color: #c2410c;
        }
        .status.validee {
            background: #ecfdf5; border-color: #6ee7b7; color: #047857;
        }

        /* Table Totals Footer */
        tfoot th, tfoot td {
            background: linear-gradient(180deg, #edf3fc, #e4ecf9);
            border-top: 2px solid var(--line-strong);
            padding: 14px 10px;
            font-weight: 800;
        }
        tfoot th {
            position: sticky; left: 0; z-index: 4;
            text-align: left; padding-left: 18px;
            font-size: 11.5px; letter-spacing: .5px; text-transform: uppercase;
            color: var(--navy);
            border-right: 1.5px solid var(--line-strong);
        }
        tfoot td {
            text-align: center;
            font: 800 13.5px 'JetBrains Mono', monospace;
            color: var(--green);
            font-variant-numeric: tabular-nums;
            transition: transform .22s var(--ease), color .22s var(--ease);
        }
        tfoot td.bump { transform: scale(1.08); color: var(--blue); }

        /* Workspace Footer Bar */
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 20px;
            background: linear-gradient(180deg, #fafcff, #f2f6fd);
            border-top: 1.5px solid var(--line);
        }
        .help {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12px; color: var(--ink-500); font-weight: 600;
        }
        .help i { color: var(--blue); opacity: .75; }

        .save {
            position: relative;
            overflow: hidden;
            display: inline-flex; align-items: center; gap: 9px;
            height: 41px; border: 0; border-radius: 12px; padding: 0 20px;
            background: linear-gradient(135deg, #047857, #10b981);
            color: #fff; font: 800 13px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            box-shadow: 0 12px 24px -12px rgba(4, 120, 87, .8);
            transition: transform .22s var(--ease), box-shadow .22s var(--ease), filter .22s var(--ease);
        }
        .save::after {
            content: "";
            position: absolute; top: 0; left: -120%; width: 65%; height: 100%;
            background: linear-gradient(110deg, transparent, rgba(255, 255, 255, .28), transparent);
            transition: left .55s var(--ease);
        }
        .save:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px -10px rgba(4, 120, 87, .88);
            filter: brightness(1.05);
        }
        .save:hover::after { left: 135%; }
        .save:active { transform: translateY(0) scale(.97); }
        .save-sm { height: 36px; padding: 0 15px; font-size: 12.5px; border-radius: 10px; }

        @media (max-width: 700px) {
            .wrap { padding: 8px 12px 44px; }
            h1 { font-size: 20px; }
            .head { padding: 15px 16px; }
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
<div class="bg" aria-hidden="true">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="bg-grid"></div>
</div>

@include('partials.topbar', ['active' => 'penalites', 'tbMax' => 1560])

@php
    $fmt = fn($v) => number_format((float)$v, 2, ',', ' ');
    $totalAll = (float) ($totals['all'] ?? 0);
    $pctTrait = $totalAll > 0 ? round(((float) $totals['en_traitement'] / $totalAll) * 100) : 0;
    $pctValid = $totalAll > 0 ? round(((float) $totals['validee'] / $totalAll) * 100) : 0;
    $otherEnt = $entreprise === 'kyntus' ? 'tisseo' : 'kyntus';
@endphp

<div class="wrap">
    @if(session('success'))
        <div class="alert ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert err"><i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}</div>
    @endif

    {{-- 1. COMMAND HEADER --}}
    <header class="head reveal-1">
        <div>
            <div class="head-title-row">
                <span class="ent-pill"><span class="dot"></span>{{ $entrepriseLabel }}</span>
                <h1><span>Suivi annuel</span> · {{ $annee }}</h1>
            </div>
            <div class="sub">Pilotez les montants et l'état d'avancement des pénalités par mois et par catégorie.</div>
        </div>
        <div class="tools">
            <a class="btn btn-back" href="{{ route('penalites.index', ['entreprise' => $entreprise]) }}">
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>
            <a class="btn btn-switch" href="{{ route('penalites.annual', ['entreprise' => $otherEnt, 'annee' => $annee]) }}">
                <i class="fa-solid fa-right-left"></i> Passer à {{ $otherEnt === 'tisseo' ? 'TISSEO' : 'KYNTUS' }}
            </a>
            <form method="GET" action="{{ route('penalites.annual') }}" style="margin:0;">
                <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                <div class="year-wrap">
                    <i class="fa-regular fa-calendar"></i>
                    <select name="annee" onchange="this.form.submit()" aria-label="Choisir l'année">
                        @for($y = max(2020, now()->year - 5); $y <= now()->year + 3; $y++)
                            <option value="{{ $y }}" @selected($y === $annee)>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </form>
        </div>
    </header>

    {{-- 2. INTERACTIVE KPI SUMMARY --}}
    <section class="summary reveal-2">
        <div class="card blue">
            <div class="card-top">
                <small>Total annuel · {{ $annee }}</small>
                <span class="card-ico"><i class="fa-solid fa-coins"></i></span>
            </div>
            <strong><span id="kpiAll">{{ $fmt($totals['all']) }}</span><i>€</i></strong>
            <div class="card-meta">
                <span>Cumul global des 12 mois</span>
                <span class="pct-pill" id="filledCount">0 saisie(s)</span>
            </div>
        </div>

        <div class="card orange">
            <div class="card-top">
                <small>En traitement</small>
                <span class="card-ico"><i class="fa-solid fa-hourglass-half"></i></span>
            </div>
            <strong><span id="kpiTrait">{{ $fmt($totals['en_traitement']) }}</span><i>€</i></strong>
            <div class="card-meta">
                <div class="bar-track"><div class="bar-fill" id="barTrait" style="width:{{ $pctTrait }}%"></div></div>
                <span class="pct-pill" id="pctTrait">{{ $pctTrait }}%</span>
            </div>
        </div>

        <div class="card green">
            <div class="card-top">
                <small>Validées</small>
                <span class="card-ico"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <strong><span id="kpiValid">{{ $fmt($totals['validee']) }}</span><i>€</i></strong>
            <div class="card-meta">
                <div class="bar-track"><div class="bar-fill" id="barValid" style="width:{{ $pctValid }}%"></div></div>
                <span class="pct-pill" id="pctValid">{{ $pctValid }}%</span>
            </div>
        </div>
    </section>

    {{-- 3. ANNUAL MATRIX WORKSPACE --}}
    <form method="POST" action="{{ route('penalites.annual.save') }}" id="annualForm" class="reveal-3">
        @csrf
        <input type="hidden" name="entreprise" value="{{ $entreprise }}">
        <input type="hidden" name="annee" value="{{ $annee }}">

        <div class="panel">
            <div class="panel-bar">
                <div class="legend">
                    <span class="tag"><i class="sq orange"></i> En traitement</span>
                    <span class="tag"><i class="sq green"></i> Validée</span>
                    <span class="legend-tip">Une ligne = un mois · Les totaux se recalculent en direct</span>
                </div>
                <div class="bar-right">
                    <span class="dirty-badge" id="dirtyBadge"><span class="d"></span> Modifications non enregistrées</span>
                    @if($isAdmin)
                        <button class="save save-sm" type="submit">
                            <i class="fa-solid fa-floppy-disk"></i> Enregistrer {{ $annee }}
                        </button>
                    @endif
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Mois</th>
                            @foreach($sheets as $key => $label)
                                <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($months as $mm => $monthName)
                        <tr>
                            <th>
                                <div class="m-row">
                                    <span class="m-num">{{ sprintf('%02d', $mm) }}</span>
                                    <div>
                                        <div>{{ $monthName }}</div>
                                        <div class="month-no">{{ sprintf('%02d', $mm) }} / {{ $annee }}</div>
                                    </div>
                                </div>
                            </th>
                            @foreach($sheets as $key => $label)
                                @php
                                    $entry = $entries->get(sprintf('%02d|%s', $mm, $key));
                                    $amount = $entry->montant ?? '';
                                    $status = $entry->statut ?? '';
                                    $note = $entry->commentaire ?? '';
                                @endphp
                                <td>
                                    <div class="entry {{ $amount !== '' ? 'has-val' : '' }}">
                                        <input class="amount" type="number" min="0" step="0.01"
                                               data-sheet="{{ $key }}"
                                               name="montants[{{ $mm }}][{{ $key }}]"
                                               value="{{ $amount }}" placeholder="Montant">
                                        <select name="statuts[{{ $mm }}][{{ $key }}]" class="status" data-sheet="{{ $key }}">
                                            <option value="">État</option>
                                            <option value="en_traitement" @selected($status === 'en_traitement')>En traitement</option>
                                            <option value="validee" @selected($status === 'validee')>Validée</option>
                                        </select>
                                        <input type="hidden" name="notes[{{ $mm }}][{{ $key }}]" value="{{ $note }}">
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th><i class="fa-solid fa-sigma" style="margin-right:6px;opacity:.6;"></i> Total par fichier</th>
                            @foreach($sheets as $key => $label)
                                @php
                                    $totalFichier = 0;
                                    foreach ($months as $mm => $monthName) {
                                        $totalFichier += (float) ($entries->get(sprintf('%02d|%s', $mm, $key))->montant ?? 0);
                                    }
                                @endphp
                                <td data-col-total="{{ $key }}">{{ $fmt($totalFichier) }} €</td>
                            @endforeach
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="footer">
                <div class="help">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Les montants et états sont enregistrés séparément pour {{ $entrepriseLabel }}.</span>
                </div>
                @if($isAdmin)
                    <button class="save" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer {{ $annee }}
                    </button>
                @else
                    <span class="help"><i class="fa-regular fa-eye"></i> Consultation uniquement.</span>
                @endif
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    const fmt = v => Number(v || 0).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const dirtyBadge = document.getElementById('dirtyBadge');

    // Mouse spotlight on KPI cards
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('pointermove', e => {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
    });

    function styleStatus(select) {
        select.classList.toggle('en-traitement', select.value === 'en_traitement');
        select.classList.toggle('validee', select.value === 'validee');
    }

    function recalc(changedSheet) {
        let all = 0, trait = 0, valid = 0, filled = 0;
        const perSheet = {};

        document.querySelectorAll('.entry').forEach(box => {
            const inp = box.querySelector('.amount');
            const sel = box.querySelector('.status');
            const key = inp.dataset.sheet;
            const raw = inp.value.trim();
            const val = parseFloat(raw);
            box.classList.toggle('has-val', raw !== '' && !isNaN(val));

            if (!perSheet[key]) perSheet[key] = 0;
            if (!isNaN(val) && val > 0) {
                filled++;
                all += val;
                perSheet[key] += val;
                if (sel.value === 'en_traitement') trait += val;
                else if (sel.value === 'validee') valid += val;
            }
        });

        document.getElementById('kpiAll').textContent = fmt(all);
        document.getElementById('kpiTrait').textContent = fmt(trait);
        document.getElementById('kpiValid').textContent = fmt(valid);
        document.getElementById('filledCount').textContent = filled + ' saisie' + (filled > 1 ? 's' : '');

        const pT = all > 0 ? Math.round((trait / all) * 100) : 0;
        const pV = all > 0 ? Math.round((valid / all) * 100) : 0;
        document.getElementById('barTrait').style.width = pT + '%';
        document.getElementById('pctTrait').textContent = pT + '%';
        document.getElementById('barValid').style.width = pV + '%';
        document.getElementById('pctValid').textContent = pV + '%';

        Object.keys(perSheet).forEach(k => {
            const cell = document.querySelector('[data-col-total="' + k + '"]');
            if (cell) {
                cell.textContent = fmt(perSheet[k]) + ' €';
                if (k === changedSheet) {
                    cell.classList.add('bump');
                    setTimeout(() => cell.classList.remove('bump'), 240);
                }
            }
        });
    }

    document.querySelectorAll('.status').forEach(sel => {
        styleStatus(sel);
        sel.addEventListener('change', () => {
            styleStatus(sel);
            if (dirtyBadge) dirtyBadge.classList.add('show');
            recalc(sel.dataset.sheet);
        });
    });

    document.querySelectorAll('.amount').forEach(inp => {
        inp.addEventListener('input', () => {
            if (dirtyBadge) dirtyBadge.classList.add('show');
            recalc(inp.dataset.sheet);
        });
    });

    // Initial filled count sync
    recalc(null);
})();
</script>
</body>
</html>