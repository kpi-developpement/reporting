<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pénalités {{ $entrepriseLabel }} · {{ $selectedMoisLabel }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600;700;800&display=swap');

        :root {
            --bg: #eef2fa;
            --surface: rgba(255, 255, 255, .86);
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
            --green: #047857;
            --amber: #b45309;
            --purple: #6d28d9;
            --pink: #db2777;
            --teal: #0d9488;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
            --radius-xl: 20px;
            --radius-lg: 16px;
            --radius-md: 12px;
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

        /* ================= ANIMATED AMBIENT BACKGROUND ================= */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(1200px 600px at 50% -15%, rgba(255, 255, 255, .85), transparent 70%),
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
            filter: blur(75px);
            opacity: .42;
            will-change: transform;
        }
        .orb-1 {
            width: 580px; height: 580px;
            top: -180px; left: -120px;
            background: radial-gradient(circle, rgba(37, 99, 235, .52), rgba(26, 71, 214, 0) 70%);
            animation: floatOrb1 20s ease-in-out infinite alternate;
        }
        .orb-2 {
            width: 520px; height: 520px;
            right: -130px; top: 18%;
            background: radial-gradient(circle, rgba(13, 148, 136, .42), rgba(13, 148, 136, 0) 70%);
            animation: floatOrb2 24s ease-in-out infinite alternate;
        }
        .orb-3 {
            width: 500px; height: 500px;
            bottom: -180px; left: 32%;
            background: radial-gradient(circle, rgba(109, 40, 217, .32), rgba(109, 40, 217, 0) 70%);
            animation: floatOrb3 28s ease-in-out infinite alternate;
        }
        @keyframes floatOrb1 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            50%  { transform: translate3d(90px, 55px, 0) scale(1.12); }
            100% { transform: translate3d(30px, 110px, 0) scale(.96); }
        }
        @keyframes floatOrb2 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            50%  { transform: translate3d(-85px, 70px, 0) scale(1.08); }
            100% { transform: translate3d(-40px, -60px, 0) scale(.94); }
        }
        @keyframes floatOrb3 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            50%  { transform: translate3d(70px, -65px, 0) scale(1.1); }
            100% { transform: translate3d(-70px, -20px, 0) scale(.95); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            from { opacity: 0; transform: translateY(-6px) scale(.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes checkPop {
            0%   { opacity: 0; transform: scale(.4); }
            60%  { opacity: 1; transform: scale(1.22); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.45); opacity: .55; }
        }

        /* ================= LAYOUT CONTAINER ================= */
        .wrap {
            position: relative;
            z-index: 2;
            max-width: 1560px;
            margin: 0 auto;
            padding: 8px 22px 64px;
        }
        .reveal-1 { animation: fadeUp .48s var(--ease) both; }
        .reveal-2 { animation: fadeUp .52s var(--ease) .07s both; }
        .reveal-3 { animation: fadeUp .56s var(--ease) .14s both; }

        /* ================= ALERTS ================= */
        .alert {
            display: flex; align-items: center; gap: 11px;
            padding: 13px 18px; border-radius: 14px; margin-bottom: 16px;
            font-size: 13px; font-weight: 700;
            backdrop-filter: blur(10px);
            animation: popIn .35s var(--ease) both;
        }
        .alert-ok { background: rgba(236, 253, 245, .94); border: 1.5px solid #6ee7b7; color: #065f46; }
        .alert-err { background: rgba(255, 241, 242, .94); border: 1.5px solid #fda4af; color: #9f1239; }

        /* ================= HEADER ================= */
        .head {
            position: relative;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            padding: 18px 22px;
            margin-bottom: 18px;
            background: var(--surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(255, 255, 255, .95);
            box-shadow: 0 12px 32px -18px rgba(10, 31, 82, .22), inset 0 1px 0 rgba(255, 255, 255, .9);
            border-radius: var(--radius-xl);
        }
        .head-left { display: flex; flex-direction: column; gap: 5px; }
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
        .head h1 {
            margin: 0; font-size: 23px; font-weight: 800; letter-spacing: -.55px; color: var(--ink-900);
        }
        .head h1 span { color: var(--blue); }
        .head p { margin: 0; font-size: 13px; font-weight: 600; color: var(--ink-500); }

        .tools { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; }
        .tool-divider { width: 1.5px; height: 24px; background: var(--line); margin: 0 2px; }
        @media (max-width: 900px) { .tool-divider { display: none; } }

        /* ================= BUTTONS & MICRO-INTERACTIONS ================= */
        .btn-navy, .btn-white, .btn-green, .btn-danger, .btn-company-switch, .period-btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 15px;
            border-radius: var(--radius-md);
            text-decoration: none;
            font: 700 13px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            white-space: nowrap;
            transition: transform .22s var(--ease), box-shadow .22s var(--ease), background .22s var(--ease), border-color .22s var(--ease), color .22s var(--ease);
        }
        .btn-navy::after, .btn-green::after, .period-btn::after {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 65%; height: 100%;
            background: linear-gradient(110deg, transparent, rgba(255, 255, 255, .26), transparent);
            transition: left .55s var(--ease);
            pointer-events: none;
        }
        .btn-navy:hover::after, .btn-green:hover::after, .period-btn:hover::after { left: 135%; }

        .btn-navy {
            border: 0; color: #fff;
            background: linear-gradient(135deg, var(--navy), #163785);
            box-shadow: 0 10px 22px -12px rgba(10, 31, 82, .7);
        }
        .btn-navy:hover { transform: translateY(-2px); box-shadow: 0 14px 26px -10px rgba(10, 31, 82, .75); }

        .btn-green {
            border: 0; color: #fff;
            background: linear-gradient(135deg, #047857, #10b981);
            box-shadow: 0 10px 22px -11px rgba(4, 120, 87, .7);
        }
        .btn-green:hover { transform: translateY(-2px); box-shadow: 0 14px 26px -10px rgba(4, 120, 87, .8); }
        .btn-green:hover i { transform: translateY(-2px); }
        .btn-green i, .btn-white i, .btn-company-switch i, .btn-danger i { transition: transform .25s var(--ease); }

        .btn-white {
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
        }
        .btn-white:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-50);
            transform: translateY(-1.5px);
            box-shadow: 0 10px 20px -14px rgba(26, 71, 214, .45);
        }

        .btn-company-switch {
            border: 1.5px solid #c5dbff;
            background: linear-gradient(135deg, #f3f7ff, #ffffff);
            color: #1d4ed8;
            font-weight: 800;
            font-size: 12.5px;
            box-shadow: 0 8px 18px -14px rgba(26, 71, 214, .45);
        }
        .btn-company-switch:hover {
            background: linear-gradient(135deg, #e0ecff, #f5f9ff);
            border-color: #60a5fa;
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -14px rgba(26, 71, 214, .55);
        }
        .btn-company-switch:hover .fa-right-left { transform: rotate(180deg); }
        .btn-company-switch:hover .fa-calendar-days { transform: scale(1.14) rotate(-6deg); }

        .btn-danger {
            height: 36px; padding: 0 13px; border-radius: 10px; font-size: 12.5px;
            border: 1.5px solid #fecdd3; background: #fff1f2; color: #be123c;
        }
        .btn-danger:hover {
            background: #e11d48; border-color: #e11d48; color: #fff;
            transform: translateY(-1.5px);
            box-shadow: 0 10px 20px -12px rgba(225, 29, 72, .75);
        }
        .btn-danger:hover i { transform: rotate(-10deg) scale(1.1); }

        .btn-navy:active, .btn-white:active, .btn-green:active, .btn-danger:active, .btn-company-switch:active, .period-btn:active {
            transform: translateY(0) scale(.97);
        }

        /* ================= PERIOD PICKER ================= */
        .period-wrap { position: relative; display: inline-block; }
        .period-btn {
            border: 0; color: #fff;
            background: linear-gradient(135deg, #1a47d6, #2563eb);
            font: 800 13px 'JetBrains Mono', monospace;
            box-shadow: 0 10px 22px -10px rgba(26, 71, 214, .75);
        }
        .period-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -10px rgba(26, 71, 214, .82); }
        .period-btn .chev { font-size: 10px; transition: transform .25s var(--ease); }
        .period-wrap.open .chev { transform: rotate(180deg); }

        .period-pop {
            display: none;
            position: absolute; right: 0; top: 48px; z-index: 1000;
            width: 420px; max-width: calc(100vw - 32px); padding: 14px;
            background: rgba(255, 255, 255, .97);
            backdrop-filter: blur(14px);
            border: 1.5px solid var(--line-strong);
            border-radius: 18px;
            box-shadow: 0 26px 54px -16px rgba(10, 31, 82, .28);
            animation: popIn .22s var(--ease) both;
        }
        .period-wrap.open .period-pop { display: flex; flex-wrap: wrap; gap: 8px; }
        .m-pill {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 60px; height: 36px; padding: 0 12px; border-radius: 10px;
            border: 1.5px solid var(--line); background: #f8faff; color: var(--ink-700);
            text-decoration: none; font: 700 12px 'JetBrains Mono', monospace;
            transition: all .18s var(--ease);
        }
        .m-pill:hover {
            border-color: var(--blue); color: var(--blue); background: var(--blue-50);
            transform: translateY(-2px);
        }
        .m-pill.active {
            background: linear-gradient(135deg, #1a47d6, #2563eb);
            border-color: transparent; color: #fff;
            box-shadow: 0 8px 18px -8px rgba(26, 71, 214, .8);
        }

        /* ================= DROPDOWNS ================= */
        .exp { position: relative; }
        .exp summary { list-style: none; }
        .exp summary::-webkit-details-marker { display: none; }
        .exp[open] > summary .fa-chevron-down { transform: rotate(180deg); }
        .exp summary .fa-chevron-down { transition: transform .22s var(--ease); }
        .exp-menu {
            position: absolute; right: 0; top: 46px; z-index: 90;
            min-width: 270px;
            background: rgba(255, 255, 255, .98);
            backdrop-filter: blur(14px);
            border: 1.5px solid var(--line-strong);
            border-radius: 15px;
            box-shadow: 0 24px 50px -14px rgba(10, 31, 82, .28);
            padding: 6px;
            animation: popIn .2s var(--ease) both;
        }
        .exp-menu a {
            display: block; padding: 10px 12px; border-radius: 10px;
            color: var(--ink-900); text-decoration: none; font-size: 13px; font-weight: 700;
            transition: background .16s var(--ease), transform .16s var(--ease), color .16s var(--ease);
        }
        .exp-menu a:hover { background: var(--blue-50); color: var(--blue); transform: translateX(3px); }
        .exp-menu a i { width: 20px; color: var(--blue); }
        .exp-menu small { display: block; color: var(--ink-400); font-size: 11.5px; font-weight: 600; margin-left: 20px; margin-top: 2px; }

        /* ================= IMPORT DRAWER ================= */
        .imp-card {
            display: none;
            padding: 15px 20px; margin-bottom: 18px;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(12px);
            border: 1.5px solid #bfdbfe;
            border-radius: var(--radius-lg);
            box-shadow: 0 14px 30px -18px rgba(26, 71, 214, .3);
            animation: popIn .28s var(--ease) both;
        }
        .imp-card.show { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .imp-card input[type=file], .imp-card input[type=month] {
            height: 38px; border: 1.5px solid var(--line-strong); border-radius: 10px;
            padding: 4px 11px; background: #f8faff;
            font: 700 12.5px 'Plus Jakarta Sans', sans-serif; color: var(--ink-700);
            transition: border-color .18s var(--ease), box-shadow .18s var(--ease);
        }
        .imp-card input:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px rgba(26, 71, 214, .12); }

        /* ================= BENTO OVERVIEW GRID (KPIs + ACTIVE FILE) ================= */
        .bento {
            position: relative;
            z-index: 30;
            display: grid;
            grid-template-columns: minmax(290px, 1.2fr) minmax(270px, 1fr) minmax(280px, 1fr);
            gap: 16px;
            margin-bottom: 18px;
        }
        @media (max-width: 1180px) {
            .bento { grid-template-columns: 1fr 1fr; }
            .bento .file-card { grid-column: 1 / -1; }
        }
        @media (max-width: 720px) { .bento { grid-template-columns: 1fr; } }

        .kpi {
            --c: var(--blue);
            --mx: 50%;
            --my: 50%;
            position: relative;
            overflow: hidden;
            padding: 20px 22px;
            background: var(--surface);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1.5px solid rgba(255, 255, 255, .95);
            border-radius: var(--radius-xl);
            box-shadow: 0 14px 32px -20px rgba(10, 31, 82, .25), inset 0 1px 0 rgba(255, 255, 255, .95);
            transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .28s var(--ease);
        }
        .kpi::before {
            content: "";
            position: absolute; left: 0; top: 14px; bottom: 14px; width: 4.5px;
            border-radius: 0 6px 6px 0;
            background: var(--c);
            transition: top .28s var(--ease), bottom .28s var(--ease), width .28s var(--ease), box-shadow .28s var(--ease);
        }
        .kpi::after {
            content: "";
            position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(320px circle at var(--mx) var(--my), color-mix(in srgb, var(--c) 12%, transparent), transparent 65%);
            opacity: 0;
            transition: opacity .3s var(--ease);
        }
        .kpi:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--c) 38%, white);
            box-shadow: 0 22px 42px -20px color-mix(in srgb, var(--c) 35%, rgba(10, 31, 82, .35));
        }
        .kpi:hover::before { top: 0; bottom: 0; width: 6px; box-shadow: 0 0 16px color-mix(in srgb, var(--c) 55%, transparent); }
        .kpi:hover::after { opacity: 1; }

        .kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
        .kpi small {
            display: block;
            font: 800 10.5px 'JetBrains Mono', monospace;
            letter-spacing: 1px; text-transform: uppercase; color: var(--ink-500);
        }
        .kpi-ico {
            width: 34px; height: 34px; border-radius: 10px;
            display: grid; place-items: center;
            background: color-mix(in srgb, var(--c) 11%, white);
            color: var(--c); font-size: 14px;
            transition: transform .28s var(--ease), background .28s var(--ease), color .28s var(--ease);
        }
        .kpi:hover .kpi-ico {
            transform: scale(1.1) rotate(-6deg);
            background: var(--c); color: #fff;
        }
        .kpi b {
            display: block; font-size: 25px; font-weight: 800; letter-spacing: -.6px;
            font-variant-numeric: tabular-nums; color: var(--ink-900);
        }
        .kpi b i { font-style: normal; font-size: 15px; margin-left: 4px; opacity: .65; font-weight: 700; }
        .kpi.main b { font-size: 31px; }
        .kpi .sub {
            margin-top: 6px; font-size: 12px; font-weight: 600; color: var(--ink-500);
            display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
        }
        .kpi-pill {
            display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 999px;
            background: #f1f5fd; color: var(--ink-700); font: 700 11px 'JetBrains Mono', monospace;
        }
        .kpi-select {
            width: 100%; height: 34px; margin: 0 0 10px; padding: 0 10px;
            border: 1.5px solid var(--line-strong); border-radius: 10px;
            background: rgba(248, 250, 255, .95); color: var(--ink-700);
            font: 700 12.5px 'Plus Jakarta Sans', sans-serif; outline: none; cursor: pointer;
            transition: border-color .2s var(--ease), box-shadow .2s var(--ease), background .2s var(--ease);
        }
        .kpi-select:hover, .kpi-select:focus {
            border-color: var(--c); background: #fff;
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 14%, transparent);
        }

        /* File card inside Bento */
        .file-card {
            overflow: visible;
            display: flex; flex-direction: column; justify-content: space-between; gap: 12px;
        }
        .file-card::after { border-radius: var(--radius-xl); }
        .file-chip {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 9px 13px; border-radius: 12px;
            background: linear-gradient(135deg, var(--navy), #16337a);
            color: #fff; font-size: 12.5px; font-weight: 700;
            box-shadow: 0 8px 18px -12px rgba(10, 31, 82, .75);
        }
        .file-chip-name {
            display: inline-flex; align-items: center; gap: 8px; min-width: 0;
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .file-chip-name i { color: #6ee7b7; flex-shrink: 0; }
        .file-chip .badge {
            flex-shrink: 0; padding: 3px 9px; border-radius: 8px;
            background: rgba(255, 255, 255, .15); color: #fde68a;
            font: 800 11px 'JetBrains Mono', monospace;
        }
        .file-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .file-actions .btn-white { height: 36px; font-size: 12.5px; }

        /* ================= UNIFIED WORKSPACE CARD ================= */
        .workspace {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, .93);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid rgba(255, 255, 255, .98);
            border-radius: 22px;
            box-shadow: 0 22px 50px -26px rgba(10, 31, 82, .32), 0 0 0 1px rgba(197, 210, 234, .65);
            overflow: hidden;
        }

        /* 1. Sheet Tabs Header */
        .ws-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 14px 18px;
            background: linear-gradient(180deg, #f8faff 0%, #f1f5fc 100%);
            border-bottom: 1.5px solid var(--line);
        }
        .file-tab {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 14px; border-radius: 12px;
            border: 1.5px solid transparent;
            background: rgba(255, 255, 255, .75);
            color: var(--ink-700); text-decoration: none;
            font-size: 12.5px; font-weight: 700;
            box-shadow: 0 2px 6px -4px rgba(10, 31, 82, .15);
            transition: transform .2s var(--ease), background .2s var(--ease), border-color .2s var(--ease), color .2s var(--ease), box-shadow .2s var(--ease);
        }
        .file-tab:hover {
            border-color: #bfdbfe; background: #ffffff; color: var(--blue);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -14px rgba(26, 71, 214, .45);
        }
        .file-tab .badge {
            padding: 2px 8px; border-radius: 8px;
            background: var(--blue-50); color: var(--blue);
            font: 800 11px 'JetBrains Mono', monospace;
            transition: transform .2s var(--ease), background .2s var(--ease), color .2s var(--ease);
        }
        .file-tab:hover .badge { transform: scale(1.06); background: var(--blue); color: #fff; }
        .file-tab.active {
            background: linear-gradient(135deg, var(--navy), #1a3d8f);
            border-color: transparent; color: #fff;
            box-shadow: 0 10px 22px -12px rgba(10, 31, 82, .8);
        }
        .file-tab.active .badge { background: rgba(255, 255, 255, .18); color: #fde68a; }

        /* 2. Integrated Search & Filter Toolbar */
        .search-bar {
            position: relative;
            z-index: 25;
            display: flex; align-items: center; gap: 9px; flex-wrap: wrap;
            padding: 13px 18px;
            background: #ffffff;
            border-bottom: 1.5px solid var(--line);
        }
        .s-wrap { position: relative; flex: 1 1 260px; }
        .s-wrap i {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            color: var(--ink-400); font-size: 13px; pointer-events: none;
            transition: color .2s var(--ease);
        }
        .s-wrap:focus-within i { color: var(--blue); }
        .s-input {
            width: 100%; height: 38px; padding: 0 14px 0 36px; border-radius: 11px;
            border: 1.5px solid var(--line-strong); background: #f8faff;
            color: var(--ink-900); font: 600 13px 'Plus Jakarta Sans', sans-serif; outline: none;
            transition: border-color .2s var(--ease), background .2s var(--ease), box-shadow .2s var(--ease);
        }
        .s-input::placeholder { color: var(--ink-400); font-weight: 500; }
        .s-input:focus { border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3.5px rgba(26, 71, 214, .12); }

        .s-select {
            height: 38px; padding: 0 12px; border-radius: 11px;
            border: 1.5px solid var(--line-strong); background: #f8faff;
            color: var(--ink-700); font: 700 12.5px 'Plus Jakarta Sans', sans-serif;
            outline: none; cursor: pointer;
            transition: border-color .2s var(--ease), background .2s var(--ease), box-shadow .2s var(--ease);
        }
        .s-select:hover, .s-select:focus { border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(26, 71, 214, .1); }
        .search-bar .btn-navy, .search-bar .btn-white { height: 38px; font-size: 12.5px; }

        /* 3. Chips & Hint Strip */
        .chips {
            display: none; flex-wrap: wrap; gap: 8px; align-items: center;
            padding: 10px 18px;
            background: var(--blue-50); border-bottom: 1.5px solid var(--blue-100);
            font-size: 12.5px; font-weight: 700; color: var(--navy);
        }
        .chips.show { display: flex; animation: popIn .22s var(--ease) both; }
        .chip {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 4px 11px; border-radius: 999px;
            background: #fff; border: 1.5px solid var(--blue-100);
            transition: transform .18s var(--ease), border-color .18s var(--ease);
        }
        .chip:hover { transform: translateY(-1px); border-color: var(--blue); }
        .chip button {
            border: 0; background: none; cursor: pointer; color: #be123c;
            font-size: 12px; padding: 0; transition: transform .18s var(--ease);
        }
        .chip button:hover { transform: scale(1.25); }

        .hint {
            display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
            font-size: 11.5px; font-weight: 600; color: var(--ink-400);
            padding: 8px 18px;
            background: #fbfcff;
            border-bottom: 1px solid var(--line);
        }
        .hint i { color: var(--blue); opacity: .75; }

        /* 4. Data Table */
        .tbl-card {
            background: #fff;
            overflow: auto;
            max-height: 70vh;
            scrollbar-width: thin;
            scrollbar-color: #c5d2ea transparent;
        }
        table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        thead th {
            position: sticky; top: 0; z-index: 20;
            background: linear-gradient(180deg, #f8faff, #eef3fc);
            color: var(--navy);
            font-size: 11px; font-weight: 800; letter-spacing: .5px;
            text-transform: uppercase; text-align: left;
            padding: 13px 14px; white-space: nowrap;
            border-bottom: 2px solid var(--line-strong);
            transition: background .18s var(--ease);
        }
        thead th:hover { background: linear-gradient(180deg, #eff5ff, #e4edfc); }
        thead th.hl-green { background: linear-gradient(180deg, #ecfdf5, #d1fae5); color: var(--green); border-bottom-color: #6ee7b7; }
        thead th.hl-blue { background: linear-gradient(180deg, #eff6ff, #dbeafe); color: var(--blue); border-bottom-color: #93c5fd; }
        td.kyn-c { font-family: 'JetBrains Mono', monospace; font-weight: 800; color: var(--purple); }
        td.cm-exp { min-width: 220px; max-width: 420px; color: var(--ink-700); background: #f5f9ff !important; }
        .exp-strip {
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
            padding: 12px 18px; background: linear-gradient(180deg, #f5f9ff, #eef5ff);
            border-bottom: 1.5px solid var(--blue-100);
        }
        .exp-strip strong { font-size: 12.5px; color: var(--navy); display: inline-flex; align-items: center; gap: 8px; }
        .exp-strip strong i { color: var(--blue); }
        .exp-strip input[type=file] {
            height: 36px; border: 1.5px solid var(--line-strong); border-radius: 10px; padding: 4px 10px;
            background: #fff; font: 700 12px 'Plus Jakarta Sans', sans-serif; color: var(--ink-700);
        }
        .exp-strip .info { font-size: 11.5px; font-weight: 600; color: var(--ink-500); }
        .exp-strip .info b { color: var(--green); font-family: 'JetBrains Mono', monospace; }
        thead th.hl-amber { background: linear-gradient(180deg, #fffbeb, #fef3c7); color: var(--amber); border-bottom-color: #fcd34d; }

        tbody tr {
            content-visibility: auto;
            contain-intrinsic-size: 40px;
        }
        tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #eef2f9;
            font-size: 12.5px; font-weight: 600; white-space: nowrap;
            color: var(--ink-900);
            max-width: 360px; overflow: hidden; text-overflow: ellipsis;
            transition: background .16s var(--ease), color .16s var(--ease), box-shadow .16s var(--ease);
        }
        tbody tr:nth-child(even) td { background: #fbfcff; }
        tbody tr:hover td { background: #eef4ff !important; }
        tbody tr:hover td:first-child { box-shadow: inset 3.5px 0 0 var(--blue); color: var(--blue); }

        td.num-row { font-family: 'JetBrains Mono', monospace; font-size: 11.5px; font-weight: 700; color: var(--ink-400); }
        td.num-main { font-family: 'JetBrains Mono', monospace; font-weight: 800; color: var(--green); background: #f6fdf9 !important; text-align: right; }
        td.num-final { font-family: 'JetBrains Mono', monospace; font-weight: 800; color: var(--amber); background: #fffbeb !important; text-align: right; }
        td.q { color: #b6c0d4; text-align: center; }

        thead th.movable { cursor: grab; user-select: none; }
        thead th.movable:active { cursor: grabbing; }
        thead th.movable::before {
            content: "\f58e"; font-family: "Font Awesome 6 Free"; font-weight: 900;
            font-size: 9px; margin-right: 6px; opacity: .3;
            transition: opacity .18s var(--ease);
        }
        thead th.movable:hover::before { opacity: .75; }
        thead th.dragging { opacity: .35; }
        thead th.drop-l { box-shadow: inset 4px 0 0 var(--blue); }
        thead th.drop-r { box-shadow: inset -4px 0 0 var(--blue); }

        .th-t { vertical-align: middle; }
        .th-btn {
            display: inline-grid; place-items: center;
            width: 21px; height: 21px; margin-left: 5px;
            border: 1px solid var(--line-strong); border-radius: 6px;
            background: rgba(255, 255, 255, .9); color: var(--ink-500);
            cursor: pointer; font-size: 9px; padding: 0; vertical-align: middle;
            transition: transform .18s var(--ease), background .18s var(--ease), color .18s var(--ease), border-color .18s var(--ease);
        }
        .th-btn:hover { background: var(--blue-50); color: var(--blue); border-color: var(--blue); transform: scale(1.12); }
        .th-f.on { background: var(--blue); border-color: var(--blue); color: #fff; box-shadow: 0 3px 10px -2px rgba(26, 71, 214, .6); }
        .th-h { opacity: .5; }
        .th-h:hover { opacity: 1; background: #fff1f2; color: #be123c; border-color: #fda4af; }

        /* Column Filter Popover */
        #fpop {
            position: fixed; z-index: 3000; width: 315px; display: none;
            background: rgba(255, 255, 255, .98); backdrop-filter: blur(14px);
            border: 1.5px solid var(--line-strong); border-radius: 16px;
            box-shadow: 0 26px 56px -14px rgba(10, 31, 82, .35);
            padding: 13px; font-weight: 700;
            animation: popIn .2s var(--ease) both;
        }
        #fpop h4 { margin: 0 0 9px; font-size: 12px; font-weight: 800; color: var(--navy); text-transform: uppercase; letter-spacing: .5px; }
        #fpop input[type=text] {
            width: 100%; height: 34px; border: 1.5px solid var(--line-strong); border-radius: 9px;
            padding: 0 10px; background: #f8faff; font: 600 12.5px 'Plus Jakarta Sans', sans-serif;
            margin-bottom: 6px; outline: none; transition: border-color .18s, box-shadow .18s;
        }
        #fpop input[type=text]:focus { border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(26, 71, 214, .12); }
        #fpop .fl { max-height: 220px; overflow: auto; border: 1.5px solid var(--line); border-radius: 10px; padding: 4px; margin: 6px 0; }
        #fpop .fl label { display: flex; align-items: center; gap: 8px; padding: 6px 8px; border-radius: 7px; font-size: 12.5px; cursor: pointer; transition: background .14s; }
        #fpop .fl label:hover { background: var(--blue-50); }
        #fpop .fl label.hide { display: none; }
        #fpop .fl input { width: 15px; height: 15px; accent-color: var(--blue); }
        #fpop .fl .v { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #fpop .fl .n { color: var(--ink-400); font: 700 11px 'JetBrains Mono', monospace; }
        #fpop .fa { display: flex; gap: 8px; justify-content: space-between; align-items: center; margin-top: 8px; }
        #fpop .lk { font-size: 11.5px; font-weight: 700; color: var(--blue); cursor: pointer; margin-right: 10px; }
        #fpop .lk:hover { text-decoration: underline; }

        /* Inline Comment Controls */
        .cm { display: flex; gap: 6px; align-items: center; min-width: 380px; }
        .cm select, .cm input {
            height: 31px; border: 1.5px solid var(--line-strong); border-radius: 8px;
            padding: 0 9px; font: 700 12px 'Plus Jakarta Sans', sans-serif; background: #fff;
            transition: border-color .18s var(--ease), box-shadow .18s var(--ease), background .18s var(--ease);
        }
        .cm select:focus, .cm input:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px rgba(26, 71, 214, .12); }
        .cm input { flex: 1; min-width: 180px; font-weight: 600; }
        .cm select.st-valide { background: #e6f7f1; border-color: #6ee7b7; color: var(--green); }
        .cm select.st-contestable { background: #fff1f2; border-color: #fda4af; color: #be123c; }
        .saved { color: var(--green); font-size: 13px; opacity: 0; pointer-events: none; }
        .saved.on { opacity: 1; animation: checkPop .35s var(--ease) both; }

        /* 5. Workspace Footer Pagination */
        .pag-bar {
            display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
            padding: 13px 18px;
            background: linear-gradient(180deg, #fafcff, #f3f6fd);
            border-top: 1.5px solid var(--line);
        }
        .pag-info { font-size: 12.5px; font-weight: 600; color: var(--ink-500); }
        .pag-info b { color: var(--navy); font-family: 'JetBrains Mono', monospace; font-weight: 800; }
        .pag-links { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
        .pg-btn {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 34px; height: 34px; padding: 0 11px; border-radius: 10px;
            border: 1.5px solid var(--line-strong); background: #fff; color: var(--ink-700);
            text-decoration: none; font: 700 12px 'JetBrains Mono', monospace;
            transition: all .18s var(--ease);
        }
        .pg-btn:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-50); transform: translateY(-1.5px); }
        .pg-btn.active {
            background: linear-gradient(135deg, #1a47d6, #2563eb);
            border-color: transparent; color: #fff;
            box-shadow: 0 6px 16px -6px rgba(26, 71, 214, .75);
        }
        .pg-btn.disabled { opacity: .4; pointer-events: none; }

        /* Empty State */
        .empty-state {
            padding: 68px 24px; text-align: center;
            background: var(--surface); backdrop-filter: blur(12px);
            border: 1.5px dashed var(--line-strong); border-radius: 22px; color: var(--ink-500);
        }
        .workspace .empty-state { border: 0; border-radius: 0; background: #fff; }
        .empty-ico {
            width: 64px; height: 64px; margin: 0 auto 14px; border-radius: 18px;
            display: grid; place-items: center;
            background: var(--blue-50); color: var(--blue); font-size: 26px;
            box-shadow: 0 12px 26px -14px rgba(26, 71, 214, .5);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
            }
        }
    </style>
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
    $fmt = fn ($v) => number_format((float) $v, 2, ',', ' ');
    $selMm = $selectedMois !== '' ? substr($selectedMois, 5, 2) : '';
    $otherEntreprise = $entreprise === 'kyntus' ? 'tisseo' : 'kyntus';
    $colors = ['audits' => '#1a47d6', 'check' => '#6d28d9', 'malfacons' => '#db2777', 'expertises' => '#0d9488', 'coupures' => '#b45309'];
@endphp

<div class="wrap">
    @if(session('success'))
        <div class="alert alert-ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-err"><i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}</div>
    @endif

    {{-- 1. CLEAN COMMAND HEADER --}}
    <header class="head reveal-1">
        <div class="head-left">
            <div class="head-title-row">
                <span class="ent-pill"><span class="dot"></span>{{ $entrepriseLabel }}</span>
                <h1>Pénalités <span>{{ $selectedMoisLabel ?: 'Aucun mois' }}</span></h1>
            </div>
            <p>Suivi mensuel {{ $entrepriseLabel }} par catégorie de pénalité et total net après contestation</p>
        </div>

        <div class="tools">
            <a class="btn-company-switch"
               href="{{ route('penalites.index', ['entreprise' => $otherEntreprise, 'mois' => $selectedMois, 'sheet' => $sheetKey]) }}"
               title="Passer de {{ $entrepriseLabel }} à {{ $otherEntreprise === 'tisseo' ? 'TISSEO' : 'KYNTUS' }}">
                <i class="fa-solid fa-right-left"></i>
                Passer à {{ $otherEntreprise === 'tisseo' ? 'TISSEO' : 'KYNTUS' }}
            </a>
            <a class="btn-company-switch"
               href="{{ route('penalites.annual', ['entreprise' => $entreprise, 'annee' => now()->year]) }}"
               title="Ouvrir le suivi annuel">
                <i class="fa-solid fa-calendar-days"></i> Suivi annuel
            </a>

            @if($months || $isAdmin)
                <span class="tool-divider" aria-hidden="true"></span>
            @endif

            @if($months)
                <div class="period-wrap" id="periodWrap">
                    <button type="button" class="period-btn" id="periodBtn" title="Changer de mois">
                        <i class="fa-regular fa-calendar"></i>
                        <span>M{{ $selMm }}</span>
                        <i class="fa-solid fa-chevron-down chev"></i>
                    </button>
                    <div class="period-pop">
                        @foreach($months as $m)
                            @php [$yy, $mm] = explode('-', $m); @endphp
                            <a class="m-pill {{ $m === $selectedMois ? 'active' : '' }}"
                               href="{{ route('penalites.index', ['entreprise' => $entreprise, 'mois' => $m]) }}">
                                M{{ $mm }} · {{ $yy }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($isAdmin)
                <button type="button" class="btn-green" id="openImp">
                    <i class="fa-solid fa-file-arrow-up"></i> Importer
                </button>
            @endif
        </div>
    </header>

    {{-- IMPORT DRAWER --}}
    @if($isAdmin)
        <form class="imp-card {{ $errors->any() ? 'show' : '' }}" id="impCard" method="POST" action="{{ route('penalites.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="entreprise" value="{{ $entreprise }}">
            <i class="fa-solid fa-file-import" style="color:var(--blue);font-size:16px;"></i>
            <input type="file" name="file" accept=".xlsx" required>
            <label style="font-size:12.5px;color:var(--ink-500);display:inline-flex;align-items:center;gap:8px;">
                Mois (auto si vide) :
                <input type="month" name="mois" value="{{ $selectedMois }}">
            </label>
            <button class="btn-navy" type="submit" style="height:38px;"><i class="fa-solid fa-upload"></i> Importer</button>
            <span style="font-size:12px;color:var(--ink-400);">Réimporter un mois le remplace tout en conservant les commentaires déjà saisis.</span>
        </form>
    @endif

    @if(!$batch)
        <div class="empty-state reveal-2">
            <div class="empty-ico"><i class="fa-regular fa-folder-open"></i></div>
            <div style="font-size:17px;font-weight:800;color:var(--navy);margin-bottom:6px;">Aucune pénalité importée</div>
            <div style="font-size:13px;">Importez le fichier Excel de pénalités {{ $entrepriseLabel }} du mois pour démarrer.</div>
        </div>
    @else
        {{-- 2. BENTO OVERVIEW: TOTAL + PAR PÉNALITÉ + FICHIER & ACTIONS --}}
        <section class="bento reveal-2">
            <div class="kpi main" style="--c:#047857;">
                <div class="kpi-top">
                    <small>Total pénalités · {{ $selectedMoisLabel }}</small>
                    <span class="kpi-ico"><i class="fa-solid fa-euro-sign"></i></span>
                </div>
                <b><span data-total="net">{{ $fmt($totals['net']) }}</span><i>€</i></b>
                <div class="sub">
                    <span class="kpi-pill">Brut : <span data-total="brut">{{ $fmt($totals['brut']) }}</span> €</span>
                    <span>Net après contestation</span>
                </div>
            </div>

            <div class="kpi" id="selectedSheetKpi" style="--c:{{ $colors[$sheetKey] ?? '#1a47d6' }};">
                <div class="kpi-top">
                    <small>Montant par pénalité</small>
                    <span class="kpi-ico"><i class="fa-solid fa-chart-pie"></i></span>
                </div>
                <select class="kpi-select" id="sheetKpiSelect" aria-label="Choisir une pénalité à afficher">
                    @foreach($sheets as $k => $s)
                        <option value="{{ $k }}" @selected($k === $sheetKey)>{{ $s['label'] }}</option>
                    @endforeach
                </select>
                @foreach($sheets as $k => $s)
                    <div class="sheet-kpi-data" data-sheet="{{ $k }}" data-color="{{ $colors[$k] ?? '#1a47d6' }}" style="display:{{ $k === $sheetKey ? 'block' : 'none' }};">
                        <b><span data-sheet-net="{{ $k }}">{{ $fmt($totals['sheets'][$k]['net']) }}</span><i>€</i></b>
                        <div class="sub"><span class="kpi-pill">{{ $totals['sheets'][$k]['n'] }} ligne(s)</span></div>
                    </div>
                @endforeach
            </div>

            <div class="kpi file-card" style="--c:#1a47d6;">
                <div>
                    <div class="kpi-top" style="margin-bottom:8px;">
                        <small>Fichier du mois & Export</small>
                        <span class="kpi-ico"><i class="fa-solid fa-file-excel"></i></span>
                    </div>
                    <div class="file-chip" title="{{ $batch->original_filename ?: 'Pénalités' }}">
                        <span class="file-chip-name">
                            <i class="fa-solid fa-file-excel"></i>
                            <span style="overflow:hidden;text-overflow:ellipsis;">{{ $batch->original_filename ?: 'Pénalités' }}</span>
                        </span>
                        <span class="badge">{{ $fmt($totals['net']) }} €</span>
                    </div>
                </div>
                <div class="file-actions">
                    <details class="exp">
                        <summary class="btn-white">
                            <i class="fa-solid fa-download"></i> Exporter
                            <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i>
                        </summary>
                        <div class="exp-menu">
                            <a href="{{ route('penalites.export', ['batch' => $batch->id, 'sheet' => $sheetKey, 'entreprise' => $entreprise]) }}">
                                <i class="fa-regular fa-file"></i> Cette feuille seulement
                                <small>{{ $spec['label'] }}</small>
                            </a>
                            <a href="{{ route('penalites.export', ['batch' => $batch->id, 'sheet' => 'all', 'entreprise' => $entreprise]) }}">
                                <i class="fa-solid fa-layer-group"></i> Tout le fichier
                                <small>Résumé + {{ count($sheets) }} feuilles</small>
                            </a>
                        </div>
                    </details>
                    @if($isAdmin)
                        <form method="POST" action="{{ route('penalites.destroy', ['batch' => $batch->id, 'entreprise' => $entreprise]) }}"
                              onsubmit="return confirm('Supprimer toutes les pénalités de ce mois ?');" style="margin:0;">
                            @csrf @method('DELETE')
                            <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                            <button class="btn-danger" type="submit"><i class="fa-solid fa-trash"></i> Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        </section>

        {{-- 3. UNIFIED DATA WORKSPACE --}}
        <section class="workspace reveal-3">
            {{-- Sheet Tabs --}}
            <nav class="ws-tabs" aria-label="Feuilles de pénalités">
                @foreach($sheets as $k => $s)
                    <a class="file-tab {{ $k === $sheetKey ? 'active' : '' }}"
                       href="{{ route('penalites.index', ['entreprise' => $entreprise, 'mois' => $selectedMois, 'sheet' => $k]) }}">
                        <span>{{ $s['label'] }}</span>
                        <span class="badge">{{ $totals['sheets'][$k]['n'] }}</span>
                    </a>
                @endforeach
            </nav>

            @if(!empty($spec['export_col']) && $isAdmin)
                {{-- Import d'un export de commentaires, lié par ID RDV (remplace l'import précédent) --}}
                <form class="exp-strip" method="POST" action="{{ route('penalites.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="import_type" value="check_comments">
                    <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                    <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                    <strong><i class="fa-solid fa-comments"></i> Commentaires depuis un export</strong>
                    <input type="file" name="file" accept=".xlsx" required>
                    <button class="btn-navy" type="submit" style="height:36px;font-size:12.5px;"><i class="fa-solid fa-file-import"></i> {{ ($batch->export_file ?? null) ? 'Remplacer l\'export' : 'Importer l\'export' }}</button>
                    <span class="info">
                        @if($batch->export_file ?? null)
                            Dernier export : <b>{{ $batch->export_file }}</b> · <b>{{ $batch->export_count }}</b> ligne(s) liée(s) · {{ \Illuminate\Support\Carbon::parse($batch->export_at)->format('d/m/Y H:i') }}
                        @else
                            Lié par <b>ID RDV</b> à « Intervention number » · une nouvelle importation remplace la précédente.
                        @endif
                    </span>
                </form>
            @elseif(!empty($spec['export_col']) && ($batch->export_file ?? null))
                <div class="exp-strip"><span class="info">Dernier export de commentaires : <b>{{ $batch->export_file }}</b> · <b>{{ $batch->export_count }}</b> ligne(s) liée(s)</span></div>
            @endif

            {{-- Search & Columns Toolbar --}}
            <form class="search-bar" method="GET" action="{{ route('penalites.index') }}">
                <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                <input type="hidden" name="mois" value="{{ $selectedMois }}">
                <input type="hidden" name="sheet" value="{{ $sheetKey }}">

                <div class="s-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input class="s-input" type="text" name="q" value="{{ $q }}"
                           placeholder="Rechercher dans {{ $spec['label'] }} (EPS, technicien, département…)…">
                </div>

                @if($spec['editable'])
                    <select class="s-select" name="st" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="none" @selected($st === 'none')>Sans commentaire</option>
                        <option value="valide" @selected($st === 'valide')>Validé</option>
                        <option value="contestable" @selected($st === 'contestable')>Contestable</option>
                    </select>
                @endif

                <button class="btn-navy" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filtrer</button>

                <details class="exp" id="colsDd">
                    <summary class="btn-white"><i class="fa-solid fa-table-columns"></i> Colonnes</summary>
                    <div class="exp-menu" id="colMenu" style="right:0;max-height:60vh;overflow:auto;min-width:250px;"></div>
                </details>

                <button class="btn-white" type="button" id="resetOrder" style="display:none;" title="Ordre et colonnes du fichier Excel">
                    <i class="fa-solid fa-rotate-left"></i> Réinitialiser colonnes
                </button>

                @if($q !== '' || $st !== '')
                    <a class="btn-white" href="{{ route('penalites.index', ['entreprise' => $entreprise, 'mois' => $selectedMois, 'sheet' => $sheetKey]) }}">
                        <i class="fa-solid fa-xmark"></i> Réinitialiser
                    </a>
                @endif
            </form>

            @if($rows && $rows->count())
                <div class="chips" id="chipBar"></div>
                <div class="hint">
                    <span><i class="fa-solid fa-arrows-left-right"></i> Glissez un en-tête pour déplacer</span>
                    <span>·</span>
                    <span><i class="fa-solid fa-filter"></i> Filtrer</span>
                    <span>·</span>
                    <span><i class="fa-solid fa-eye-slash"></i> Masquer une colonne (affichage seulement — l'export garde l'ordre Excel)</span>
                </div>

                <div class="tbl-card">
                    <table>
                        <thead>
                        @php
                            $allCols = [];
                            foreach ($spec['cols'] as $c) {
                                $allCols[] = $c[0];
                                if ($c[0] === $spec['ref']) { $allCols[] = 'KYN'; }
                            }
                            if (!empty($spec['export_col'])) { $allCols[] = $spec['export_col']; }
                            $allCols[] = 'Montant';
                            if ($spec['editable']) { $allCols[] = 'Commentaire KYNTUS'; $allCols[] = 'Montant final'; }
                        @endphp
                        <tr>
                            <th>#</th>
                            @foreach($allCols as $cn)
                                <th data-col="{{ $cn }}" class="{{ $cn === 'Montant' ? 'hl-green' : (in_array($cn, ['Commentaire KYNTUS', 'Montant final'], true) ? 'hl-amber' : (($spec['export_col'] ?? '') === $cn ? 'hl-blue' : '')) }}">
                                    <span class="th-t">{{ $cn }}</span><button type="button" class="th-btn th-f {{ in_array($cn, $activeCols, true) ? 'on' : '' }}" title="Filtrer cette colonne"><i class="fa-solid fa-filter"></i></button><button type="button" class="th-btn th-h" title="Masquer cette colonne"><i class="fa-solid fa-eye-slash"></i></button>
                                </th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($rows as $r)
                            @php
                                $note = '';
                                if ($spec['editable'] && $r->commentaire) {
                                    $note = trim(preg_replace('/^\s*(contestable|valid[ée]e?s?)\s*[-:–]?\s*/iu', '', $r->commentaire));
                                }
                            @endphp
                            <tr data-id="{{ $r->id }}">
                                <td class="num-row">{{ $rows->firstItem() + $loop->index }}</td>
                                @foreach($spec['cols'] as [$label, $tone])
                                    @php $cv = trim(strip_tags(preg_replace('/<br\s*\/?>/i', ' · ', (string) ($r->d[$label] ?? '')))); $cv = preg_replace('/^[\s·]+|[\s·]+$/u', '', $cv); @endphp
                                    <td @if($cv === '?') class="q" @endif title="{{ $cv }}">{{ $cv }}</td>
                                    @if($label === $spec['ref'])
                                        <td class="kyn-c">{{ $r->kyn ?? '' }}</td>
                                    @endif
                                @endforeach
                                @if(!empty($spec['export_col']))
                                    <td class="cm-exp" title="{{ $r->commentaire_export }}">{{ $r->commentaire_export }}</td>
                                @endif
                                <td class="num-main">{{ $fmt($r->montant) }} €</td>
                                @if($spec['editable'])
                                    <td>
                                        <div class="cm">
                                            <select class="cm-st {{ $r->statut ? 'st-' . $r->statut : '' }}" {{ $isAdmin ? '' : 'disabled' }}>
                                                <option value="">—</option>
                                                <option value="valide" @selected($r->statut === 'valide')>Validé</option>
                                                <option value="contestable" @selected($r->statut === 'contestable')>Contestable</option>
                                            </select>
                                            <input class="cm-note" type="text" value="{{ $note !== '' ? $note : ($r->statut ? '' : $r->commentaire) }}"
                                                   placeholder="Commentaire…" {{ $isAdmin ? '' : 'readonly' }}>
                                            <span class="saved"><i class="fa-solid fa-check"></i></span>
                                        </div>
                                    </td>
                                    <td class="num-final mf">{{ $r->montant_final === null ? '' : $fmt($r->montant_final) . ' €' }}</td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                @php
                    $cur = $rows->currentPage(); $last = $rows->lastPage();
                    $from = max(1, $cur - 2); $to = min($last, $cur + 2);
                @endphp
                <div class="pag-bar">
                    <div class="pag-info">
                        Affichage de <b>{{ number_format($rows->firstItem(), 0, ',', ' ') }}</b> à <b>{{ number_format($rows->lastItem(), 0, ',', ' ') }}</b>
                        sur <b>{{ number_format($rows->total(), 0, ',', ' ') }}</b> lignes · Page <b>{{ $cur }}</b> / <b>{{ $last }}</b>
                    </div>
                    @if($last > 1)
                        <div class="pag-links">
                            <a class="pg-btn {{ $cur <= 1 ? 'disabled' : '' }}" href="{{ $rows->url(max(1, $cur - 1)) }}"><i class="fa-solid fa-chevron-left"></i></a>
                            @if($from > 1) <a class="pg-btn" href="{{ $rows->url(1) }}">1</a> @if($from > 2) <span>…</span> @endif @endif
                            @for($p = $from; $p <= $to; $p++)
                                <a class="pg-btn {{ $p === $cur ? 'active' : '' }}" href="{{ $rows->url($p) }}">{{ $p }}</a>
                            @endfor
                            @if($to < $last) @if($to < $last - 1) <span>…</span> @endif <a class="pg-btn" href="{{ $rows->url($last) }}">{{ $last }}</a> @endif
                            <a class="pg-btn {{ $cur >= $last ? 'disabled' : '' }}" href="{{ $rows->url(min($last, $cur + 1)) }}"><i class="fa-solid fa-chevron-right"></i></a>
                        </div>
                    @endif
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-ico"><i class="fa-regular fa-rectangle-list"></i></div>
                    <div style="font-size:15px;font-weight:800;color:var(--navy);margin-bottom:4px;">Aucune ligne dans cette feuille</div>
                    <div style="font-size:12.5px;">Essayez de modifier vos filtres ou de sélectionner une autre feuille.</div>
                </div>
            @endif
        </section>
    @endif
</div>

<script>
(function () {
    // Period popover
    const pw = document.getElementById('periodWrap');
    if (pw) {
        document.getElementById('periodBtn').addEventListener('click', e => { e.stopPropagation(); pw.classList.toggle('open'); });
        document.addEventListener('click', e => { if (!pw.contains(e.target)) pw.classList.remove('open'); });
    }

    // Close open <details class="exp"> on outside click
    document.addEventListener('click', e => {
        document.querySelectorAll('details.exp[open]').forEach(d => {
            if (!d.contains(e.target)) d.removeAttribute('open');
        });
    });

    // Import drawer toggle
    const oi = document.getElementById('openImp');
    if (oi) oi.addEventListener('click', () => document.getElementById('impCard').classList.toggle('show'));

    // Sheet KPI switcher
    const sheetSelect = document.getElementById('sheetKpiSelect');
    const sheetCard = document.getElementById('selectedSheetKpi');
    if (sheetSelect && sheetCard) {
        const sheetData = Array.from(sheetCard.querySelectorAll('.sheet-kpi-data'));
        sheetSelect.addEventListener('change', function () {
            sheetData.forEach(item => {
                const active = item.dataset.sheet === this.value;
                item.style.display = active ? 'block' : 'none';
                if (active) sheetCard.style.setProperty('--c', item.dataset.color || '#1a47d6');
            });
        });
    }

    // Smooth mouse-tracking spotlight glow on KPI/Bento cards
    document.querySelectorAll('.kpi').forEach(card => {
        card.addEventListener('pointermove', e => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
            card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
        });
    });
})();
</script>

<div id="fpop"></div>
<script>
(function () {
    const table = document.querySelector('.tbl-card table');
    if (!table) return;
    const SHEET = @json($sheetKey);
    const VALUES_URL = (() => {
        const raw = @json($batch ? route('penalites.values', ['batch' => $batch->id, 'entreprise' => $entreprise]) : '');
        if (!raw) return '';
        try { const u = new URL(raw, location.origin); return u.pathname + u.search; } catch (e) { return raw; }
    })();
    const headRow = table.querySelector('thead tr');
    const ths = Array.from(headRow.children);
    const total = ths.length;
    const K_ORDER = 'pen_order_' + SHEET + '_' + total, K_HIDE = 'pen_hide_' + SHEET + '_' + total;
    const rows = () => Array.from(table.querySelectorAll('tr'));
    rows().forEach(tr => Array.from(tr.children).forEach((c, i) => c.dataset.i = i));
    const nameOf = i => ths[i].dataset.col || '';

    const load = (k, fb) => { try { const v = JSON.parse(localStorage.getItem(k) || 'null'); return v === null ? fb : v; } catch (e) { return fb; } };
    const store = (k, v, isDef) => { try { isDef ? localStorage.removeItem(k) : localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };

    let order = Array.from({length: total - 1}, (_, k) => k + 1);
    const so = load(K_ORDER, null);
    if (Array.isArray(so) && so.length === order.length && order.every(x => so.includes(x))) order = so;
    const hidden = new Set((load(K_HIDE, []) || []).filter(x => Number.isInteger(x) && x > 0 && x < total));

    const styleEl = document.createElement('style'); document.head.appendChild(styleEl);
    const reset = document.getElementById('resetOrder');
    const isDefOrder = () => order.every((x, k) => x === k + 1);

    function applyHidden() {
        styleEl.textContent = Array.from(hidden).map(i => '.tbl-card [data-i="' + i + '"]{display:none}').join('\n');
        if (reset) reset.style.display = (isDefOrder() && !hidden.size) ? 'none' : '';
        renderMenu();
    }
    function applyOrder() {
        rows().forEach(tr => {
            const map = {};
            Array.from(tr.children).forEach(c => map[c.dataset.i] = c);
            tr.appendChild(map[0]);
            order.forEach(i => { if (map[i]) tr.appendChild(map[i]); });
        });
    }
    const persist = () => { store(K_ORDER, order, isDefOrder()); store(K_HIDE, Array.from(hidden), !hidden.size); };

    // --- menu « Colonnes »
    const menu = document.getElementById('colMenu');
    function renderMenu() {
        if (!menu) return;
        menu.innerHTML = '';
        const all = document.createElement('a'); all.href = '#'; all.innerHTML = '<i class="fa-solid fa-eye"></i> Tout afficher';
        all.onclick = e => { e.preventDefault(); hidden.clear(); applyHidden(); persist(); };
        menu.appendChild(all);
        order.forEach(i => {
            const lab = document.createElement('label');
            lab.style.cssText = 'display:flex;align-items:center;gap:8px;padding:7px 12px;font-size:12.5px;cursor:pointer;border-radius:8px;';
            const cb = document.createElement('input'); cb.type = 'checkbox'; cb.checked = !hidden.has(i); cb.style.accentColor = '#1a47d6';
            cb.onchange = () => { cb.checked ? hidden.delete(i) : hidden.add(i); applyHidden(); persist(); };
            lab.appendChild(cb); lab.appendChild(document.createTextNode(nameOf(i)));
            menu.appendChild(lab);
        });
    }

    // --- glisser-déposer des colonnes
    let drag = null;
    ths.forEach(th => {
        if (th.dataset.i === '0') return;
        th.classList.add('movable');
        th.draggable = true;
        th.addEventListener('dragstart', e => { drag = +th.dataset.i; th.classList.add('dragging'); e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', String(drag)); });
        th.addEventListener('dragend', () => { th.classList.remove('dragging'); ths.forEach(t => t.classList.remove('drop-l', 'drop-r')); });
        th.addEventListener('dragover', e => {
            if (drag === null) return;
            e.preventDefault();
            const target = +th.dataset.i;
            ths.forEach(t => t.classList.remove('drop-l', 'drop-r'));
            if (target === drag) return;
            th.classList.add(order.indexOf(drag) > order.indexOf(target) ? 'drop-l' : 'drop-r');
        });
        th.addEventListener('drop', e => {
            e.preventDefault();
            const target = +th.dataset.i;
            if (drag === null || target === drag) return;
            const to = order.indexOf(target);
            order.splice(order.indexOf(drag), 1);
            order.splice(to, 0, drag);
            drag = null;
            applyOrder(); applyHidden(); persist();
        });
        const h = th.querySelector('.th-h');
        if (h) h.addEventListener('click', e => { e.stopPropagation(); hidden.add(+th.dataset.i); applyHidden(); persist(); });
    });
    if (reset) reset.addEventListener('click', () => { order = order.slice().sort((a, b) => a - b); hidden.clear(); applyOrder(); applyHidden(); persist(); });

    // --- filtre par colonne
    const pop = document.getElementById('fpop');
    const cur = () => new URLSearchParams(location.search);
    const go = p => { p.delete('page'); location.href = location.pathname + '?' + p.toString(); };
    const esc = s => String(s).replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
    const clean = s => String(s).replace(/<br\s*\/?>/gi, ' · ').replace(/<[^>]*>/g, '').trim();

    function openFilter(btn, col) {
        const p = cur();
        const curText = p.get('flt[' + col + ']') || '';
        const curSel = p.getAll('sel[' + col + '][]');
        pop.innerHTML = '<h4>' + esc(col) + '</h4>'
            + '<input type="text" id="fText" placeholder="Contient…" value="' + esc(curText) + '">'
            + '<input type="text" id="fSearch" placeholder="Chercher dans les valeurs…">'
            + '<div class="fl" id="fList"><div style="padding:10px;color:#7587a8;font-size:12px;">Chargement…</div></div>'
            + '<div style="font-size:11px;color:#7587a8;" id="fNote"></div>'
            + '<div class="fa"><span><span class="lk" id="fAll">Tout</span><span class="lk" id="fNone">Aucun</span></span>'
            + '<span><button type="button" class="btn-white" id="fClear" style="height:32px;padding:0 12px;font-size:12px;">Effacer</button> '
            + '<button type="button" class="btn-navy" id="fOk" style="height:32px;padding:0 14px;font-size:12px;">Appliquer</button></span></div>';
        const r = btn.getBoundingClientRect();
        pop.style.left = Math.max(8, Math.min(r.left, window.innerWidth - 332)) + 'px';
        pop.style.top = Math.min(r.bottom + 6, window.innerHeight - 385) + 'px';
        pop.style.display = 'block';

        const list = pop.querySelector('#fList');
        fetch(VALUES_URL + (VALUES_URL.includes('?') ? '&' : '?') + 'sheet=' + encodeURIComponent(SHEET) + '&col=' + encodeURIComponent(col), {
            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
        })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(j => {
                list.innerHTML = '';
                (j.values || []).forEach(x => {
                    const lab = document.createElement('label');
                    const shown = x.v === '' ? '(vide)' : clean(x.v);
                    lab.dataset.t = shown.toLowerCase();
                    lab.innerHTML = '<input type="checkbox" value="' + esc(x.v) + '"><span class="v" title="' + esc(shown) + '">' + esc(shown) + '</span><span class="n">' + x.n + '</span>';
                    lab.querySelector('input').checked = curSel.includes(x.v);
                    list.appendChild(lab);
                });
                if (j.truncated) pop.querySelector('#fNote').textContent = 'Plus de 300 valeurs : utilisez « Contient… ».';
            })
            .catch(err => {
                list.innerHTML = '<div style="padding:10px;color:#be123c;font-size:12px;">Erreur de chargement (' + esc(err.message) + ')</div>';
            });

        pop.querySelector('#fSearch').oninput = e => {
            const q = e.target.value.toLowerCase();
            list.querySelectorAll('label').forEach(l => l.classList.toggle('hide', q !== '' && !l.dataset.t.includes(q)));
        };
        pop.querySelector('#fAll').onclick = () => list.querySelectorAll('label:not(.hide) input').forEach(i => i.checked = true);
        pop.querySelector('#fNone').onclick = () => list.querySelectorAll('input').forEach(i => i.checked = false);
        pop.querySelector('#fClear').onclick = () => { const q = cur(); q.delete('flt[' + col + ']'); q.delete('sel[' + col + '][]'); go(q); };
        pop.querySelector('#fOk').onclick = () => {
            const q = cur();
            q.delete('flt[' + col + ']'); q.delete('sel[' + col + '][]');
            const t = pop.querySelector('#fText').value.trim();
            if (t) q.set('flt[' + col + ']', t);
            const boxes = Array.from(list.querySelectorAll('input'));
            const checked = boxes.filter(i => i.checked);
            if (checked.length && checked.length < boxes.length) checked.forEach(i => q.append('sel[' + col + '][]', i.value));
            go(q);
        };
        pop.querySelector('#fText').focus();
        pop.querySelector('#fText').onkeydown = e => { if (e.key === 'Enter') pop.querySelector('#fOk').click(); };
    }
    ths.forEach(th => {
        const f = th.querySelector('.th-f');
        if (f) f.addEventListener('click', e => { e.stopPropagation(); openFilter(f, th.dataset.col); });
    });
    document.addEventListener('click', e => { if (!pop.contains(e.target)) pop.style.display = 'none'; });

    // --- bandeau des filtres actifs
    (function chips() {
        const bar = document.getElementById('chipBar');
        const p = cur();
        const items = [];
        const sels = {};
        p.forEach((val, key) => {
            let m = key.match(/^flt\[(.+)\]$/);
            if (m) items.push({col: m[1], label: m[1] + ' contient « ' + val + ' »'});
            m = key.match(/^sel\[(.+)\]\[\]$/);
            if (m) (sels[m[1]] = sels[m[1]] || []).push(val === '' ? '(vide)' : clean(val));
        });
        Object.keys(sels).forEach(c => items.push({col: c, label: c + ' : ' + sels[c].slice(0, 3).join(', ') + (sels[c].length > 3 ? ' +' + (sels[c].length - 3) : '')}));
        if (!items.length) return;
        bar.classList.add('show');
        bar.innerHTML = '<b><i class="fa-solid fa-filter"></i> Filtres :</b>';
        items.forEach(it => {
            const s = document.createElement('span'); s.className = 'chip';
            s.innerHTML = esc(it.label) + ' <button type="button" title="Retirer">✕</button>';
            s.querySelector('button').onclick = () => { const q = cur(); q.delete('flt[' + it.col + ']'); q.delete('sel[' + it.col + '][]'); go(q); };
            bar.appendChild(s);
        });
        const all = document.createElement('button'); all.type = 'button'; all.className = 'btn-white'; all.style.cssText = 'height:30px;padding:0 12px;font-size:12px;';
        all.textContent = 'Tout effacer';
        all.onclick = () => { const q = cur(); Array.from(q.keys()).forEach(k => { if (/^(flt|sel)\[/.test(k)) q.delete(k); }); go(q); };
        bar.appendChild(all);
    })();

    applyOrder(); applyHidden();
})();
</script>

@if($batch && $spec['editable'] && $isAdmin)
<script>
(function () {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const commentBase = (() => {
        const raw = @json(url('/penalites/rows'));
        try { return new URL(raw, location.origin).pathname; } catch (e) { return '/penalites/rows'; }
    })();
    const url = (id) => commentBase + '/' + id + '?entreprise=' + encodeURIComponent(@json($entreprise));
    const num = (v) => Number(v).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2});

    function applyTotals(t) {
        document.querySelectorAll('[data-total="net"]').forEach(e => e.textContent = num(t.net));
        document.querySelectorAll('[data-total="brut"]').forEach(e => e.textContent = num(t.brut));
        Object.keys(t.sheets).forEach(k => {
            const el = document.querySelector('[data-sheet-net="' + k + '"]');
            if (el) el.textContent = num(t.sheets[k].net);
        });
        const chip = document.querySelector('.file-chip .badge');
        if (chip) chip.textContent = num(t.net) + ' €';
    }

    function save(tr) {
        const sel = tr.querySelector('.cm-st');
        const note = tr.querySelector('.cm-note');
        const mark = tr.querySelector('.saved');
        fetch(url(tr.dataset.id), {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token},
            body: JSON.stringify({statut: sel.value || null, note: note.value})
        }).then(r => r.json()).then(j => {
            if (!j.ok) return;
            sel.className = 'cm-st' + (sel.value ? ' st-' + sel.value : '');
            tr.querySelector('.mf').textContent = j.montant_final === null ? '' : num(j.montant_final) + ' €';
            applyTotals(j.totals);
            mark.classList.remove('on');
            void mark.offsetWidth;
            mark.classList.add('on');
            setTimeout(() => mark.classList.remove('on'), 1300);
        }).catch(() => alert('Échec de l’enregistrement du commentaire.'));
    }

    document.querySelectorAll('tr[data-id]').forEach(tr => {
        tr.querySelector('.cm-st').addEventListener('change', () => save(tr));
        const note = tr.querySelector('.cm-note');
        let last = note.value;
        note.addEventListener('blur', () => { if (note.value !== last) { last = note.value; save(tr); } });
        note.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); note.blur(); } });
    });
})();
</script>
@endif
</body>
</html>