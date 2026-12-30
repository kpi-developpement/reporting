<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pénalités {{ $entrepriseLabel }} · {{ $selectedMoisLabel ?: 'Suivi' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <style>
        :root {
            --bg: #eef3fc; --bg-deep: #e4ecf9; --white: #ffffff;
            --glass: rgba(255, 255, 255, 0.82); --glass-strong: rgba(255, 255, 255, 0.93); --glass-elevated: rgba(255, 255, 255, 0.97);
            --surface-soft: #f5f8ff; --surface-muted: #edf2fb;
            --ink-950: #050d21; --ink-900: #09152f; --ink-700: #1e3156; --ink-500: #4c6085; --ink-400: #7689ac; --ink-300: #9fb0cd;
            --line: rgba(196, 210, 233, 0.72); --line-strong: #c3d2eb; --line-focus: rgba(37, 99, 235, 0.42);
            --navy: #07163b; --navy-2: #122f75; --navy-3: #1b449c;
            --blue: #2563eb; --blue-vivid: #3b82f6; --cyan: #06b6d4; --indigo: #4f46e5; --blue-50: #eef5ff; --blue-100: #d6e6ff;
            --green: #047857; --green-vivid: #059669; --green-accent: #10b981; --green-soft: #e7faf2; --green-line: #6ee7b7;
            --amber: #b45309; --amber-vivid: #d97706; --amber-soft: #fffbeb; --amber-line: #fcd34d;
            --rose: #be123c; --rose-vivid: #e11d48; --rose-soft: #fff1f3; --rose-line: #fda4af;
            --purple: #5b21b6; --purple-vivid: #7c3aed; --purple-soft: #f4f1ff; --purple-line: #c4b5fd;
            --shadow-xs: 0 2px 6px -1px rgba(7, 22, 59, 0.05), 0 1px 2px rgba(7, 22, 59, 0.04);
            --shadow-card: 0 22px 48px -26px rgba(7, 22, 59, 0.24), 0 6px 16px -6px rgba(7, 22, 59, 0.06);
            --shadow-hover: 0 30px 60px -22px rgba(37, 99, 235, 0.26), 0 10px 24px -10px rgba(7, 22, 59, 0.1), 0 0 0 1px rgba(59, 130, 246, 0.22);
            --shadow-pop: 0 30px 68px -14px rgba(7, 22, 59, 0.34), 0 8px 20px -8px rgba(7, 22, 59, 0.12), 0 0 0 1px rgba(203, 213, 232, 0.72);
            --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
            --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
            --ease-silk: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *, *::before, *::after { box-sizing: border-box; }
        [hidden] { display: none !important; }

        html, body {
            margin: 0; min-height: 100vh;
            background: radial-gradient(120% 90% at 50% 0%, #f5f8ff 0%, var(--bg) 52%, var(--bg-deep) 100%);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 500; font-size: 14px; line-height: 1.42;
            -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; overflow-x: clip;
        }
        ::selection { background: rgba(37, 99, 235, 0.18); color: var(--navy); }

        /* 0. Fond atmosphérique animé + Texture grain + Laser AJAX */
        .bg-aura { position: fixed; inset: -14%; z-index: 0; pointer-events: none; overflow: hidden; }
        .bg-aura::before, .bg-aura::after { content: ""; position: absolute; border-radius: 50%; filter: blur(86px); opacity: 0.5; will-change: transform; }
        .bg-aura::before { width: 60vw; height: 60vw; max-width: 840px; max-height: 840px; top: -16%; left: -8%; background: radial-gradient(circle, rgba(59, 130, 246, 0.36) 0%, rgba(79, 70, 229, 0.18) 46%, transparent 72%); animation: fxOrbA 20s ease-in-out infinite alternate; }
        .bg-aura::after { width: 56vw; height: 56vw; max-width: 800px; max-height: 800px; right: -10%; bottom: -16%; background: radial-gradient(circle, rgba(6, 182, 212, 0.32) 0%, rgba(16, 185, 129, 0.2) 48%, transparent 74%); animation: fxOrbB 24s ease-in-out infinite alternate; }
        .bg-grain { position: fixed; inset: 0; z-index: 1; pointer-events: none; opacity: 0.024; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E"); background-size: 180px 180px; }

        .top-loader { position: fixed; top: 0; left: 0; right: 0; height: 3.5px; z-index: 5000; pointer-events: none; opacity: 0; transition: opacity 0.22s ease; }
        .top-loader.active { opacity: 1; }
        .top-loader::before { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, transparent, #2563eb, #06b6d4, #10b981, #3b82f6, transparent); background-size: 55% 100%; animation: fxLaser 1s linear infinite; box-shadow: 0 0 16px rgba(37, 99, 235, 0.85); }

        .wrap { position: relative; z-index: 2; max-width: 1580px; margin: 0 auto; padding: 18px 24px 64px; }

        /* Alerts */
        .alert { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 18px; border-radius: 16px; margin-bottom: 16px; font-size: 13px; font-weight: 600; backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); animation: fxSlideDown 0.44s var(--ease-out-expo) backwards; box-shadow: 0 16px 34px -18px rgba(7, 22, 59, 0.22); transition: transform 0.22s var(--ease-out-expo), opacity 0.22s ease; }
        .alert:hover { transform: translateY(-1px); }
        .alert-body { display: inline-flex; align-items: center; gap: 10px; min-width: 0; }
        .alert-body i { font-size: 15px; flex-shrink: 0; }
        .alert-ok { background: rgba(231, 250, 242, 0.94); border: 1.5px solid var(--green-line); color: #065f46; }
        .alert-err { background: rgba(255, 241, 243, 0.95); border: 1.5px solid var(--rose-line); color: #9f1239; }
        .alert-warn { background: rgba(255, 251, 235, 0.96); border: 1.5px solid var(--amber-line); color: #92400e; }
        .alert-close { border: 0; background: transparent; color: inherit; opacity: 0.65; cursor: pointer; padding: 5px 8px; border-radius: 9px; transition: opacity 0.18s ease, background 0.18s ease, transform 0.24s var(--ease-spring); }
        .alert-close:hover { opacity: 1; background: rgba(0, 0, 0, 0.06); transform: rotate(90deg) scale(1.08); }
        .alert-dup-list { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
        .dup-pill { display: inline-flex; align-items: center; gap: 5px; padding: 2px 8px; border-radius: 999px; font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; margin-left: 4px; }
        .dup-pill.conflict { background: var(--rose-soft); border: 1px solid var(--rose-line); color: var(--rose); }
        .dup-pill.hist { background: var(--amber-soft); border: 1px solid var(--amber-line); color: var(--amber); }

        /* Buttons & Micro-Animated Icons */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 38px; padding: 0 16px; border-radius: 12px; text-decoration: none; font-family: inherit; font-size: 12.5px; font-weight: 700; letter-spacing: -0.01em; cursor: pointer; white-space: nowrap; user-select: none; }
        .btn i { transition: transform 0.28s var(--ease-spring), color 0.2s ease; }
        .btn-sm { height: 34px; padding: 0 13px; font-size: 12px; border-radius: 10px; gap: 6.5px; }

        .btn-white { border: 1px solid var(--line-strong); background: linear-gradient(180deg, #ffffff 0%, #f8faff 100%); color: var(--ink-700); box-shadow: var(--shadow-xs), inset 0 1px 0 rgba(255, 255, 255, 0.9); }
        .btn-white:hover { border-color: var(--blue-vivid); color: var(--blue); background: linear-gradient(180deg, #ffffff 0%, var(--blue-50) 100%); box-shadow: 0 12px 24px -12px rgba(37, 99, 235, 0.42), 0 0 0 3px rgba(37, 99, 235, 0.08); }

        .btn-soft { border: 1px solid rgba(195, 210, 235, 0.85); background: rgba(245, 248, 255, 0.88); color: var(--ink-700); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9); }
        .btn-soft:hover { border-color: rgba(59, 130, 246, 0.48); background: var(--white); color: var(--blue); box-shadow: 0 12px 22px -12px rgba(37, 99, 235, 0.38), 0 0 0 3px rgba(37, 99, 235, 0.08); }

        .btn-navy { border: 1px solid rgba(255, 255, 255, 0.14); background: linear-gradient(135deg, var(--navy) 0%, var(--navy-2) 52%, #2563eb 100%); background-size: 175% 100%; color: #fff; box-shadow: 0 12px 24px -10px rgba(7, 22, 59, 0.72), inset 0 1px 0 rgba(255, 255, 255, 0.2); }
        .btn-navy:hover { background-position: 100% 0; box-shadow: 0 16px 30px -10px rgba(37, 99, 235, 0.68), inset 0 1px 0 rgba(255, 255, 255, 0.28); }

        .btn-green { border: 1px solid rgba(255, 255, 255, 0.18); background: linear-gradient(135deg, #047857 0%, #059669 52%, #10b981 100%); background-size: 165% 100%; color: #fff; box-shadow: 0 12px 26px -10px rgba(5, 150, 105, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.24); }
        .btn-green:hover { background-position: 100% 0; filter: brightness(1.04); box-shadow: 0 16px 32px -10px rgba(16, 185, 129, 0.82), inset 0 1px 0 rgba(255, 255, 255, 0.3); }

        .btn-danger { border: 1px solid #fecdd3; background: var(--rose-soft); color: var(--rose); }
        .btn-danger:hover { background: var(--rose); border-color: var(--rose); color: #fff; }

        .btn:hover .fa-right-left { transform: scaleX(-1) translateX(-1px); }
        .btn:hover .fa-calendar-days { transform: translateY(-1.5px) scale(1.08); }
        .btn:hover .fa-file-arrow-up, .btn:hover .fa-upload { transform: translateY(-2px) scale(1.08); }
        .btn:hover .fa-download { transform: translateY(1.5px) scale(1.08); }
        .btn:hover .fa-gear { transform: rotate(75deg); }
        .btn:hover .fa-rotate-left { transform: rotate(-165deg); }
        .btn:hover .fa-magnifying-glass { transform: scale(1.14) rotate(-8deg); }
        .btn:hover .fa-wand-magic-sparkles { transform: rotate(14deg) scale(1.14); color: var(--purple-vivid); }
        .btn:hover .fa-table-columns { transform: scale(1.1); }
        .btn:hover .fa-xmark { transform: rotate(90deg) scale(1.12); }

        /* 1. Spotlight Specular Cards & Hero Command Header */
        .spotlight-card { --mx: 50%; --my: 50%; --rx: 0deg; --ry: 0deg; position: relative; }
        .spotlight-card::after { content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; transition: opacity 0.35s ease; background: radial-gradient(420px circle at var(--mx) var(--my), rgba(59, 130, 246, 0.11), transparent 64%); z-index: 0; }
        .spotlight-card:hover::after { opacity: 1; }
        .spotlight-card > * { position: relative; z-index: 1; }

        .card-border-glow { position: absolute !important; inset: 0; border-radius: inherit; padding: 1.5px; pointer-events: none; opacity: 0; transition: opacity 0.32s ease; background: radial-gradient(280px circle at var(--mx) var(--my), rgba(37, 99, 235, 0.55), rgba(6, 182, 212, 0.25) 42%, transparent 72%); -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0); -webkit-mask-composite: xor; mask-composite: exclude; z-index: 2 !important; }
        .spotlight-card:hover > .card-border-glow { opacity: 1; }

        .hero-card { z-index: 30; display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap; padding: 18px 24px; margin-bottom: 18px; background: var(--glass-strong); backdrop-filter: blur(22px) saturate(160%); -webkit-backdrop-filter: blur(22px) saturate(160%); border: 1px solid rgba(255, 255, 255, 0.92); border-radius: 22px; box-shadow: var(--shadow-card), inset 0 1px 0 #ffffff; overflow: visible; animation: fxHeroIn 0.6s var(--ease-out-expo) backwards; transition: box-shadow 0.35s var(--ease-silk), border-color 0.3s ease; }
        .hero-card:hover { box-shadow: 0 26px 54px -24px rgba(7, 22, 59, 0.28), 0 6px 16px -6px rgba(37, 99, 235, 0.08), inset 0 1px 0 #ffffff; }
        .hero-card::before { content: ""; position: absolute; top: 0; left: 24px; right: 24px; height: 3px; border-radius: 0 0 999px 999px; background: linear-gradient(90deg, #1d4ed8, #06b6d4, #10b981, #3b82f6, #1d4ed8); background-size: 240% 100%; animation: fxBeam 7s linear infinite; z-index: 3; }

        .hero-left { display: flex; align-items: center; gap: 15px; min-width: 0; }
        .hero-emblem { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 15px; flex-shrink: 0; background: linear-gradient(145deg, var(--navy) 0%, var(--navy-2) 55%, var(--blue) 100%); color: #fff; font-size: 19px; box-shadow: 0 12px 24px -10px rgba(18, 47, 117, 0.7), inset 0 1px 1px rgba(255, 255, 255, 0.28); transition: transform 0.38s var(--ease-spring), box-shadow 0.3s ease; }
        .hero-card:hover .hero-emblem { transform: scale(1.06) rotate(-4deg); box-shadow: 0 16px 28px -8px rgba(37, 99, 235, 0.65), inset 0 1px 1px rgba(255, 255, 255, 0.35); }

        .hero-heading-group { display: flex; flex-direction: column; gap: 3px; min-width: 0; }
        .hero-title-row { display: flex; align-items: center; gap: 11px; flex-wrap: wrap; }
        .co-pill { display: inline-flex; align-items: center; gap: 7px; padding: 4.5px 11px; border-radius: 999px; background: var(--blue-50); border: 1px solid rgba(37, 99, 235, 0.24); color: var(--navy-2); font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 800; letter-spacing: 0.7px; text-transform: uppercase; box-shadow: 0 3px 10px -4px rgba(37, 99, 235, 0.3); transition: transform 0.24s var(--ease-spring), border-color 0.2s ease; }
        .hero-card:hover .co-pill { border-color: rgba(37, 99, 235, 0.42); }
        .co-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--green-accent); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: fxDotPulse 2.2s ease-out infinite; }

        .hero-left h1 { margin: 0; display: inline-flex; align-items: center; gap: 9px; flex-wrap: wrap; font-size: clamp(20px, 1.9vw, 24px); font-weight: 800; letter-spacing: -0.6px; color: var(--ink-950); line-height: 1.18; }
        .hero-period-tag { display: inline-flex; align-items: center; padding: 2px 11px; border-radius: 9px; background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(6, 182, 212, 0.12)); border: 1px solid rgba(37, 99, 235, 0.2); color: var(--blue); font-size: 0.88em; font-weight: 800; letter-spacing: -0.3px; }
        .hero-sub { margin: 0; font-size: 12px; font-weight: 600; color: var(--ink-400); letter-spacing: -0.01em; }

        .tools { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; }
        .tool-sep { width: 1px; height: 26px; background: linear-gradient(180deg, transparent, var(--line-strong), transparent); margin: 0 3px; }

        /* Period selector */
        .period-wrap { position: relative; display: inline-block; }
        .period-btn { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 15px; border: 1px solid rgba(255, 255, 255, 0.18); border-radius: 12px; color: #fff; background: linear-gradient(135deg, var(--navy) 0%, #1d4ed8 58%, #0284c7 100%); font-family: 'JetBrains Mono', monospace; font-size: 12.5px; font-weight: 700; cursor: pointer; box-shadow: 0 12px 24px -10px rgba(37, 99, 235, 0.78), inset 0 1px 0 rgba(255, 255, 255, 0.22); }
        .period-btn:hover { filter: brightness(1.07); }
        .period-btn .chev { font-size: 10px; transition: transform 0.28s var(--ease-spring); }
        .period-wrap.open .chev { transform: rotate(180deg); }
        .period-pop { display: none; position: absolute; right: 0; top: calc(100% + 10px); z-index: 1000; width: 400px; max-width: calc(100vw - 32px); padding: 15px; background: var(--glass-elevated); backdrop-filter: blur(24px) saturate(160%); -webkit-backdrop-filter: blur(24px) saturate(160%); border: 1px solid rgba(255, 255, 255, 0.96); border-radius: 20px; box-shadow: var(--shadow-pop); }
        .period-pop-head { grid-column: 1 / -1; display: flex; align-items: center; justify-content: space-between; padding: 0 4px 8px; margin-bottom: 2px; border-bottom: 1px solid var(--line); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: var(--ink-500); }
        .period-wrap.open .period-pop { display: grid; grid-template-columns: repeat(auto-fill, minmax(108px, 1fr)); gap: 8px; animation: fxPopIn 0.28s var(--ease-out-expo) backwards; transform-origin: top right; }
        .m-pill { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 36px; padding: 0 10px; border-radius: 11px; border: 1px solid var(--line-strong); background: var(--white); color: var(--ink-700); text-decoration: none; font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 700; box-shadow: var(--shadow-xs); }
        .m-pill:hover { border-color: var(--blue-vivid); color: var(--blue); background: var(--blue-50); box-shadow: 0 10px 18px -10px rgba(37, 99, 235, 0.45); }
        .m-pill.active { background: linear-gradient(135deg, var(--navy-2), var(--blue) 60%, #0284c7); border-color: transparent; color: #fff; box-shadow: 0 10px 20px -8px rgba(37, 99, 235, 0.78), inset 0 1px 0 rgba(255, 255, 255, 0.25); }
        .m-pill.active::after { content: ""; width: 6px; height: 6px; border-radius: 50%; background: #6ee7b7; box-shadow: 0 0 8px #6ee7b7; }

        /* Import drawer */
        .imp-card { position: relative; z-index: 25; display: none; flex-wrap: wrap; align-items: center; gap: 12px; padding: 16px 22px; margin-bottom: 18px; background: linear-gradient(135deg, rgba(255, 255, 255, 0.96), rgba(240, 247, 255, 0.94)); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1.5px solid rgba(59, 130, 246, 0.3); border-radius: 20px; box-shadow: var(--shadow-card), 0 0 0 4px rgba(59, 130, 246, 0.06); }
        .imp-card.show { display: flex; animation: fxSlideDown 0.36s var(--ease-out-expo) backwards; }
        .imp-label { display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 700; color: var(--ink-700); }
        .imp-label i { color: var(--blue); font-size: 14px; }
        .imp-card input[type=file], .imp-card input[type=month], .imp-card select { height: 38px; padding: 5px 12px; border-radius: 11px; border: 1px solid var(--line-strong); background: var(--white); color: var(--ink-900); font-family: inherit; font-size: 12.5px; font-weight: 600; outline: none; box-shadow: var(--shadow-xs); transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease; }
        .imp-card input[type=file]:hover, .imp-card input[type=month]:hover, .imp-card select:hover { border-color: var(--blue-vivid); }
        .imp-card input[type=file]::file-selector-button { margin-right: 10px; padding: 4px 11px; border: 0; border-radius: 7px; background: var(--blue-50); color: var(--blue); font-family: inherit; font-size: 11.5px; font-weight: 700; cursor: pointer; transition: background 0.18s ease, color 0.18s ease; }
        .imp-card input[type=file]:hover::file-selector-button { background: var(--blue); color: #fff; }
        .imp-card select:focus, .imp-card input[type=month]:focus, .imp-card input[type=file]:focus { border-color: var(--blue); box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.15); }
        .imp-hint { margin-left: auto; display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--ink-500); background: rgba(238, 245, 255, 0.85); padding: 6px 12px; border-radius: 999px; border: 1px solid var(--blue-100); }

        /* 2. Executive KPI Cards Grid (3D Tilt + Live Progress Meters) */
        .summary-bar { position: relative; z-index: 20; display: grid; grid-template-columns: 1.25fr 1.1fr 0.85fr; gap: 16px; margin-bottom: 18px; perspective: 1200px; }
        .kpi { display: flex; flex-direction: column; justify-content: space-between; gap: 14px; padding: 20px 22px; background: var(--glass-strong); backdrop-filter: blur(20px) saturate(150%); -webkit-backdrop-filter: blur(20px) saturate(150%); border: 1px solid rgba(255, 255, 255, 0.92); border-radius: 22px; box-shadow: var(--shadow-card), inset 0 1px 0 #ffffff; transform: perspective(1100px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateZ(0); transform-style: preserve-3d; transition: transform 0.34s var(--ease-out-expo), box-shadow 0.34s var(--ease-silk), border-color 0.3s ease; }
        .summary-bar > .kpi:nth-child(1) { animation: fxCardRise 0.58s 0.06s var(--ease-out-expo) backwards; }
        .summary-bar > .kpi:nth-child(2) { animation: fxCardRise 0.58s 0.14s var(--ease-out-expo) backwards; }
        .summary-bar > .kpi:nth-child(3) { animation: fxCardRise 0.58s 0.22s var(--ease-out-expo) backwards; }
        .kpi:hover { transform: perspective(1100px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateY(-5px); border-color: rgba(59, 130, 246, 0.38); box-shadow: var(--shadow-hover); }

        .kpi-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
        .kpi-head-left { display: flex; align-items: center; gap: 14px; min-width: 0; }

        .kpi.main { background: linear-gradient(135deg, #061230 0%, #0d245e 48%, #163b91 100%); border: 1px solid rgba(147, 197, 253, 0.24); color: #fff; overflow: hidden; box-shadow: 0 24px 48px -20px rgba(6, 18, 48, 0.82), inset 0 1px 0 rgba(255, 255, 255, 0.18); }
        .kpi.main::before { content: ""; position: absolute; width: 270px; height: 270px; right: -75px; top: -95px; border-radius: 50%; background: radial-gradient(circle, rgba(16, 185, 129, 0.34) 0%, rgba(6, 182, 212, 0.16) 48%, transparent 72%); pointer-events: none; animation: fxKpiOrb 9s ease-in-out infinite alternate; }
        .kpi.main::after { background: radial-gradient(390px circle at var(--mx) var(--my), rgba(110, 231, 183, 0.17), transparent 62%); }
        .kpi.main > .card-border-glow { background: radial-gradient(290px circle at var(--mx) var(--my), rgba(110, 231, 183, 0.72), rgba(56, 189, 248, 0.32) 45%, transparent 72%); }
        .kpi.main:hover { border-color: rgba(110, 231, 183, 0.45); box-shadow: 0 32px 58px -18px rgba(6, 18, 48, 0.88), 0 0 0 1px rgba(110, 231, 183, 0.26); }

        .kpi-icon { display: grid; place-items: center; flex-shrink: 0; width: 50px; height: 50px; border-radius: 15px; background: linear-gradient(145deg, #ebf3ff 0%, #dbeafe 100%); border: 1px solid rgba(59, 130, 246, 0.2); color: var(--blue); font-size: 19px; box-shadow: 0 10px 20px -10px rgba(37, 99, 235, 0.5), inset 0 1px 0 #ffffff; transition: transform 0.38s var(--ease-spring), box-shadow 0.3s ease; }
        .kpi:hover .kpi-icon { transform: scale(1.1) rotate(-6deg); box-shadow: 0 14px 24px -8px rgba(37, 99, 235, 0.58); }
        .kpi.main .kpi-icon { background: linear-gradient(145deg, rgba(16, 185, 129, 0.22), rgba(6, 182, 212, 0.14)); border: 1px solid rgba(110, 231, 183, 0.36); color: #6ee7b7; box-shadow: 0 0 28px -4px rgba(16, 185, 129, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.18); }

        .kpi-label { display: block; font-family: 'JetBrains Mono', monospace; font-size: 10.5px; font-weight: 700; letter-spacing: 0.65px; text-transform: uppercase; color: var(--ink-500); margin-bottom: 4px; }
        .kpi-value { display: block; font-size: clamp(24px, 2.05vw, 30px); font-weight: 800; letter-spacing: -0.85px; font-variant-numeric: tabular-nums; white-space: nowrap; line-height: 1.12; transform-origin: left center; color: var(--ink-950); }
        .kpi.main .kpi-value { color: #ffffff; }
        .kpi.main .kpi-label { color: #93c5fd; }

        .kpi-pill { display: inline-flex; align-items: center; gap: 5px; padding: 4.5px 10px; border-radius: 999px; font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; white-space: nowrap; flex-shrink: 0; transition: transform 0.25s var(--ease-spring); }
        .kpi:hover .kpi-pill { transform: scale(1.04); }
        .kpi-pill.gain { background: rgba(16, 185, 129, 0.18); border: 1px solid rgba(110, 231, 183, 0.38); color: #6ee7b7; }
        .kpi-pill.share { background: var(--blue-50); border: 1px solid var(--blue-100); color: var(--blue); }

        .kpi-meter-wrap { display: flex; flex-direction: column; gap: 7px; }
        .kpi-meter-track { position: relative; width: 100%; height: 6px; border-radius: 999px; background: rgba(148, 163, 184, 0.22); overflow: hidden; }
        .kpi.main .kpi-meter-track { background: rgba(255, 255, 255, 0.13); }
        .kpi-meter-fill { height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--blue) 0%, var(--cyan) 100%); transition: width 0.55s var(--ease-out-expo); position: relative; }
        .kpi.main .kpi-meter-fill { background: linear-gradient(90deg, #34d399 0%, #38bdf8 100%); box-shadow: 0 0 12px rgba(52, 211, 153, 0.65); }
        .kpi-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12px; font-weight: 600; color: var(--ink-500); }
        .kpi-foot b { font-family: 'JetBrains Mono', monospace; font-weight: 700; color: var(--ink-700); }
        .kpi.main .kpi-foot { color: #cbd5f5; }
        .kpi.main .kpi-foot b { color: #ffffff; }
        .kpi-saved-inline { color: #6ee7b7; font-family: 'JetBrains Mono', monospace; font-weight: 700; }

        .s-actions.kpi { overflow: visible; z-index: 25; }
        .actions-file-head { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .actions-file-icon { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 13px; flex-shrink: 0; background: linear-gradient(145deg, #ecfdf5 0%, #d1fae5 100%); border: 1px solid rgba(16, 185, 129, 0.28); color: var(--green); font-size: 18px; box-shadow: 0 8px 16px -8px rgba(5, 150, 105, 0.35); transition: transform 0.35s var(--ease-spring); }
        .s-actions.kpi:hover .actions-file-icon { transform: scale(1.08) rotate(5deg); }
        .actions-file-meta { min-width: 0; flex: 1; }
        .actions-file-name { display: block; font-size: 13px; font-weight: 800; color: var(--ink-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .actions-btns-row { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; padding-top: 4px; border-top: 1px dashed var(--line); }
        .actions-btns-row > details.exp { flex: 1 1 120px; }
        .actions-btns-row > details.exp > summary.btn { width: 100%; height: 36px; }
        .s-actions form { margin: 0; }

        /* Dropdowns (Export / Colonnes / Gérer) */
        .exp { position: relative; }
        .exp summary { list-style: none; }
        .exp summary::-webkit-details-marker { display: none; }
        .exp summary .fa-chevron-down { transition: transform 0.26s var(--ease-spring); }
        .exp[open] summary .fa-chevron-down { transform: rotate(180deg); }
        .exp-menu { position: absolute; right: 0; top: calc(100% + 9px); z-index: 350; min-width: 272px; max-height: 62vh; overflow-y: auto; padding: 8px; background: var(--glass-elevated); backdrop-filter: blur(24px) saturate(160%); -webkit-backdrop-filter: blur(24px) saturate(160%); border: 1px solid rgba(255, 255, 255, 0.96); border-radius: 17px; box-shadow: var(--shadow-pop); }
        .exp-menu.left { left: 0; right: auto; }
        .exp[open] .exp-menu { animation: fxPopIn 0.25s var(--ease-out-expo) backwards; transform-origin: top center; }
        .exp-menu a, .exp-menu button.exp-item { display: block; width: 100%; text-align: left; border: 0; background: transparent; padding: 9.5px 12px; border-radius: 11px; color: var(--ink-900); text-decoration: none; font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; transition: background 0.18s ease, color 0.18s ease, transform 0.2s var(--ease-out-expo); }
        .exp-menu a:hover, .exp-menu button.exp-item:hover { background: var(--blue-50); color: var(--blue); transform: translateX(4px); }
        .exp-menu a i, .exp-menu button.exp-item i { width: 20px; color: var(--blue); transition: transform 0.22s var(--ease-spring); }
        .exp-menu a:hover i, .exp-menu button.exp-item:hover i { transform: scale(1.15); }
        .exp-menu button.exp-item.danger i { color: var(--rose); }
        .exp-menu button.exp-item.danger:hover { background: var(--rose-soft); color: var(--rose); }
        .exp-menu small { display: block; margin: 2px 0 0 20px; color: var(--ink-400); font-size: 11px; font-weight: 500; }
        .col-section-lbl { display: block; padding: 5px 12px 3px; font-size: 10.5px; font-weight: 800; letter-spacing: 0.6px; text-transform: uppercase; color: var(--ink-400); }
        .col-item { display: flex; align-items: center; gap: 9px; padding: 7.5px 11px; border-radius: 10px; font-size: 12.5px; font-weight: 600; color: var(--ink-700); cursor: pointer; transition: background 0.16s ease, transform 0.16s ease; }
        .col-item:hover { background: var(--blue-50); color: var(--ink-950); transform: translateX(2px); }
        .col-item input { width: 15px; height: 15px; accent-color: var(--blue); flex-shrink: 0; cursor: pointer; }
        .col-sep { height: 1px; background: var(--line); margin: 6px 6px; }

        /* 3. Main Unified Workspace Panel */
        .main-panel { position: relative; z-index: 10; background: var(--glass-strong); backdrop-filter: blur(20px) saturate(150%); -webkit-backdrop-filter: blur(20px) saturate(150%); border: 1px solid rgba(255, 255, 255, 0.94); border-radius: 24px; box-shadow: var(--shadow-card), inset 0 1px 0 #ffffff; animation: fxCardRise 0.64s 0.24s var(--ease-out-expo) backwards; }
        .main-panel > .panel-tabs { display: grid; grid-template-columns: repeat(auto-fit, minmax(195px, 1fr)); gap: 10px; padding: 16px 20px; background: linear-gradient(180deg, rgba(238, 244, 255, 0.78) 0%, rgba(255, 255, 255, 0.42) 100%); border-bottom: 1px solid var(--line); border-radius: 24px 24px 0 0; }
        .panel-tabs .file-tab { display: flex; align-items: center; justify-content: space-between; gap: 10px; min-height: 48px; padding: 9px 15px; border: 1px solid rgba(195, 210, 235, 0.88); border-radius: 14px; background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%); color: var(--ink-700); text-decoration: none; font-size: 13px; font-weight: 700; box-shadow: 0 4px 12px -8px rgba(7, 22, 59, 0.18), inset 0 1px 0 #ffffff; }
        .panel-tabs .file-tab-title { display: inline-flex; align-items: center; gap: 8px; min-width: 0; overflow: hidden; text-overflow: ellipsis; }
        .panel-tabs .file-tab-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; background: var(--ink-300); transition: transform 0.25s var(--ease-spring), background 0.2s ease, box-shadow 0.2s ease; }
        .panel-tabs .file-tab:hover { border-color: var(--blue-vivid); background: linear-gradient(180deg, #ffffff 0%, var(--blue-50) 100%); color: var(--navy); box-shadow: 0 14px 26px -14px rgba(37, 99, 235, 0.45), 0 0 0 3px rgba(37, 99, 235, 0.07); }
        .panel-tabs .file-tab:hover .file-tab-dot { background: var(--blue-vivid); transform: scale(1.25); }
        .panel-tabs .file-tab.active { border-color: rgba(147, 197, 253, 0.35); background: linear-gradient(135deg, var(--navy) 0%, var(--navy-2) 56%, var(--blue) 100%); color: #fff; box-shadow: 0 16px 30px -12px rgba(29, 78, 216, 0.78), inset 0 1px 0 rgba(255, 255, 255, 0.24); }
        .panel-tabs .file-tab.active .file-tab-dot { background: #34d399; box-shadow: 0 0 10px #34d399; transform: scale(1.2); }
        .panel-tabs .file-tab.active:hover { color: #fff; filter: brightness(1.06); }
        .panel-tabs .file-tab .badge { padding: 3px 9px; border-radius: 999px; background: var(--surface-muted); border: 1px solid rgba(195, 210, 235, 0.7); color: var(--ink-500); font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 800; flex-shrink: 0; transition: transform 0.28s var(--ease-spring), background 0.2s ease, color 0.2s ease; }
        .panel-tabs .file-tab:hover .badge { transform: scale(1.08); background: var(--blue-100); color: var(--blue); }
        .panel-tabs .file-tab.active .badge { background: rgba(255, 255, 255, 0.16); border-color: rgba(255, 255, 255, 0.22); color: #fde68a; }

        /* Export comments strip */
        .more { border-bottom: 1px solid var(--line); }
        .more > summary { display: flex; align-items: center; gap: 8px; padding: 10px 20px; font-size: 12px; font-weight: 700; color: var(--blue); cursor: pointer; list-style: none; transition: background 0.18s ease, padding-left 0.2s var(--ease-out-expo); }
        .more > summary::-webkit-details-marker { display: none; }
        .more > summary::before { content: ""; width: 12px; height: 12px; flex-shrink: 0; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m9 18 6-6-6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: center; transition: transform 0.24s var(--ease-spring); }
        .more[open] > summary::before { transform: rotate(90deg); }
        .more > summary:hover { background: rgba(238, 245, 255, 0.65); padding-left: 23px; }
        .exp-strip { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin: 0 20px 13px; padding: 12px 16px; background: linear-gradient(135deg, #f3f8ff, #edf4ff); border: 1px solid var(--blue-100); border-radius: 14px; animation: fxSlideDown 0.28s var(--ease-out-expo); }
        .exp-strip strong { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; color: var(--navy); }
        .exp-strip strong i { color: var(--blue); }
        .exp-strip input[type=file] { height: 34px; padding: 3px 9px; border: 1px solid var(--line-strong); border-radius: 9px; background: var(--white); color: var(--ink-700); font-family: inherit; font-size: 12px; font-weight: 600; }
        .exp-strip .info { font-size: 12px; font-weight: 500; color: var(--ink-500); }
        .exp-strip .info b { color: var(--green); font-family: 'JetBrains Mono', monospace; font-weight: 700; }

        /* Command Search Toolbar */
        .panel-toolbar { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; padding: 14px 20px; background: rgba(255, 255, 255, 0.52); }
        .s-input-wrap { position: relative; flex: 1 1 250px; max-width: 450px; min-width: 215px; }
        .s-input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 13px; color: var(--ink-400); pointer-events: none; transition: color 0.2s ease, transform 0.25s var(--ease-spring); }
        .s-input-wrap:focus-within i { color: var(--blue); transform: translateY(-50%) scale(1.15); }
        .s-kbd { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); padding: 2px 7px; border-radius: 6px; background: var(--white); border: 1px solid var(--line-strong); color: var(--ink-400); font-family: 'JetBrains Mono', monospace; font-size: 10.5px; font-weight: 700; pointer-events: none; box-shadow: 0 1px 2px rgba(7, 22, 59, 0.06); transition: opacity 0.18s ease, transform 0.18s ease; }
        .s-input-wrap:focus-within .s-kbd { opacity: 0; transform: translateY(-50%) scale(0.85); }
        .s-input { width: 100%; height: 38px; padding: 0 36px 0 38px; border-radius: 12px; border: 1px solid var(--line-strong); background: var(--surface-soft); color: var(--ink-900); font-family: inherit; font-size: 12.5px; font-weight: 600; outline: none; box-shadow: inset 0 1px 2px rgba(7, 22, 59, 0.03); transition: border-color 0.22s ease, box-shadow 0.22s ease, background 0.22s ease; }
        .s-input::placeholder { color: var(--ink-400); font-weight: 500; }
        .s-input:hover { border-color: #a3bae0; background: var(--white); }
        .s-input:focus { border-color: var(--blue); background: var(--white); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13), 0 6px 16px -10px rgba(37, 99, 235, 0.35); }

        .s-select { appearance: none; -webkit-appearance: none; height: 38px; padding: 0 32px 0 13px; border-radius: 12px; border: 1px solid var(--line-strong); background-color: var(--surface-soft); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%234c6085' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 11px center; color: var(--ink-700); font-family: inherit; font-size: 12.5px; font-weight: 700; outline: none; cursor: pointer; transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease; }
        .s-select:hover { border-color: #a3bae0; background-color: var(--white); }
        .s-select:focus { border-color: var(--blue); background-color: var(--white); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13); }

        #bulkToggle[aria-expanded="true"] { border-color: var(--purple-line); background: var(--purple-soft); color: var(--purple); box-shadow: 0 8px 18px -10px rgba(124, 58, 237, 0.45); }

        .panel-toolbar .tbl-save-actions { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-left: auto; }
        .save-status { font-size: 12px; font-weight: 700; color: var(--ink-500); white-space: nowrap; }
        .save-status.ok { color: var(--green); padding: 4px 10px; border-radius: 999px; background: var(--green-soft); border: 1px solid var(--green-line); animation: fxPopShort 0.3s var(--ease-spring); }
        .save-status.err { color: var(--rose); padding: 4px 10px; border-radius: 999px; background: var(--rose-soft); border: 1px solid var(--rose-line); }

        .btn-save-top { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 38px; padding: 0 17px; border-radius: 12px; border: 1px solid var(--line-strong); background: #f1f5f9; color: var(--ink-400); font-family: inherit; font-size: 12.5px; font-weight: 800; cursor: not-allowed; white-space: nowrap; }
        .btn-save-top:disabled { display: none; }
        .btn-save-top.dirty { display: inline-flex; border: 1px solid rgba(255, 255, 255, 0.22); background: linear-gradient(135deg, #047857 0%, #059669 52%, #10b981 100%); color: #fff; cursor: pointer; box-shadow: 0 12px 26px -8px rgba(5, 150, 105, 0.85), inset 0 1px 0 rgba(255, 255, 255, 0.25); animation: fxSaveIn 0.36s var(--ease-spring), fxSavePulse 2.2s 0.4s ease-in-out infinite; }
        .save-badge { display: inline-grid; place-items: center; min-width: 22px; height: 22px; padding: 0 6.5px; border-radius: 999px; background: rgba(255, 255, 255, 0.24); color: #fef3c7; font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 800; }

        /* Active filter chips */
        .chips { display: none; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0 20px 12px; padding: 10px 14px; background: linear-gradient(135deg, rgba(238, 245, 255, 0.94), rgba(224, 242, 254, 0.68)); border: 1px solid var(--blue-100); border-radius: 14px; font-size: 12px; font-weight: 700; color: var(--navy); animation: fxSlideDown 0.28s var(--ease-out-expo); }
        .chips.show { display: flex; }
        .chip { display: inline-flex; align-items: center; gap: 7px; padding: 4px 11px; border-radius: 999px; background: var(--white); border: 1px solid rgba(59, 130, 246, 0.26); color: var(--ink-700); font-weight: 600; box-shadow: 0 3px 8px -4px rgba(37, 99, 235, 0.35); animation: fxPopShort 0.28s var(--ease-spring); transition: transform 0.18s var(--ease-spring), border-color 0.18s ease; }
        .chip:hover { transform: translateY(-1px); border-color: var(--blue-vivid); }
        .chip button { display: inline-grid; place-items: center; width: 17px; height: 17px; border-radius: 50%; border: 0; background: var(--rose-soft); cursor: pointer; color: var(--rose); font-size: 10px; font-weight: 800; padding: 0; transition: transform 0.2s var(--ease-spring), background 0.16s ease, color 0.16s ease; }
        .chip button:hover { transform: scale(1.2) rotate(90deg); background: var(--rose); color: #fff; }

        /* Bulk comment command bar */
        .bulk-bar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin: 0 20px 14px; padding: 13px 17px; background: linear-gradient(135deg, rgba(244, 241, 255, 0.96) 0%, rgba(238, 245, 255, 0.96) 55%, rgba(236, 254, 255, 0.95) 100%); border: 1.5px solid var(--purple-line); border-radius: 16px; box-shadow: 0 16px 32px -20px rgba(91, 33, 182, 0.45), inset 0 1px 0 #ffffff; animation: fxSlideDown 0.32s var(--ease-out-expo); }
        .bulk-title { display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 800; color: var(--navy); white-space: nowrap; }
        .bulk-title i { color: var(--purple-vivid); animation: fxSparkleSpin 3.5s ease-in-out infinite; }
        .bulk-count { display: inline-flex; align-items: center; padding: 3.5px 11px; border-radius: 999px; background: var(--white); border: 1px solid #c7d2fe; color: var(--purple); font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 800; white-space: nowrap; box-shadow: var(--shadow-xs); }
        .bulk-bar select, .bulk-bar input[type=text] { height: 36px; padding: 0 12px; border: 1px solid var(--line-strong); border-radius: 11px; background: var(--white); color: var(--ink-900); font-family: inherit; font-size: 12.5px; font-weight: 600; outline: none; box-shadow: var(--shadow-xs); transition: border-color 0.2s ease, box-shadow 0.2s ease; }
        .bulk-bar input[type=text] { flex: 1 1 240px; min-width: 195px; font-weight: 500; }
        .bulk-bar select:hover, .bulk-bar input[type=text]:hover { border-color: var(--purple-line); }
        .bulk-bar select:focus, .bulk-bar input[type=text]:focus { border-color: var(--purple-vivid); box-shadow: 0 0 0 3.5px rgba(124, 58, 237, 0.14); }
        .bulk-clear-lbl { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; color: var(--ink-500); cursor: pointer; user-select: none; white-space: nowrap; padding: 4px 8px; border-radius: 8px; transition: background 0.16s ease, color 0.16s ease; }
        .bulk-clear-lbl:hover { background: rgba(124, 58, 237, 0.08); color: var(--purple); }
        .bulk-clear-lbl input { accent-color: var(--purple-vivid); width: 14px; height: 14px; cursor: pointer; }

        /* 4. Architectural Data Table & Tactile Grid Choreography */
        .tbl-card { position: relative; border-top: 1px solid var(--line); overflow: auto; max-height: 67vh; background: var(--white); transition: opacity 0.24s ease, filter 0.24s ease; }
        .tbl-card.no-pag { border-radius: 0 0 24px 24px; }
        .tbl-card.is-loading { opacity: 0.42; filter: blur(1.5px); pointer-events: none; }
        .tbl-card::-webkit-scrollbar { width: 9px; height: 9px; }
        .tbl-card::-webkit-scrollbar-track { background: #f1f5fc; }
        .tbl-card::-webkit-scrollbar-corner { background: #f1f5fc; }
        .tbl-card::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #b8c8e6, #9ab1db); border: 2px solid #f1f5fc; border-radius: 999px; }
        .tbl-card::-webkit-scrollbar-thumb:hover { background: #7193ce; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; font-variant-numeric: tabular-nums; }

        thead th { position: sticky; top: 0; z-index: 20; padding: 12px 13px; background: rgba(244, 248, 255, 0.94); backdrop-filter: blur(14px) saturate(140%); -webkit-backdrop-filter: blur(14px) saturate(140%); color: var(--ink-700); font-size: 10.5px; font-weight: 800; letter-spacing: 0.55px; text-transform: uppercase; text-align: left; white-space: nowrap; border-bottom: 1.5px solid var(--line-strong); border-right: 1px solid rgba(222, 231, 246, 0.85); box-shadow: inset 0 1px 0 #ffffff; transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.22s ease; }
        .tbl-card.is-scrolled-y thead th { box-shadow: inset 0 1px 0 #ffffff, 0 8px 18px -10px rgba(7, 22, 59, 0.18); }
        thead th:last-child { border-right: 0; }
        thead th:hover, thead th.col-hover { background: rgba(232, 241, 255, 0.97); color: var(--navy); }

        thead th.col-idx { left: 0; z-index: 30; width: 54px; min-width: 54px; text-align: center; background: rgba(241, 246, 255, 0.97); border-right: 1px solid var(--line-strong); }
        thead th.col-idx.has-chk { width: 82px; min-width: 82px; }
        .tbl-card.is-scrolled-x thead th.col-idx { box-shadow: 6px 0 14px -6px rgba(7, 22, 59, 0.16), inset 0 1px 0 #ffffff; }

        .idx-chk-wrap { display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
        .idx-chk-wrap input[type=checkbox] { appearance: none; -webkit-appearance: none; width: 16px; height: 16px; margin: 0; border: 1.5px solid #b5c6e3; border-radius: 5px; background: var(--white); cursor: pointer; position: relative; flex-shrink: 0; transition: background 0.18s ease, border-color 0.18s ease, transform 0.2s var(--ease-spring), box-shadow 0.18s ease; }
        .idx-chk-wrap input[type=checkbox]:hover { border-color: var(--purple-vivid); box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12); transform: scale(1.06); }
        .idx-chk-wrap input[type=checkbox]:checked, .idx-chk-wrap input[type=checkbox]:indeterminate { background: linear-gradient(135deg, var(--purple) 0%, var(--purple-vivid) 100%); border-color: transparent; box-shadow: 0 4px 10px -3px rgba(124, 58, 237, 0.6); }
        .idx-chk-wrap input[type=checkbox]:checked::after { content: ""; position: absolute; left: 4.5px; top: 1.5px; width: 4.5px; height: 8.5px; border: solid #ffffff; border-width: 0 2px 2px 0; transform: rotate(45deg); }
        .idx-chk-wrap input[type=checkbox]:indeterminate::after { content: ""; position: absolute; left: 3px; top: 6px; width: 8px; height: 2px; border-radius: 2px; background: #ffffff; }

        thead th.th-cm { min-width: 330px; }
        thead th.th-eps { min-width: 184px; }
        thead th.hl-green { background: rgba(232, 251, 243, 0.95); color: var(--green); border-bottom-color: var(--green-line); box-shadow: inset 0 3px 0 #10b981; }
        thead th.hl-green:hover, thead th.hl-green.col-hover { background: rgba(214, 247, 233, 0.98); }
        thead th.hl-blue { background: rgba(235, 245, 255, 0.95); color: var(--blue); border-bottom-color: #93c5fd; box-shadow: inset 0 3px 0 #3b82f6; }
        thead th.hl-blue:hover, thead th.hl-blue.col-hover { background: rgba(219, 236, 255, 0.98); }
        thead th.hl-amber { background: rgba(255, 249, 229, 0.95); color: var(--amber); border-bottom-color: var(--amber-line); box-shadow: inset 0 3px 0 #f59e0b; }
        thead th.hl-amber:hover, thead th.hl-amber.col-hover { background: rgba(254, 242, 204, 0.98); }
        thead th.hl-purple { background: rgba(243, 238, 255, 0.95); color: var(--purple); border-bottom-color: var(--purple-line); box-shadow: inset 0 3px 0 #8b5cf6; }
        thead th.hl-purple:hover, thead th.hl-purple.col-hover { background: rgba(234, 226, 255, 0.98); }

        thead th.movable { cursor: grab; user-select: none; }
        thead th.dragging { opacity: 0.45; cursor: grabbing; transform: scale(0.98); }
        thead th.drop-l { box-shadow: inset 4px 0 0 var(--blue-vivid), inset 0 3px 0 rgba(59, 130, 246, 0.35); }
        thead th.drop-r { box-shadow: inset -4px 0 0 var(--blue-vivid), inset 0 3px 0 rgba(59, 130, 246, 0.35); }

        .th-inner { display: flex; align-items: center; gap: 6px; }
        .th-grip { font-size: 9.5px; color: var(--ink-400); opacity: 0.55; flex-shrink: 0; transition: color 0.16s ease, transform 0.2s var(--ease-spring); }
        thead th:hover .th-grip { color: var(--blue); transform: scale(1.12); }
        .th-t { flex: 1; min-width: 0; }
        .th-actions { display: inline-flex; align-items: center; gap: 4px; flex-shrink: 0; }
        .th-btn { display: inline-grid; place-items: center; width: 22px; height: 22px; padding: 0; border: 1px solid rgba(188, 203, 230, 0.95); border-radius: 7px; background: rgba(255, 255, 255, 0.96); color: var(--ink-500); cursor: pointer; font-size: 9.5px; box-shadow: 0 1px 3px rgba(7, 22, 59, 0.05); }
        .th-btn:hover { background: var(--blue-50); color: var(--blue); border-color: var(--blue-vivid); transform: translateY(-1px) scale(1.06); }
        .th-f.on { background: linear-gradient(135deg, var(--blue), #0284c7); border-color: transparent; color: #fff; box-shadow: 0 5px 12px -3px rgba(37, 99, 235, 0.8); }
        .th-h { opacity: 0.72; }
        .th-h:hover { opacity: 1; background: var(--rose-soft); color: var(--rose); border-color: var(--rose-line); }

        @media (hover: hover) {
            .th-grip, .th-actions { visibility: hidden; opacity: 0; transform: translateX(3px); transition: opacity 0.18s ease, transform 0.2s var(--ease-out-expo); }
            thead th:hover .th-grip, thead th:hover .th-actions, thead th:focus-within .th-actions { visibility: visible; opacity: 1; transform: translateX(0); }
            thead th:has(.th-f.on) .th-actions { visibility: visible; opacity: 1; transform: translateX(0); }
        }

        tbody tr.fx-row-enter { animation: fxRowIn 0.38s var(--ease-out-expo) backwards; animation-delay: calc(var(--row-i, 0) * 16ms); }
        tbody td { padding: 10.5px 13px; border-bottom: 1px solid #ebf0f8; border-right: 1px solid rgba(235, 240, 248, 0.65); font-size: 12.5px; font-weight: 500; color: var(--ink-900); white-space: nowrap; max-width: 300px; overflow: hidden; text-overflow: ellipsis; background: var(--white); vertical-align: middle; transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.18s ease; }
        tbody td:last-child { border-right: 0; }
        tbody tr:nth-child(even) td { background: #f9fbff; }

        tbody tr.is-conflict td { background: #fff1f3; }
        tbody tr.is-hist-dup td { background: #fffbeb; }

        tbody tr:hover td { background: #edf4ff; }
        tbody tr:focus-within td { background: #e6f0ff; }
        tbody tr:hover td.num-row, tbody tr:focus-within td.num-row { box-shadow: inset 4px 0 0 var(--blue-vivid); color: var(--blue); font-weight: 800; background: #e3eeff; }

        tbody tr.is-selected td { background: #f2eeff; }
        tbody tr.is-selected:hover td { background: #e9e2ff; }
        tbody tr.is-selected td.num-row { box-shadow: inset 4px 0 0 var(--purple-vivid); color: var(--purple); font-weight: 800; background: #ece5ff; }

        tbody tr.is-dirty td { background: #fffbeb !important; }
        tbody tr.is-dirty:hover td { background: #fef5d4 !important; }
        tbody tr.is-dirty td.num-row { box-shadow: inset 4px 0 0 #f59e0b; color: var(--amber); font-weight: 800; background: #fef3c7 !important; }
        tbody tr.is-dirty td.num-row::after { content: ""; position: absolute; top: 7px; right: 7px; width: 6px; height: 6px; border-radius: 50%; background: #f59e0b; box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); animation: fxAmberPulse 1.8s ease-out infinite; }

        td.num-row { position: sticky; left: 0; z-index: 10; width: 54px; min-width: 54px; max-width: 54px; text-align: center; font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; color: var(--ink-400); border-right: 1px solid var(--line); transition: box-shadow 0.18s ease, color 0.18s ease, background-color 0.16s ease; }
        td.num-row.has-chk { width: 82px; min-width: 82px; max-width: 82px; padding: 8px 7px; }
        .tbl-card.is-scrolled-x td.num-row { box-shadow: 6px 0 14px -6px rgba(7, 22, 59, 0.12); }
        .tbl-card.is-scrolled-x tbody tr:hover td.num-row, .tbl-card.is-scrolled-x tbody tr:focus-within td.num-row { box-shadow: inset 4px 0 0 var(--blue-vivid), 6px 0 14px -6px rgba(7, 22, 59, 0.16); }
        .tbl-card.is-scrolled-x tbody tr.is-selected td.num-row { box-shadow: inset 4px 0 0 var(--purple-vivid), 6px 0 14px -6px rgba(7, 22, 59, 0.16); }
        .tbl-card.is-scrolled-x tbody tr.is-dirty td.num-row { box-shadow: inset 4px 0 0 #f59e0b, 6px 0 14px -6px rgba(7, 22, 59, 0.16); }

        td.kyn-c { font-family: 'JetBrains Mono', monospace; font-size: 11.5px; font-weight: 800; color: var(--purple); letter-spacing: -0.02em; }
        td.kyn-c:not(:empty) { background: #faf8ff; }
        tbody tr:hover td.kyn-c:not(:empty) { background: #ede7ff; }
        td.cm-exp { min-width: 155px; max-width: 300px; color: var(--ink-700); background: #f5f9ff; font-weight: 600; }
        tbody tr:hover td.cm-exp { background: #e1edff; }
        td.num-main { font-family: 'JetBrains Mono', monospace; font-size: 12.5px; font-weight: 700; color: var(--green); background: #f4fcf8; text-align: right; }
        tbody tr:hover td.num-main { background: #dff8ec; }
        td.num-final { font-family: 'JetBrains Mono', monospace; font-size: 12.5px; font-weight: 700; color: var(--amber); background: #fffdf2; text-align: right; }
        tbody tr:hover td.num-final { background: #fef4cb; }
        td.num-fin { font-family: 'JetBrains Mono', monospace; font-size: 12.5px; font-weight: 800; color: #065f46; background: #ebfdf4; text-align: right; }
        tbody tr:hover td.num-fin { background: #cbf8e2; }
        td.num-part { font-family: 'JetBrains Mono', monospace; font-weight: 700; color: var(--blue); background: #f5f9ff; text-align: right; }
        tbody tr:hover td.num-part { background: #e0edff; }
        td.q { color: #94a3b8; text-align: center; font-weight: 700; }

        td.cm-cell { min-width: 356px; max-width: none; overflow: visible; padding: 6px 10px; }
        td.eps-cell { min-width: 184px; max-width: none; overflow: visible; padding: 6px 10px; background: #faf8ff; }
        tbody tr:hover td.eps-cell { background: #eee8ff; }

        .eps-inp { width: 100%; min-width: 158px; height: 32px; padding: 0 10px; border: 1px solid var(--purple-line); border-radius: 9.5px; background: var(--white); color: var(--ink-900); font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 700; outline: none; box-shadow: inset 0 1px 2px rgba(7, 22, 59, 0.03); transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease; }
        tbody tr:hover .eps-inp:not([readonly]) { border-color: #a78bfa; }
        .eps-inp:focus { border-color: var(--purple-vivid); box-shadow: 0 0 0 3.5px rgba(124, 58, 237, 0.16); }
        .eps-inp[readonly] { background: #f3f6fb; border-color: var(--line-strong); color: var(--ink-500); cursor: default; }

        .cm { display: flex; align-items: center; gap: 7px; width: 100%; min-width: 332px; }
        .cm select, .etat-sel { appearance: none; -webkit-appearance: none; height: 32px; padding: 0 26px 0 10px; border: 1px solid var(--line-strong); border-radius: 999px; background-color: var(--white); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%234c6085' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 9px center; color: var(--ink-700); font-family: inherit; font-size: 11.5px; font-weight: 800; letter-spacing: 0.01em; outline: none; cursor: pointer; box-shadow: 0 1px 2px rgba(7, 22, 59, 0.04); transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease, transform 0.18s var(--ease-spring); }
        .cm select { flex-shrink: 0; width: 122px; }
        .cm select:hover:not(:disabled), .etat-sel:hover:not(:disabled) { border-color: var(--blue-vivid); transform: translateY(-0.5px); }
        .cm input { flex: 1; min-width: 172px; height: 32px; padding: 0 11px; border: 1px solid var(--line-strong); border-radius: 9.5px; background: var(--white); color: var(--ink-900); font-family: inherit; font-size: 12px; font-weight: 500; outline: none; box-shadow: inset 0 1px 2px rgba(7, 22, 59, 0.03); transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease; }
        tbody tr:hover .cm input:not([readonly]) { border-color: #9cb6e5; }
        .cm select:focus, .cm input:focus { border-color: var(--blue); box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.15); }
        .cm select:disabled, .cm input[readonly] { background-color: #f3f6fb; color: var(--ink-500); cursor: default; }

        .cm select.st-valide { background-color: #e6faf1; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23047857' stroke-width='2.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); border-color: #34d399; color: var(--green); box-shadow: 0 3px 10px -5px rgba(5, 150, 105, 0.5); }
        .cm select.st-contestable { background-color: #ffeef1; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23be123c' stroke-width='2.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); border-color: #fb7185; color: var(--rose); box-shadow: 0 3px 10px -5px rgba(225, 29, 72, 0.45); }

        .cm-state { width: 20px; height: 20px; display: inline-grid; place-items: center; border-radius: 50%; flex-shrink: 0; font-size: 11px; opacity: 0; transition: opacity 0.2s ease, transform 0.25s var(--ease-spring), background 0.2s ease; }
        .cm-state.saving { opacity: 1; color: var(--blue); background: var(--blue-50); }
        .cm-state.saved { opacity: 1; color: var(--green); background: var(--green-soft); transform: scale(1.15); }
        .cm-state.error { opacity: 1; color: var(--rose); background: var(--rose-soft); }

        td.etat-cell { min-width: 134px; overflow: visible; padding: 6px 10px; }
        .etat-sel { width: 100%; }
        .etat-sel:focus { border-color: var(--purple-vivid); box-shadow: 0 0 0 3.5px rgba(124, 58, 237, 0.15); }
        .etat-sel:disabled { background-color: #f3f6fb; color: var(--ink-400); cursor: default; }
        .etat-sel.et-accepte { background-color: #e6faf1; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23047857' stroke-width='2.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); border-color: #34d399; color: var(--green); box-shadow: 0 3px 10px -5px rgba(5, 150, 105, 0.5); }
        .etat-sel.et-refuse { background-color: #ffeef1; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23be123c' stroke-width='2.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); border-color: #fb7185; color: var(--rose); box-shadow: 0 3px 10px -5px rgba(225, 29, 72, 0.45); }

        .fx-cell-tip { position: fixed; z-index: 4200; max-width: 380px; padding: 8px 12px; border-radius: 11px; background: rgba(7, 22, 59, 0.94); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, 0.14); color: #f8fafc; font-size: 12px; font-weight: 600; line-height: 1.45; word-break: break-word; pointer-events: none; opacity: 0; transform: translateY(4px) scale(0.97); transition: opacity 0.16s ease, transform 0.18s var(--ease-out-expo); box-shadow: 0 18px 36px -10px rgba(7, 22, 59, 0.55); }
        .fx-cell-tip.show { opacity: 1; transform: translateY(0) scale(1); }

        /* Column filter popover */
        #fpop { position: fixed; z-index: 3000; display: none; width: 326px; max-width: calc(100vw - 16px); padding: 15px; background: var(--glass-elevated); backdrop-filter: blur(24px) saturate(160%); -webkit-backdrop-filter: blur(24px) saturate(160%); border: 1px solid rgba(255, 255, 255, 0.96); border-radius: 19px; box-shadow: var(--shadow-pop); animation: fxPopIn 0.24s var(--ease-out-expo) backwards; transform-origin: top left; }
        #fpop h4 { margin: 0 0 10px; display: flex; align-items: center; gap: 7px; font-size: 11.5px; font-weight: 800; color: var(--navy); text-transform: uppercase; letter-spacing: 0.55px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #fpop h4::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--blue-vivid); flex-shrink: 0; }
        #fpop input[type=text] { width: 100%; height: 35px; padding: 0 12px; margin-bottom: 8px; border: 1px solid var(--line-strong); border-radius: 10px; background: var(--surface-soft); color: var(--ink-900); font-family: inherit; font-size: 12.5px; font-weight: 600; outline: none; transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease; }
        #fpop input[type=text]:focus { border-color: var(--blue); background: var(--white); box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.13); }
        #fpop .fl { max-height: 224px; overflow-y: auto; padding: 5px; margin: 4px 0 8px; border: 1px solid var(--line); border-radius: 12px; background: rgba(248, 251, 255, 0.85); }
        #fpop .fl::-webkit-scrollbar { width: 6px; }
        #fpop .fl::-webkit-scrollbar-thumb { background: #c2d1ea; border-radius: 999px; }
        #fpop .fl label { display: flex; align-items: center; gap: 8px; padding: 6px 9px; border-radius: 8px; font-size: 12px; font-weight: 600; color: var(--ink-700); cursor: pointer; transition: background 0.14s ease, transform 0.14s ease; }
        #fpop .fl label:hover { background: var(--blue-50); color: var(--navy); transform: translateX(2px); }
        #fpop .fl label.hide { display: none; }
        #fpop .fl input { width: 14.5px; height: 14.5px; accent-color: var(--blue); flex-shrink: 0; cursor: pointer; }
        #fpop .fl .v { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #fpop .fl .n { padding: 1.5px 7px; border-radius: 999px; background: var(--white); border: 1px solid var(--line); color: var(--ink-500); font-family: 'JetBrains Mono', monospace; font-size: 10.5px; font-weight: 700; }
        #fpop .f-note { min-height: 14px; margin-bottom: 6px; font-size: 11px; font-weight: 600; color: var(--ink-400); }
        #fpop .fa { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 4px; border-top: 1px solid var(--line); }
        #fpop .lk { margin-right: 11px; font-size: 11.5px; font-weight: 800; color: var(--blue); cursor: pointer; transition: color 0.15s ease; }
        #fpop .lk:hover { color: var(--navy-2); text-decoration: underline; }
        .f-msg { padding: 12px; font-size: 12px; font-weight: 600; color: var(--ink-400); text-align: center; }
        .f-msg.err { color: var(--rose); }

        /* Pagination Footer */
        .pag-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 14px 20px; border-top: 1px solid var(--line); background: linear-gradient(180deg, rgba(247, 250, 255, 0.88), rgba(240, 246, 255, 0.94)); border-radius: 0 0 24px 24px; }
        .pag-info { display: inline-flex; align-items: center; gap: 5px; flex-wrap: wrap; font-size: 12.5px; font-weight: 600; color: var(--ink-500); }
        .pag-info b { padding: 1.5px 7px; border-radius: 6px; background: var(--white); border: 1px solid var(--line); color: var(--navy); font-family: 'JetBrains Mono', monospace; font-size: 11.5px; font-weight: 800; }
        .pag-links { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .pg-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 35px; height: 35px; padding: 0 11px; border-radius: 10.5px; border: 1px solid var(--line-strong); background: var(--white); color: var(--ink-700); text-decoration: none; font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 700; box-shadow: var(--shadow-xs); }
        .pg-btn:hover { border-color: var(--blue-vivid); color: var(--blue); background: var(--blue-50); box-shadow: 0 8px 16px -8px rgba(37, 99, 235, 0.45); }
        .pg-btn.active { background: linear-gradient(135deg, var(--navy-2), var(--blue) 60%, #0284c7); border-color: transparent; color: #fff; box-shadow: 0 10px 20px -8px rgba(37, 99, 235, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.22); }
        .pg-btn.disabled { opacity: 0.38; pointer-events: none; box-shadow: none; }

        /* Empty state */
        .empty-state { padding: 68px 22px; text-align: center; color: var(--ink-500); }
        .empty-card { background: var(--glass-strong); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1.5px dashed var(--line-strong); border-radius: 24px; box-shadow: var(--shadow-card); animation: fxCardRise 0.56s var(--ease-out-expo) backwards; }
        .empty-state i { font-size: 40px; color: var(--blue-vivid); margin-bottom: 14px; display: inline-grid; place-items: center; width: 76px; height: 76px; border-radius: 22px; background: linear-gradient(145deg, #eef5ff, #dbeafe); border: 1px solid rgba(59, 130, 246, 0.22); box-shadow: 0 16px 32px -14px rgba(37, 99, 235, 0.35); animation: fxFloatIcon 3.4s ease-in-out infinite; }
        .empty-state h3 { margin: 0 0 7px; font-size: 18px; font-weight: 800; color: var(--navy); letter-spacing: -0.3px; }
        .empty-state p { margin: 0 auto 18px; font-size: 13.5px; max-width: 460px; line-height: 1.5; }

        /* 5. Interactive Physics (Ripple, Shine, Sparkles, Toasts) */
        .btn, .period-btn, .file-tab, .m-pill, .pg-btn, .btn-save-top, .th-btn { position: relative; overflow: hidden; -webkit-tap-highlight-color: transparent; transition: transform 0.22s var(--ease-spring), box-shadow 0.25s var(--ease-silk), background 0.22s ease, background-position 0.32s ease, border-color 0.2s ease, color 0.18s ease, filter 0.18s ease; }
        .btn:hover:not(:disabled), .period-btn:hover, .file-tab:hover, .m-pill:hover, .pg-btn:hover:not(.disabled), .btn-save-top.dirty:hover { transform: translateY(-2px); }
        .btn:active:not(:disabled), .period-btn:active, .file-tab:active, .m-pill:active, .pg-btn:active:not(.disabled), .btn-save-top.dirty:active, .th-btn:active { transform: scale(0.96) !important; }

        .btn-green::before, .btn-navy::before, .period-btn::before, .file-tab.active::before, .btn-save-top.dirty::before, .pg-btn.active::before { content: ""; position: absolute; top: -15%; left: -140%; width: 65%; height: 130%; background: linear-gradient(110deg, transparent 0%, rgba(255, 255, 255, 0.42) 50%, transparent 100%); transform: skewX(-22deg); pointer-events: none; }
        .btn-green:hover::before, .btn-navy:hover::before, .period-btn:hover::before, .file-tab.active:hover::before, .btn-save-top.dirty:hover::before, .pg-btn.active:hover::before { animation: fxShine 0.72s var(--ease-out-expo); }

        .fx-ripple { position: absolute; border-radius: 50%; transform: translate(-50%, -50%) scale(0); pointer-events: none; z-index: 5; animation: fxRipple 0.64s var(--ease-out-expo) forwards; background: radial-gradient(circle, rgba(255, 255, 255, 0.88) 0%, rgba(125, 211, 252, 0.5) 45%, transparent 72%); }
        .btn-white .fx-ripple, .btn-soft .fx-ripple, .file-tab:not(.active) .fx-ripple, .m-pill:not(.active) .fx-ripple, .pg-btn:not(.active) .fx-ripple, .th-btn .fx-ripple { background: radial-gradient(circle, rgba(37, 99, 235, 0.45) 0%, rgba(96, 165, 250, 0.22) 48%, transparent 74%); }
        .btn-danger .fx-ripple { background: radial-gradient(circle, rgba(244, 63, 94, 0.58) 0%, rgba(251, 113, 133, 0.28) 48%, transparent 74%); }
        .btn-green .fx-ripple, .btn-save-top.dirty .fx-ripple { background: radial-gradient(circle, rgba(255, 255, 255, 0.92) 0%, rgba(110, 231, 183, 0.58) 46%, transparent 74%); }

        .fx-glow-hit { animation: fxGlowBlue 0.55s var(--ease-out-expo); }
        .btn-green.fx-glow-hit, .btn-save-top.dirty.fx-glow-hit { animation: fxGlowGreen 0.6s var(--ease-out-expo); }
        .btn-danger.fx-glow-hit { animation: fxGlowRose 0.55s var(--ease-out-expo); }

        .cm-st.fx-st-pop, .etat-sel.fx-st-pop, .save-badge.fx-st-pop { animation: fxPopShort 0.32s var(--ease-spring); }
        tbody tr td.mf.fx-mf-flash, tbody tr.is-dirty td.mf.fx-mf-flash { animation: fxMfFlash 0.72s var(--ease-out-expo); }
        tbody tr.fx-row-saved td { animation: fxRowSaved 1.1s ease; }
        .kpi-value.fx-val-pop { animation: fxValPop 0.5s var(--ease-spring); }
        .kpi.fx-kpi-flash { animation: fxKpiFlash 0.95s ease; }

        .fx-spark { position: fixed; width: 8px; height: 8px; border-radius: 50%; pointer-events: none; z-index: 4500; animation: fxSparkFly 0.8s var(--ease-out-expo) forwards; }

        .fx-toast-wrap { position: fixed; right: 22px; bottom: 22px; z-index: 4000; display: flex; flex-direction: column; gap: 10px; pointer-events: none; }
        .fx-toast { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 11px; padding: 13px 18px 16px; border-radius: 16px; background: rgba(7, 22, 59, 0.93); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); color: #fff; font-size: 13px; font-weight: 700; box-shadow: 0 24px 48px -12px rgba(7, 22, 59, 0.58), 0 0 0 1px rgba(255, 255, 255, 0.14); animation: fxToastIn 0.4s var(--ease-spring) forwards; }
        .fx-toast::after { content: ""; position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; background: rgba(255, 255, 255, 0.58); transform-origin: left center; animation: fxToastBar 3.1s linear forwards; }
        .fx-toast.ok { background: linear-gradient(135deg, rgba(6, 95, 70, 0.96), rgba(5, 150, 105, 0.95)); box-shadow: 0 22px 44px -10px rgba(5, 150, 105, 0.62), 0 0 22px rgba(52, 211, 153, 0.32); }
        .fx-toast.err { background: linear-gradient(135deg, rgba(159, 18, 57, 0.96), rgba(225, 29, 72, 0.95)); box-shadow: 0 22px 44px -10px rgba(225, 29, 72, 0.58), 0 0 22px rgba(251, 113, 133, 0.32); }
        .fx-toast.hide { animation: fxToastOut 0.28s ease forwards; }

        /* Keyframes */
        @keyframes fxOrbA { 0% { transform: translate3d(0, 0, 0) scale(1); } 100% { transform: translate3d(6vw, 4vh, 0) scale(1.12); } }
        @keyframes fxOrbB { 0% { transform: translate3d(0, 0, 0) scale(1); } 100% { transform: translate3d(-6vw, -5vh, 0) scale(1.14); } }
        @keyframes fxLaser { 0% { background-position: -100% 0; } 100% { background-position: 200% 0; } }
        @keyframes fxBeam { 0% { background-position: 0% 50%; } 100% { background-position: 240% 50%; } }
        @keyframes fxDotPulse { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.72); } 70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        @keyframes fxAmberPulse { 0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.75); } 70% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); } 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); } }
        @keyframes fxHeroIn { from { opacity: 0; transform: translateY(-16px) scale(0.985); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes fxCardRise { from { opacity: 0; transform: translateY(20px) scale(0.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes fxRowIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fxKpiOrb { 0% { transform: translate3d(0, 0, 0) scale(1); } 100% { transform: translate3d(-24px, 18px, 0) scale(1.18); } }
        @keyframes fxFloatIcon { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-7px); } }
        @keyframes fxSparkleSpin { 0%, 100% { transform: rotate(0deg) scale(1); } 50% { transform: rotate(14deg) scale(1.16); } }
        @keyframes fxSlideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fxPopIn { from { opacity: 0; transform: translateY(-8px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes fxShine { 0% { left: -140%; } 100% { left: 175%; } }
        @keyframes fxRipple { 0% { transform: translate(-50%, -50%) scale(0); opacity: 0.95; } 100% { transform: translate(-50%, -50%) scale(2.9); opacity: 0; } }
        @keyframes fxGlowBlue { 0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.72), 0 0 24px rgba(96, 165, 250, 0.72); filter: brightness(1.12); } 100% { box-shadow: 0 0 0 13px rgba(59, 130, 246, 0), 0 0 0 rgba(96, 165, 250, 0); filter: brightness(1); } }
        @keyframes fxGlowGreen { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.8), 0 0 26px rgba(52, 211, 153, 0.85); filter: brightness(1.16); } 100% { box-shadow: 0 0 0 15px rgba(16, 185, 129, 0), 0 0 0 rgba(52, 211, 153, 0); filter: brightness(1); } }
        @keyframes fxGlowRose { 0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.72), 0 0 22px rgba(251, 113, 133, 0.72); filter: brightness(1.12); } 100% { box-shadow: 0 0 0 13px rgba(244, 63, 94, 0), 0 0 0 rgba(251, 113, 133, 0); filter: brightness(1); } }
        @keyframes fxSaveIn { from { opacity: 0; transform: scale(0.82); } to { opacity: 1; transform: scale(1); } }
        @keyframes fxSavePulse { 0%, 100% { box-shadow: 0 10px 22px -10px rgba(4, 120, 87, 0.85), 0 0 0 0 rgba(16, 185, 129, 0.5); } 50% { box-shadow: 0 14px 28px -8px rgba(4, 120, 87, 0.95), 0 0 0 8px rgba(16, 185, 129, 0); } }
        @keyframes fxPopShort { 0% { transform: scale(0.92); } 55% { transform: scale(1.08); } 100% { transform: scale(1); } }
        @keyframes fxMfFlash { 0% { background-color: #fde68a; color: #92400e; transform: scale(1.04); } 100% { background-color: #ebfdf4; transform: scale(1); } }
        @keyframes fxRowSaved { 0% { background-color: #6ee7b7; } 45% { background-color: #d1fae5; } 100% { background-color: transparent; } }
        @keyframes fxValPop { 0% { transform: scale(1); } 45% { transform: scale(1.08); color: #34d399; } 100% { transform: scale(1); } }
        @keyframes fxKpiFlash { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65), 0 24px 46px -16px rgba(5, 150, 105, 0.55); border-color: #34d399; } 100% { box-shadow: var(--shadow-card); } }
        @keyframes fxSparkFly { 0% { opacity: 1; transform: translate(0, 0) scale(1); } 100% { opacity: 0; transform: translate(var(--dx), var(--dy)) scale(0.15); } }
        @keyframes fxToastIn { from { opacity: 0; transform: translateX(30px) scale(0.92); } to { opacity: 1; transform: translateX(0) scale(1); } }
        @keyframes fxToastOut { from { opacity: 1; transform: translateX(0) scale(1); } to { opacity: 0; transform: translateX(26px) scale(0.95); } }
        @keyframes fxToastBar { from { transform: scaleX(1); } to { transform: scaleX(0); } }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }
        @media (max-width: 1080px) {
            .summary-bar { grid-template-columns: 1fr 1fr; }
            .s-actions.kpi { grid-column: 1 / -1; }
        }
        @media (max-width: 740px) {
            .summary-bar { grid-template-columns: 1fr; }
            .wrap { padding: 12px 12px 48px; }
            .hero-card { padding: 15px 16px; }
            .hero-emblem { width: 42px; height: 42px; font-size: 17px; }
            .tool-sep, .s-kbd { display: none; }
            .imp-hint { margin-left: 0; width: 100%; justify-content: center; }
            .period-pop { left: 0; right: auto; }
            .panel-tabs, .panel-toolbar, .pag-bar { padding-left: 14px; padding-right: 14px; }
            .bulk-bar, .chips, .exp-strip { margin-left: 14px; margin-right: 14px; }
            .panel-toolbar .tbl-save-actions { width: 100%; justify-content: flex-end; }
            .fx-toast-wrap { left: 12px; right: 12px; bottom: 14px; }
            .fx-toast { width: 100%; justify-content: center; }
        }
    </style>
    @include('partials.favicon')
</head>
<body>
<div class="top-loader" id="topLoader" aria-hidden="true"></div>
<div class="bg-aura" aria-hidden="true"></div>
<div class="bg-grain" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'penalites', 'tbMax' => 1560])

@php
    $fmt = static fn ($v) => number_format((float) $v, 2, ',', ' ');
    $selMm = $selectedMois !== '' ? substr($selectedMois, 5, 2) : '';
    $otherEntreprise = $entreprise === 'kyntus' ? 'tisseo' : 'kyntus';
    $otherLabel = $otherEntreprise === 'tisseo' ? 'TISSEO' : 'KYNTUS';
    $commentColLabel = $commentColLabel ?? ('Commentaire ' . $entrepriseLabel);
    $montantCoLabel = $montantCoLabel ?? ('Montant ' . $entrepriseLabel);
    $perPage = (int) ($perPage ?? 5000);
    $activeFlt = $activeFlt ?? [];
    $activeSel = $activeSel ?? [];
    $checkCoupureConflicts = $checkCoupureConflicts ?? [];
    $historicalDuplicates = $historicalDuplicates ?? [];
    $hasFilters = ($q !== '' || $st !== '' || !empty($activeFlt) || !empty($activeSel));
    $curSheetTotal = $totals['sheets'][$sheetKey] ?? ['n' => 0, 'net' => 0.0, 'brut' => 0.0];

    $totNetVal = (float) ($totals['net'] ?? 0.0);
    $totBrutVal = (float) ($totals['brut'] ?? 0.0);
    $totSavedVal = max(0.0, $totBrutVal - $totNetVal);
    $totPayPct = $totBrutVal > 0.004 ? min(100.0, max(0.0, ($totNetVal / $totBrutVal) * 100.0)) : 0.0;
    $totSavedPct = $totBrutVal > 0.004 ? min(100.0, max(0.0, ($totSavedVal / $totBrutVal) * 100.0)) : 0.0;

    $catNetNum = (float) ($curSheetTotal['net'] ?? 0.0);
    $catBrutNum = (float) ($curSheetTotal['brut'] ?? 0.0);
    $catSharePct = $totNetVal > 0.004 ? min(100.0, max(0.0, ($catNetNum / $totNetVal) * 100.0)) : 0.0;

    // Détection des feuilles : colonne EPS (Malfaçons OI) & commentaire en masse (les 5 feuilles éditables)
    $sheetNorm = strtolower(\Illuminate\Support\Str::ascii((string) $sheetKey . ' ' . (string) ($spec['label'] ?? '')));
    $isMalfacon = ($sheetKey === 'malfacons') || str_contains($sheetNorm, 'malfacon');
    $isCheckVoisinage = ($sheetKey === 'check') || str_contains($sheetNorm, 'voisinage');
    $showEpsCol = $isMalfacon && !empty($spec['editable']);
    $showBulkBar = !empty($spec['editable']) && !empty($isAdmin);
    $bulkTargetText = ($isCheckVoisinage && $entreprise !== 'tisseo') ? 'EPS' : 'lignes';
    $bulkTargetUnit = ($isCheckVoisinage && $entreprise !== 'tisseo') ? 'EPS' : 'ligne(s)';

    $switchParams = array_filter([
        'entreprise' => $otherEntreprise,
        'mois'       => $selectedMois !== '' ? $selectedMois : null,
        'sheet'      => $sheetKey,
    ]);
    $resetSheetUrl = route('penalites.index', array_filter([
        'entreprise' => $entreprise,
        'mois'       => $selectedMois !== '' ? $selectedMois : null,
        'sheet'      => $sheetKey,
    ]));
@endphp

<main class="wrap">
    @if(session('success'))
        <div class="alert alert-ok" role="status">
            <span class="alert-body"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span>
            <button type="button" class="alert-close" aria-label="Fermer" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-err" role="alert">
            <span class="alert-body"><i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}</span>
            <button type="button" class="alert-close" aria-label="Fermer" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    {{-- Alerte 1 : Même EPS/LOR avec pénalité != 0 dans Check-voisinage ET Coupures clients --}}
    @if(!empty($checkCoupureConflicts))
        <div class="alert alert-err" role="alert" style="flex-direction:column; align-items:stretch;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                <span class="alert-body">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>
                        <strong>Alerte double pénalité ({{ count($checkCoupureConflicts) }}) :</strong>
                        Même {{ $entreprise === 'tisseo' ? 'LOR' : 'EPS' }} facturé (&gt; 0 €) à la fois dans
                        <strong>Check-voisinage</strong> et <strong>Coupures clients</strong> pour {{ $selectedMoisLabel }}.
                    </span>
                </span>
                <button type="button" class="alert-close" aria-label="Fermer" onclick="this.closest('.alert').remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="alert-dup-list">
                @foreach(array_slice($checkCoupureConflicts, 0, 15, true) as $refKey => $amts)
                    <span class="dup-pill conflict">
                        {{ $refKey }} (Check: {{ $fmt($amts['check']) }} € · Coupures: {{ $fmt($amts['coupures']) }} €)
                    </span>
                @endforeach
                @if(count($checkCoupureConflicts) > 15)
                    <span class="dup-pill conflict">+{{ count($checkCoupureConflicts) - 15 }} autre(s)</span>
                @endif
            </div>
        </div>
    @endif

    {{-- Alerte 2 : Doublons détectés dans les mois précédents pour la feuille active --}}
    @if(!empty($historicalDuplicates))
        <div class="alert alert-warn" role="alert">
            <span class="alert-body">
                <i class="fa-solid fa-clone"></i>
                <span>
                    <strong>Doublons historiques ({{ count($historicalDuplicates) }}) :</strong>
                    {{ count($historicalDuplicates) }} référence(s) de la feuille <strong>{{ $spec['label'] }}</strong>
                    existent déjà dans des mois précédents de cette même feuille.
                </span>
            </span>
            <button type="button" class="alert-close" aria-label="Fermer" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <!-- 1. Carte En-tête Commandes -->
    <header class="hero-card spotlight-card">
        <span class="card-border-glow" aria-hidden="true"></span>
        <div class="hero-left">
            <span class="hero-emblem" aria-hidden="true">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </span>
            <div class="hero-heading-group">
                <div class="hero-title-row">
                    <span class="co-pill">{{ $entrepriseLabel }}</span>
                    <h1>Pénalités <span class="hero-period-tag">{{ $selectedMoisLabel ?: 'Aucun mois' }}</span></h1>
                </div>
                <p class="hero-sub">Pilotage, contestation et consolidation financière des pénalités mensuelles</p>
            </div>
        </div>

        <div class="tools">
            <a class="btn btn-soft js-nav-loader" href="{{ route('penalites.index', $switchParams) }}" title="Passer à {{ $otherLabel }}">
                <i class="fa-solid fa-right-left"></i> Passer à {{ $otherLabel }}
            </a>

            <a class="btn btn-soft js-nav-loader" href="{{ route('penalites.annual', ['entreprise' => $entreprise, 'annee' => now()->year]) }}" title="Ouvrir le suivi annuel">
                <i class="fa-regular fa-calendar-days"></i> Suivi annuel
            </a>

            @if($months || $isAdmin)
                <span class="tool-sep" aria-hidden="true"></span>
            @endif

            @if($months)
                <div class="period-wrap" id="periodWrap">
                    <button type="button" class="period-btn" id="periodBtn" aria-expanded="false" aria-controls="periodPop" title="Changer de mois">
                        <i class="fa-regular fa-calendar"></i>
                        <span>M{{ $selMm }}</span>
                        <i class="fa-solid fa-chevron-down chev"></i>
                    </button>
                    <div class="period-pop" id="periodPop">
                        <div class="period-pop-head">
                            <span>Sélectionner une période</span>
                            <span>{{ count($months) }} mois</span>
                        </div>
                        @foreach($months as $m)
                            @php [$yy, $mm] = explode('-', $m); @endphp
                            <a class="m-pill js-nav-loader {{ $m === $selectedMois ? 'active' : '' }}"
                               href="{{ route('penalites.index', ['entreprise' => $entreprise, 'mois' => $m, 'sheet' => $sheetKey]) }}">
                                M{{ $mm }} · {{ $yy }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($isAdmin)
                <button type="button" class="btn btn-green" id="openImp">
                    <i class="fa-solid fa-file-arrow-up"></i> Importer
                </button>
            @endif
        </div>
    </header>

    @if($isAdmin)
        <form class="imp-card {{ $errors->any() ? 'show' : '' }}" id="impCard" method="POST" action="{{ route('penalites.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="entreprise" value="{{ $entreprise }}">
            <span class="imp-label"><i class="fa-solid fa-file-import"></i> Fichier Excel (.xlsx)</span>
            <input type="file" name="file" accept=".xlsx" required>
            <label class="imp-label">
                Mois (auto si vide) :
                <input type="month" name="mois" value="{{ old('mois', $selectedMois) }}">
            </label>
            <label class="imp-label">
                Cible :
                <select name="target_sheet" id="impTargetSheet" aria-label="Feuille à importer ou remplacer">
                    <option value="">Tout le fichier (toutes les feuilles)</option>
                    @foreach($sheets as $k => $s)
                        <option value="{{ $k }}" @selected(old('target_sheet') === $k)>
                            Uniquement : {{ $s['label'] }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn-navy" type="submit"><i class="fa-solid fa-upload"></i> Importer</button>
            <span class="imp-hint" id="impHint">Réimporter un mois ou une seule feuille conserve les commentaires déjà saisis.</span>
        </form>
    @endif

    @if(!$batch)
        <section class="empty-state empty-card">
            <i class="fa-regular fa-folder-open"></i>
            <h3>Aucune pénalité importée</h3>
            <p>Importez le fichier Excel de pénalités {{ $entrepriseLabel }} du mois pour démarrer le suivi.</p>
        </section>
    @else
        <!-- 2. Cartes KPI Exécutives (3D Tilt + Jauges dynamiques) -->
        <section class="summary-bar" aria-label="Synthèse mensuelle">
            <div class="kpi main spotlight-card tilt-card" id="kpiTotalCard">
                <span class="card-border-glow" aria-hidden="true"></span>
                <div class="kpi-top">
                    <div class="kpi-head-left">
                        <span class="kpi-icon" aria-hidden="true"><i class="fa-solid fa-euro-sign"></i></span>
                        <div>
                            <span class="kpi-label">Total à payer · {{ $selectedMoisLabel }}</span>
                            <span class="kpi-value main" id="kpiTotalValWrap"><span data-total="net" data-countup="{{ $totNetVal }}">{{ $fmt($totNetVal) }}</span> €</span>
                        </div>
                    </div>
                    <span class="kpi-pill gain" id="kpiSavedPill" title="Gain sur contestations acceptées / en cours">
                        <i class="fa-solid fa-arrow-trend-down"></i>
                        <span id="kpiSavedPct">-{{ number_format($totSavedPct, 1, ',', ' ') }}%</span>
                    </span>
                </div>
                <div class="kpi-meter-wrap">
                    <div class="kpi-meter-track" aria-hidden="true">
                        <div class="kpi-meter-fill" id="kpiNetProgress" style="width: {{ number_format($totPayPct, 2, '.', '') }}%;"></div>
                    </div>
                    <div class="kpi-foot">
                        <span>Brut : <b><span data-total="brut" data-countup="{{ $totBrutVal }}">{{ $fmt($totBrutVal) }}</span> €</b></span>
                        <span class="kpi-saved-inline">Économisé : <span id="kpiSavedVal">{{ $fmt($totSavedVal) }}</span> €</span>
                    </div>
                </div>
            </div>

            <div class="kpi spotlight-card tilt-card" id="kpiCatCard">
                <span class="card-border-glow" aria-hidden="true"></span>
                <div class="kpi-top">
                    <div class="kpi-head-left">
                        <span class="kpi-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                        <div>
                            <span class="kpi-label">{{ $spec['label'] }}</span>
                            <span class="kpi-value" id="kpiCatValWrap"><span id="catNetVal" data-countup="{{ $catNetNum }}">{{ $fmt($catNetNum) }}</span> €</span>
                        </div>
                    </div>
                    <span class="kpi-pill share" title="Part de cette feuille dans le total net">
                        <span id="catSharePct">{{ number_format($catSharePct, 1, ',', ' ') }}</span>% du net
                    </span>
                </div>
                <div class="kpi-meter-wrap">
                    <div class="kpi-meter-track" aria-hidden="true">
                        <div class="kpi-meter-fill" id="catShareBar" style="width: {{ number_format($catSharePct, 2, '.', '') }}%;"></div>
                    </div>
                    <div class="kpi-foot">
                        <span><b><span id="catLinesVal">{{ $curSheetTotal['n'] }}</span></b> ligne(s)</span>
                        <span>Brut feuille : <b><span id="catBrutVal">{{ $fmt($catBrutNum) }}</span> €</b></span>
                    </div>
                </div>
                <input type="hidden" id="catMetricSelect" value="{{ $sheetKey }}">
            </div>

            <div class="s-actions kpi spotlight-card" title="{{ $batch->original_filename ?: 'Pénalités' }}">
                <span class="card-border-glow" aria-hidden="true"></span>
                <div class="actions-file-head">
                    <span class="actions-file-icon" aria-hidden="true">
                        <i class="fa-solid fa-file-excel"></i>
                    </span>
                    <div class="actions-file-meta">
                        <span class="kpi-label">Lot actif &amp; exports</span>
                        <span class="actions-file-name">{{ $batch->original_filename ?: ('Pénalités ' . $selectedMoisLabel) }}</span>
                    </div>
                </div>

                <div class="actions-btns-row">
                    <details class="exp">
                        <summary class="btn btn-white btn-sm">
                            <i class="fa-solid fa-download"></i> Exporter <i class="fa-solid fa-chevron-down" style="font-size:9px;"></i>
                        </summary>
                        <div class="exp-menu left">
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
                        <details class="exp">
                            <summary class="btn btn-white btn-sm">
                                <i class="fa-solid fa-gear"></i> Gérer <i class="fa-solid fa-chevron-down" style="font-size:9px;"></i>
                            </summary>
                            <div class="exp-menu">
                                <button type="button" class="exp-item" id="openImpSheet">
                                    <i class="fa-solid fa-arrows-rotate"></i> Remplacer cette feuille
                                    <small>{{ $spec['label'] }}</small>
                                </button>
                                <div class="col-sep"></div>
                                <span class="col-section-lbl">Zone de suppression</span>
                                <form method="POST"
                                      action="{{ route('penalites.destroy', ['batch' => $batch->id, 'entreprise' => $entreprise]) }}"
                                      onsubmit="return confirm('Supprimer uniquement la feuille « {{ addslashes($spec['label']) }} » ? Les autres feuilles du mois seront conservées.');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                                    <input type="hidden" name="sheet" value="{{ $sheetKey }}">
                                    <button class="exp-item danger" type="submit">
                                        <i class="fa-regular fa-file-excel"></i> Cette feuille seulement
                                        <small>{{ $spec['label'] }} uniquement</small>
                                    </button>
                                </form>

                                <div class="col-sep"></div>

                                <form method="POST"
                                      action="{{ route('penalites.destroy', ['batch' => $batch->id, 'entreprise' => $entreprise]) }}"
                                      onsubmit="return confirm('Supprimer toutes les pénalités de ce mois ?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                                    <button class="exp-item danger" type="submit">
                                        <i class="fa-solid fa-trash-can"></i> Tout le mois
                                        <small>{{ $selectedMoisLabel }} ({{ count($sheets) }} feuilles)</small>
                                    </button>
                                </form>
                            </div>
                        </details>
                    @endif
                </div>
            </div>
        </section>

        <!-- 3. Panneau principal unifié (Onglets + Recherche + Tableau) -->
        <section class="main-panel">
            <nav class="panel-tabs" aria-label="Catégories de pénalités">
                @foreach($sheets as $k => $s)
                    <a class="file-tab js-nav-loader {{ $k === $sheetKey ? 'active' : '' }}"
                       href="{{ route('penalites.index', ['entreprise' => $entreprise, 'mois' => $selectedMois, 'sheet' => $k]) }}">
                        <span class="file-tab-title">
                            <span class="file-tab-dot" aria-hidden="true"></span>
                            <span>{{ $s['label'] }}</span>
                        </span>
                        <span class="badge">{{ $totals['sheets'][$k]['n'] }}</span>
                    </a>
                @endforeach
            </nav>

            @if(!empty($spec['export_cols']) && $isAdmin)
                <details class="more">
                    <summary>Etat &amp; code clôture (importer un export)</summary>
                    <form class="exp-strip" method="POST" action="{{ route('penalites.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="import_type" value="check_comments">
                        <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                        <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                        <strong><i class="fa-solid fa-list-check"></i> Etat &amp; code clôture depuis un export</strong>
                        <input type="file" name="file" accept=".xlsx" required>
                        <button class="btn btn-navy btn-sm" type="submit">
                            <i class="fa-solid fa-file-import"></i>
                            {{ ($batch->export_file ?? null) ? "Remplacer l'export" : "Importer l'export" }}
                        </button>
                        <span class="info">
                            @if($batch->export_file ?? null)
                                Dernier export : <b>{{ $batch->export_file }}</b> · <b>{{ $batch->export_count }}</b> ligne(s) liée(s)
                                @if(!empty($batch->export_at))
                                    · {{ \Illuminate\Support\Carbon::parse($batch->export_at)->format('d/m/Y H:i') }}
                                @endif
                            @else
                                Lié par <b>ID RDV</b> ({{ $entreprise === 'tisseo' ? 'LOR...' : 'EPS...' }}) à « Intervention number ».
                            @endif
                        </span>
                    </form>
                </details>
            @elseif(!empty($spec['export_cols']) && ($batch->export_file ?? null))
                <div class="exp-strip" style="margin-top:12px;">
                    <span class="info">
                        Dernier export (etat / code clôture) : <b>{{ $batch->export_file }}</b> · <b>{{ $batch->export_count }}</b> ligne(s) liée(s)
                    </span>
                </div>
            @endif

            <form class="panel-toolbar" method="GET" action="{{ route('penalites.index') }}">
                <input type="hidden" name="entreprise" value="{{ $entreprise }}">
                <input type="hidden" name="mois" value="{{ $selectedMois }}">
                <input type="hidden" name="sheet" value="{{ $sheetKey }}">
                @foreach($activeFlt as $fCol => $fVal)
                    <input type="hidden" name="flt[{{ $fCol }}]" value="{{ $fVal }}">
                @endforeach
                @foreach($activeSel as $sCol => $sVals)
                    @foreach($sVals as $sVal)
                        <input type="hidden" name="sel[{{ $sCol }}][]" value="{{ $sVal }}">
                    @endforeach
                @endforeach

                <div class="s-input-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input class="s-input" id="globalSearchInp" type="text" name="q" value="{{ $q }}" placeholder="Rechercher dans {{ $spec['label'] }} ({{ $entreprise === 'tisseo' ? 'LOR' : 'EPS' }}, technicien, département…)">
                    <span class="s-kbd" aria-hidden="true">/</span>
                </div>

                @if($spec['editable'])
                    <select class="s-select" name="st" aria-label="Filtrer par statut" onchange="this.form.requestSubmit()">
                        <option value="">Tous les statuts</option>
                        <option value="none" @selected($st === 'none')>Sans commentaire</option>
                        <option value="valide" @selected($st === 'valide')>Validé</option>
                        <option value="contestable" @selected($st === 'contestable')>Contestable</option>
                    </select>
                @endif

                <button class="btn btn-navy" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i> Filtrer
                </button>

                <details class="exp" id="colsDd">
                    <summary class="btn btn-white">
                        <i class="fa-solid fa-table-columns"></i> Colonnes
                    </summary>
                    <div class="exp-menu" id="colMenu"></div>
                </details>

                <button class="btn btn-white" type="button" id="resetOrder" style="display:none;" title="Restaurer l'ordre et les colonnes d'origine">
                    <i class="fa-solid fa-rotate-left"></i> Réinitialiser colonnes
                </button>

                @if($hasFilters)
                    <a class="btn btn-white" href="{{ $resetSheetUrl }}">
                        <i class="fa-solid fa-xmark"></i> Réinitialiser
                    </a>
                @endif

                @if($rows && $rows->count())
                    @if($showBulkBar)
                        <button type="button" class="btn btn-white btn-sm" id="bulkToggle" aria-controls="bulkBar" aria-expanded="false">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Commentaire en masse
                        </button>
                    @endif

                    @if(!empty($spec['editable']) && $isAdmin)
                        <div class="tbl-save-actions">
                            <span class="save-status" id="saveStatus" aria-live="polite"></span>
                            <button type="button" class="btn btn-white btn-sm" id="cancelAllBtn" hidden>
                                <i class="fa-solid fa-rotate-left"></i> Annuler
                            </button>
                            <button type="button" class="btn-save-top" id="saveAllBtn" disabled title="Enregistrer toutes les modifications de cette feuille en une seule requête">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span class="save-label">Enregistrer</span>
                                <span class="save-badge" id="saveAllCount" hidden>0</span>
                            </button>
                        </div>
                    @endif
                @endif
            </form>

            @if($rows && $rows->count())
                <div class="chips" id="chipBar"></div>

                @if($showBulkBar)
                    <!-- Barre d'application de commentaire en masse (les 5 feuilles) -->
                    <div class="bulk-bar" id="bulkBar" hidden aria-label="Appliquer un commentaire à plusieurs {{ $bulkTargetText }}">
                        <span class="bulk-title">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Commentaire en masse
                        </span>
                        <span class="bulk-count" id="bulkCountBadge">Toutes les {{ $rows->count() }} affichées</span>

                        <select id="bulkStatut" aria-label="Statut à appliquer">
                            <option value="__keep__">Statut : ne pas changer</option>
                            <option value="valide">Validé</option>
                            <option value="contestable">Contestable</option>
                            <option value="__clear__">— (effacer le statut)</option>
                        </select>

                        <select id="bulkEtat" aria-label="Etat final à appliquer">
                            <option value="__keep__">Etat final : ne pas changer</option>
                            <option value="accepte">Accepté</option>
                            <option value="refuse">Refusé</option>
                            <option value="__clear__">— (en attente)</option>
                        </select>

                        <input type="text" id="bulkNote" placeholder="Commentaire à appliquer aux {{ $bulkTargetText }} filtrées / cochées…" aria-label="Commentaire en masse">

                        <label class="bulk-clear-lbl" title="Cocher uniquement si vous voulez vider les commentaires existants quand le champ est vide">
                            <input type="checkbox" id="bulkClearNote"> Vider si vide
                        </label>

                        <button type="button" class="btn btn-navy btn-sm" id="bulkApplyBtn">
                            <i class="fa-solid fa-check-double"></i> <span id="bulkApplyLbl">Appliquer ({{ $rows->count() }})</span>
                        </button>

                        <button type="button" class="btn btn-green btn-sm" id="bulkApplySaveBtn">
                            <i class="fa-solid fa-floppy-disk"></i> Appliquer &amp; Enregistrer
                        </button>
                    </div>
                @endif

                @php
                    $allCols = [];
                    foreach ($spec['cols'] as $c) {
                        $allCols[] = $c[0];
                        if ($c[0] === $spec['ref']) {
                            $allCols[] = 'KYN';
                        }
                    }
                    foreach (array_keys($spec['export_cols'] ?? []) as $ecLabel) {
                        $allCols[] = $ecLabel;
                    }
                    $allCols[] = 'Montant';
                    if ($spec['editable']) {
                        $allCols[] = $commentColLabel;
                        if ($showEpsCol) {
                            $allCols[] = 'EPS';
                        }
                        $allCols[] = $montantCoLabel;
                        $allCols[] = 'Etat final';
                        $allCols[] = 'Montant final';
                        if (!empty($hasPartner)) {
                            $allCols[] = 'Prix partenaire';
                        }
                    }
                    $firstChunk = 80;
                    $chunkSize = 200;
                    $lazy = $rows->count() > $firstChunk;
                @endphp

                <div class="tbl-card" id="tblCard">
                    <table id="penTable">
                        <thead>
                            <tr>
                                <th class="col-idx {{ $showBulkBar ? 'has-chk' : '' }}">
                                    @if($showBulkBar)
                                        <span class="idx-chk-wrap">
                                            <input type="checkbox" id="chkAllRows" title="Tout sélectionner / désélectionner" aria-label="Tout sélectionner">
                                            <span>#</span>
                                        </span>
                                    @else
                                        #
                                    @endif
                                </th>
                                @foreach($allCols as $cn)
                                    @php
                                        $thClass = match (true) {
                                            $cn === 'Montant' => 'hl-green',
                                            $cn === $commentColLabel => 'hl-amber th-cm',
                                            $cn === 'EPS' => 'hl-purple th-eps',
                                            $cn === $montantCoLabel => 'hl-amber',
                                            $cn === 'Montant final' => 'hl-green',
                                            $cn === 'Etat final' => 'hl-purple',
                                            $cn === 'Prix partenaire' => 'hl-blue',
                                            array_key_exists($cn, $spec['export_cols'] ?? []) => 'hl-blue',
                                            default => '',
                                        };
                                    @endphp
                                    <th data-col="{{ $cn }}" class="{{ $thClass }}">
                                        <div class="th-inner">
                                            <i class="fa-solid fa-grip-vertical th-grip" aria-hidden="true"></i>
                                            <span class="th-t">{{ $cn }}</span>
                                            <span class="th-actions">
                                                <button type="button" class="th-btn th-f {{ in_array($cn, $activeCols, true) ? 'on' : '' }}" title="Filtrer cette colonne" aria-label="Filtrer {{ $cn }}">
                                                    <i class="fa-solid fa-filter"></i>
                                                </button>
                                                <button type="button" class="th-btn th-h" title="Masquer cette colonne" aria-label="Masquer {{ $cn }}">
                                                    <i class="fa-solid fa-eye-slash"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $r)
                                @if($lazy)
                                    @if($loop->index === $firstChunk)
                                        <template class="row-chunk">
                                    @elseif($loop->index > $firstChunk && (($loop->index - $firstChunk) % $chunkSize) === 0)
                                        </template><template class="row-chunk">
                                    @endif
                                @endif
                                @php
                                    $note = '';
                                    if ($spec['editable'] && $r->commentaire) {
                                        $note = trim(preg_replace('/^\s*(contestable|valid[ée]e?s?)\s*[-:–]?\s*/iu', '', (string) $r->commentaire));
                                    }
                                    $noteValue = $r->statut ? $note : (string) ($r->commentaire ?? '');
                                    $baseMontant = (float) ($r->montant ?? 0);
                                    $mkDisplay = $r->statut === 'contestable' ? 0.0 : $baseMontant;
                                    $finalDisplay = $r->montant_final_display
                                        ?? ($r->statut === 'contestable' ? ($r->etat_final === 'refuse' ? $baseMontant : 0.0) : ($r->montant_final !== null ? (float) $r->montant_final : $baseMontant));
                                    $baseNonContestable = ($r->statut !== 'contestable' && $r->montant_final !== null)
                                        ? (float) $r->montant_final
                                        : $baseMontant;
                                    $epsValue = $showEpsCol ? (string) ($r->eps ?? '') : '';

                                    $refUpper = mb_strtoupper(trim((string) ($r->ref ?? '')));
                                    $isConflictRow = in_array($sheetKey, ['check', 'coupures'], true) && $refUpper !== '' && isset($checkCoupureConflicts[$refUpper]);
                                    $histMonths = ($refUpper !== '' && isset($historicalDuplicates[$refUpper])) ? $historicalDuplicates[$refUpper] : [];
                                @endphp
                                <tr data-id="{{ $r->id }}"
                                    data-montant="{{ $baseNonContestable }}"
                                    data-final="{{ $finalDisplay }}"
                                    @class([
                                        'fx-row-enter' => $loop->index < 24,
                                        'is-conflict'  => $isConflictRow,
                                        'is-hist-dup'  => !$isConflictRow && !empty($histMonths),
                                    ])
                                    @if($loop->index < 24) style="--row-i:{{ $loop->index }};" @endif>
                                    <td class="num-row {{ $showBulkBar ? 'has-chk' : '' }}">
                                        @if($showBulkBar)
                                            <span class="idx-chk-wrap">
                                                <input type="checkbox" class="row-chk" aria-label="Sélectionner ligne {{ $rows->firstItem() + $loop->index }}">
                                                <span>{{ $rows->firstItem() + $loop->index }}</span>
                                            </span>
                                        @else
                                            {{ $rows->firstItem() + $loop->index }}
                                        @endif
                                    </td>
                                    @foreach($spec['cols'] as [$label, $tone])
                                        @php
                                            $rawCell = (string) ($r->d[$label] ?? '');
                                            $cv = trim(strip_tags(preg_replace('/<br\s*\/?>/i', ' · ', $rawCell)));
                                            $cv = preg_replace('/^[\s·]+|[\s·]+$/u', '', $cv) ?? $cv;
                                        @endphp
                                        <td @class(['q' => $cv === '?']) @if(mb_strlen($cv) > 30) data-tip="{{ $cv }}" title="{{ $cv }}" @endif>
                                            {{ $cv }}
                                            @if($label === $spec['ref'])
                                                @if($isConflictRow)
                                                    <span class="dup-pill conflict" title="Pénalité > 0 € dans Check-voisinage ET Coupures clients">Double pénalité</span>
                                                @endif
                                                @if(!empty($histMonths))
                                                    <span class="dup-pill hist" title="Déjà présent dans {{ $spec['label'] }} : {{ implode(', ', $histMonths) }}">
                                                        Doublon ({{ implode(', ', $histMonths) }})
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        @if($label === $spec['ref'])
                                            <td class="kyn-c" @if(!empty($r->kyn)) data-tip="{{ $r->kyn }}" title="{{ $r->kyn }}" @endif>{{ $r->kyn ?? '' }}</td>
                                        @endif
                                    @endforeach
                                    @if(!empty($spec['export_cols']))
                                        @foreach($spec['export_cols'] as $ecDb)
                                            <td class="cm-exp" @if(!empty($r->{$ecDb})) data-tip="{{ $r->{$ecDb} }}" title="{{ $r->{$ecDb} }}" @endif>{{ $r->{$ecDb} }}</td>
                                        @endforeach
                                    @endif
                                    <td class="num-main">{{ $fmt($baseMontant) }} €</td>
                                    @if($spec['editable'])
                                        <td class="cm-cell">
                                            <div class="cm">
                                                <select class="cm-st {{ $r->statut ? 'st-' . $r->statut : '' }}" {{ $isAdmin ? '' : 'disabled' }} aria-label="Statut">
                                                    <option value="">—</option>
                                                    <option value="valide" @selected($r->statut === 'valide')>Validé</option>
                                                    <option value="contestable" @selected($r->statut === 'contestable')>Contestable</option>
                                                </select>
                                                <input class="cm-note" type="text" value="{{ $noteValue }}" placeholder="Commentaire…" {{ $isAdmin ? '' : 'readonly' }} aria-label="Commentaire">
                                                <span class="cm-state" aria-live="polite"><i class="fa-solid fa-check"></i></span>
                                            </div>
                                        </td>
                                        @if($showEpsCol)
                                            <td class="eps-cell">
                                                <input class="eps-inp" type="text" value="{{ $epsValue }}" placeholder="EPS…" {{ $isAdmin ? '' : 'readonly' }} aria-label="EPS">
                                            </td>
                                        @endif
                                        <td class="num-final mk">{{ $fmt($mkDisplay) }} €</td>
                                        <td class="etat-cell">
                                            <select class="etat-sel {{ $r->etat_final ? 'et-' . $r->etat_final : '' }}" {{ $isAdmin ? '' : 'disabled' }} aria-label="Etat final">
                                                <option value="">—</option>
                                                <option value="accepte" @selected($r->etat_final === 'accepte')>Accepté</option>
                                                <option value="refuse" @selected($r->etat_final === 'refuse')>Refusé</option>
                                            </select>
                                        </td>
                                        <td class="num-fin mf">{{ $fmt($finalDisplay) }} €</td>
                                        @if(!empty($hasPartner))
                                            @php
                                                $prix = (float) $finalDisplay == 0.0 ? 0 : $r->prix_base;
                                            @endphp
                                            <td class="num-part pp" data-prix="{{ $r->prix_base }}">{{ $prix === null ? '—' : $fmt($prix) . ' €' }}</td>
                                        @endif
                                    @endif
                                </tr>
                                @if($lazy && $loop->last)
                                    </template>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @php
                    $cur = $rows->currentPage();
                    $last = $rows->lastPage();
                    $from = max(1, $cur - 2);
                    $to = min($last, $cur + 2);
                @endphp
                <div class="pag-bar">
                    <div class="pag-info">
                        Affichage de <b>{{ number_format($rows->firstItem(), 0, ',', ' ') }}</b> à <b>{{ number_format($rows->lastItem(), 0, ',', ' ') }}</b>
                        sur <b>{{ number_format($rows->total(), 0, ',', ' ') }}</b> lignes · Page <b>{{ $cur }}</b> / <b>{{ $last }}</b>
                    </div>
                    @if($last > 1)
                        <nav class="pag-links" aria-label="Pagination">
                            <a class="pg-btn {{ $cur <= 1 ? 'disabled' : '' }}" href="{{ $rows->url(max(1, $cur - 1)) }}"><i class="fa-solid fa-chevron-left"></i></a>
                            @if($from > 1)
                                <a class="pg-btn" href="{{ $rows->url(1) }}">1</a>
                                @if($from > 2)<span>…</span>@endif
                            @endif
                            @for($p = $from; $p <= $to; $p++)
                                <a class="pg-btn {{ $p === $cur ? 'active' : '' }}" href="{{ $rows->url($p) }}">{{ $p }}</a>
                            @endfor
                            @if($to < $last)
                                @if($to < $last - 1)<span>…</span>@endif
                                <a class="pg-btn" href="{{ $rows->url($last) }}">{{ $last }}</a>
                            @endif
                            <a class="pg-btn {{ $cur >= $last ? 'disabled' : '' }}" href="{{ $rows->url(min($last, $cur + 1)) }}"><i class="fa-solid fa-chevron-right"></i></a>
                        </nav>
                    @endif
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-filter-circle-xmark"></i>
                    <h3>Aucune ligne trouvée</h3>
                    <p>{{ $hasFilters ? 'Aucun résultat ne correspond aux filtres appliqués.' : 'Aucune ligne dans cette feuille.' }}</p>
                    @if($hasFilters)
                        <a class="btn btn-white" href="{{ $resetSheetUrl }}"><i class="fa-solid fa-rotate-left"></i> Réinitialiser les filtres</a>
                    @endif
                </div>
            @endif
        </section>
    @endif
</main>

<div id="fpop" role="dialog" aria-label="Filtre de colonne"></div>
<div id="cellTip" class="fx-cell-tip" role="tooltip" aria-hidden="true"></div>

@php
    $jsConfig = [
        'entreprise'     => $entreprise,
        'sheet'          => $sheetKey,
        'editable'       => !empty($spec['editable']),
        'showEpsCol'     => $showEpsCol,
        'showBulkBar'    => $showBulkBar,
        'bulkTargetUnit' => $bulkTargetUnit,
        'totalPageRows'  => $rows ? $rows->count() : 0,
        'isAdmin'        => (bool) $isAdmin,
        'hasBatch'       => (bool) $batch,
        'totalsNet'      => (float) ($totals['net'] ?? 0),
        'totalsBrut'     => (float) ($totals['brut'] ?? 0),
        'sheetTotals'    => $totals['sheets'] ?? [],
        'valuesUrl'      => $batch ? route('penalites.values', ['batch' => $batch->id, 'entreprise' => $entreprise], false) : '',
        'commentBaseUrl' => parse_url(url('/penalites/rows'), PHP_URL_PATH) ?: '/penalites/rows',
        'bulkCommentUrl' => \Illuminate\Support\Facades\Route::has('penalites.bulk')
            ? route('penalites.bulk', ['entreprise' => $entreprise], false)
            : ((parse_url(url('/penalites/rows/bulk'), PHP_URL_PATH) ?: '/penalites/rows/bulk') . '?entreprise=' . urlencode($entreprise)),
    ];
@endphp

<script>
(function () {
    const CFG = @json($jsConfig);

    let serverTotals = {
        net: Number(CFG.totalsNet || 0),
        brut: Number(CFG.totalsBrut || 0),
        sheets: Object.assign({}, CFG.sheetTotals || {}),
    };
    let dirtyDelta = 0;
    const rowHooks = [];
    let mountAllChunks = () => {};
    let setupChunks = () => {};
    const swapReset = [];
    const swapDone = [];
    let swapGuard = () => true;

    const cleanMoney = (v) => {
        const r = Math.round(Number(v || 0) * 100) / 100;
        return Math.abs(r) < 0.005 ? 0 : r;
    };
    const fmtNum = (v) => cleanMoney(v).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtPct = (v) => Number(v || 0).toLocaleString('fr-FR', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    const escHtml = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    const cleanText = (s) => String(s).replace(/<br\s*\/?>/gi, ' · ').replace(/<[^>]*>/g, '').trim();
    const toRelUrl = (raw) => {
        if (!raw) return '';
        try {
            const u = new URL(raw, location.origin);
            return u.pathname + u.search;
        } catch (e) {
            return raw;
        }
    };

    /* ------------------------------------------------------------------ */
    /*  0. Effets visuels (Spotlight, Tilt 3D, Count-Up, Ripple, Tooltip) */
    /* ------------------------------------------------------------------ */
    const FX_SELECTOR = '.btn, .period-btn, .file-tab, .m-pill, .pg-btn, .btn-save-top, .th-btn';
    const topLoader = document.getElementById('topLoader');
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('.spotlight-card').forEach((card) => {
        const canTilt = !prefersReduced && card.classList.contains('tilt-card');
        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mx', `${x}px`);
            card.style.setProperty('--my', `${y}px`);
            if (canTilt && rect.width > 0 && rect.height > 0) {
                const px = (x / rect.width) - 0.5;
                const py = (y / rect.height) - 0.5;
                card.style.setProperty('--rx', `${(-py * 4.2).toFixed(2)}deg`);
                card.style.setProperty('--ry', `${(px * 4.8).toFixed(2)}deg`);
            }
        }, { passive: true });

        if (canTilt) {
            card.addEventListener('pointerleave', () => {
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
            }, { passive: true });
        }
    });

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const navLink = e.target.closest('a.js-nav-loader');
        if (navLink && topLoader) {
            topLoader.classList.add('active');
        }
    });

    const globalSearchInp = document.getElementById('globalSearchInp');
    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && globalSearchInp && !e.ctrlKey && !e.metaKey && !e.altKey) {
            const tag = (document.activeElement?.tagName || '').toLowerCase();
            if (tag !== 'input' && tag !== 'textarea' && tag !== 'select' && !document.activeElement?.isContentEditable) {
                e.preventDefault();
                globalSearchInp.focus();
                globalSearchInp.select();
            }
        }
    });

    if (!prefersReduced) {
        document.querySelectorAll('[data-countup]').forEach((el) => {
            const target = cleanMoney(el.dataset.countup);
            if (!target) return;
            const duration = 720;
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 4);
                el.textContent = fmtNum(target * eased);
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = fmtNum(target);
            };
            requestAnimationFrame(tick);
        });
    }

    function fxFlash(el, cls, ms = 720) {
        if (!el) return;
        el.classList.remove(cls);
        void el.offsetWidth;
        el.classList.add(cls);
        const key = `_fx_${cls}`;
        clearTimeout(el[key]);
        el[key] = setTimeout(() => el.classList.remove(cls), ms);
    }

    function fxRipple(el, clientX, clientY) {
        if (!el || el.disabled || el.classList.contains('disabled')) return;
        const rect = el.getBoundingClientRect();
        if (!rect.width && !rect.height) return;
        const size = Math.max(rect.width, rect.height) * 1.15;
        const x = (clientX !== null ? clientX - rect.left : rect.width / 2);
        const y = (clientY !== null ? clientY - rect.top : rect.height / 2);

        const wave = document.createElement('span');
        wave.className = 'fx-ripple';
        wave.style.width = `${size}px`;
        wave.style.height = `${size}px`;
        wave.style.left = `${x}px`;
        wave.style.top = `${y}px`;
        el.appendChild(wave);

        const cleanup = () => wave.remove();
        wave.addEventListener('animationend', cleanup, { once: true });
        setTimeout(cleanup, 700);

        fxFlash(el, 'fx-glow-hit', 620);
    }

    function fxBurst(anchorEl) {
        if (prefersReduced || !anchorEl) return;
        const rect = anchorEl.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const colors = ['#10b981', '#34d399', '#3b82f6', '#06b6d4', '#fbbf24'];
        for (let i = 0; i < 18; i++) {
            const p = document.createElement('span');
            const angle = (Math.PI * 2 * i) / 18 + (Math.random() - 0.5) * 0.35;
            const dist = 38 + Math.random() * 48;
            p.className = 'fx-spark';
            p.style.left = `${cx}px`;
            p.style.top = `${cy}px`;
            p.style.background = colors[i % colors.length];
            p.style.boxShadow = `0 0 10px ${colors[i % colors.length]}`;
            p.style.setProperty('--dx', `${Math.cos(angle) * dist}px`);
            p.style.setProperty('--dy', `${Math.sin(angle) * dist}px`);
            document.body.appendChild(p);
            setTimeout(() => p.remove(), 840);
        }
    }

    let toastWrap = null;
    function fxToast(message, kind = 'info') {
        if (!toastWrap) {
            toastWrap = document.createElement('div');
            toastWrap.className = 'fx-toast-wrap';
            toastWrap.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastWrap);
        }
        const toast = document.createElement('div');
        toast.className = 'fx-toast' + (kind === 'ok' || kind === 'err' ? ` ${kind}` : '');

        const icon = document.createElement('i');
        icon.className = kind === 'ok'
            ? 'fa-solid fa-circle-check'
            : (kind === 'err' ? 'fa-solid fa-triangle-exclamation' : 'fa-solid fa-circle-info');

        toast.appendChild(icon);
        toast.appendChild(document.createTextNode(message));
        toastWrap.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('hide');
            toast.addEventListener('animationend', () => toast.remove(), { once: true });
            setTimeout(() => toast.remove(), 340);
        }, 3100);
    }

    document.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 && e.pointerType === 'mouse') return;
        const target = e.target.closest(FX_SELECTOR);
        if (!target) return;
        fxRipple(target, e.clientX, e.clientY);
    }, { passive: true });

    document.addEventListener('click', (e) => {
        if (e.detail !== 0) return;
        const target = e.target.closest(FX_SELECTOR);
        if (!target) return;
        fxRipple(target, null, null);
    });

    /* ------------------------------------------------------------------ */
    /*  1. Menus, totaux Montant final & jauges KPI dynamiques            */
    /* ------------------------------------------------------------------ */
    const periodWrap = document.getElementById('periodWrap');
    const periodBtn = document.getElementById('periodBtn');
    const openImp = document.getElementById('openImp');
    const openImpSheet = document.getElementById('openImpSheet');
    const impCard = document.getElementById('impCard');
    const impTargetSheet = document.getElementById('impTargetSheet');
    const impHint = document.getElementById('impHint');
    const fpop = document.getElementById('fpop');
    const catSelect = document.getElementById('catMetricSelect');
    const catNetVal = document.getElementById('catNetVal');
    const catBrutVal = document.getElementById('catBrutVal');
    const catLinesVal = document.getElementById('catLinesVal');
    const catSharePct = document.getElementById('catSharePct');
    const catShareBar = document.getElementById('catShareBar');
    const kpiTotalCard = document.getElementById('kpiTotalCard');
    const kpiTotalValWrap = document.getElementById('kpiTotalValWrap');
    const kpiSavedVal = document.getElementById('kpiSavedVal');
    const kpiSavedPct = document.getElementById('kpiSavedPct');
    const kpiNetProgress = document.getElementById('kpiNetProgress');
    const kpiCatCard = document.getElementById('kpiCatCard');
    const kpiCatValWrap = document.getElementById('kpiCatValWrap');

    function updateImpHint() {
        if (!impHint || !impTargetSheet) return;
        if (impTargetSheet.value) {
            const label = impTargetSheet.options[impTargetSheet.selectedIndex]?.text.replace(/^Uniquement\s*:\s*/i, '') || '';
            impHint.textContent = `Seule la feuille « ${label} » sera remplacée (les autres feuilles et commentaires sont conservés).`;
        } else {
            impHint.textContent = 'Réimporter un mois ou une seule feuille conserve les commentaires déjà saisis.';
        }
    }

    function renderCatMetric(animate = false) {
        if (!catSelect || !catNetVal || !catLinesVal) return;
        const key = catSelect.value;
        const entry = serverTotals.sheets[key] || { net: 0, brut: 0, n: 0 };
        const extra = key === CFG.sheet ? dirtyDelta : 0;
        const curCatNet = cleanMoney(Number(entry.net || 0) + extra);
        const curTotalNet = cleanMoney(serverTotals.net + dirtyDelta);
        const share = curTotalNet > 0.004 ? Math.min(100, Math.max(0, (curCatNet / curTotalNet) * 100)) : 0;

        catNetVal.textContent = fmtNum(curCatNet);
        if (catBrutVal && entry.brut !== undefined) catBrutVal.textContent = fmtNum(Number(entry.brut || 0));
        catLinesVal.textContent = String(entry.n);
        if (catSharePct) catSharePct.textContent = fmtPct(share);
        if (catShareBar) catShareBar.style.width = `${share.toFixed(2)}%`;

        if (animate) {
            fxFlash(kpiCatValWrap, 'fx-val-pop', 480);
            fxFlash(kpiCatCard, 'fx-kpi-flash', 900);
        }
    }

    function renderDisplayedTotals(animate = false) {
        const displayNet = cleanMoney(serverTotals.net + dirtyDelta);
        const brut = cleanMoney(serverTotals.brut);
        const saved = Math.max(0, cleanMoney(brut - displayNet));
        const payPct = brut > 0.004 ? Math.min(100, Math.max(0, (displayNet / brut) * 100)) : 0;
        const savedPct = brut > 0.004 ? Math.min(100, Math.max(0, (saved / brut) * 100)) : 0;

        document.querySelectorAll('[data-total="net"]').forEach((el) => { el.textContent = fmtNum(displayNet); });
        document.querySelectorAll('[data-total="brut"]').forEach((el) => { el.textContent = fmtNum(brut); });
        if (kpiSavedVal) kpiSavedVal.textContent = fmtNum(saved);
        if (kpiSavedPct) kpiSavedPct.textContent = `-${fmtPct(savedPct)}%`;
        if (kpiNetProgress) kpiNetProgress.style.width = `${payPct.toFixed(2)}%`;

        renderCatMetric(animate && catSelect && catSelect.value === CFG.sheet);
        if (animate) {
            fxFlash(kpiTotalValWrap, 'fx-val-pop', 480);
            fxFlash(kpiTotalCard, 'fx-kpi-flash', 900);
        }
    }

    if (catSelect) {
        catSelect.addEventListener('change', () => renderCatMetric(true));
    }

    if (periodWrap && periodBtn) {
        periodBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = periodWrap.classList.toggle('open');
            periodBtn.setAttribute('aria-expanded', String(isOpen));
        });
    }

    if (openImp && impCard) {
        openImp.addEventListener('click', () => impCard.classList.toggle('show'));
    }

    const bulkBar = document.getElementById('bulkBar');
    const bulkToggle = document.getElementById('bulkToggle');
    const showBulk = (open) => {
        if (!bulkBar) return;
        bulkBar.hidden = !open;
        if (bulkToggle) bulkToggle.setAttribute('aria-expanded', String(open));
    };
    if (bulkToggle) bulkToggle.addEventListener('click', () => showBulk(bulkBar.hidden));
    document.addEventListener('change', (e) => {
        if (e.target.matches('.row-chk, #chkAllRows') && e.target.checked) showBulk(true);
    });

    if (openImpSheet && impCard && impTargetSheet) {
        openImpSheet.addEventListener('click', () => {
            impTargetSheet.value = CFG.sheet;
            updateImpHint();
            impCard.classList.add('show');
            openImpSheet.closest('details')?.removeAttribute('open');
            impCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            const fileInput = impCard.querySelector('input[type="file"]');
            if (fileInput) fileInput.focus();
        });
    }

    if (impTargetSheet) {
        impTargetSheet.addEventListener('change', updateImpHint);
        updateImpHint();
    }

    document.addEventListener('click', (e) => {
        if (periodWrap && !periodWrap.contains(e.target)) {
            periodWrap.classList.remove('open');
            if (periodBtn) periodBtn.setAttribute('aria-expanded', 'false');
        }
        document.querySelectorAll('details.exp[open]').forEach((d) => {
            if (!d.contains(e.target)) d.removeAttribute('open');
        });
        if (fpop && !fpop.contains(e.target)) {
            fpop.style.display = 'none';
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (periodWrap) {
            periodWrap.classList.remove('open');
            if (periodBtn) periodBtn.setAttribute('aria-expanded', 'false');
        }
        document.querySelectorAll('details.exp[open]').forEach((d) => d.removeAttribute('open'));
        if (fpop) fpop.style.display = 'none';
    });

    window.addEventListener('resize', () => {
        if (fpop && fpop.style.display === 'block') fpop.style.display = 'none';
    });

    /* ------------------------------------------------------------------ */
    /*  2. Tableau : ombres de scroll, tooltip verre, ordre & filtres     */
    /* ------------------------------------------------------------------ */
    const table = document.getElementById('penTable');
    const cellTip = document.getElementById('cellTip');

    if (table) {
        const tblCard = table.closest('.tbl-card');
        const valuesUrl = toRelUrl(CFG.valuesUrl);
        const headRow = table.querySelector('thead tr');
        const ths = Array.from(headRow.children);
        const colCount = ths.length;

        if (tblCard) {
            const syncScrollShadows = () => {
                tblCard.classList.toggle('is-scrolled-y', tblCard.scrollTop > 4);
                tblCard.classList.toggle('is-scrolled-x', tblCard.scrollLeft > 4);
                if (cellTip) cellTip.classList.remove('show');
            };
            tblCard.addEventListener('scroll', syncScrollShadows, { passive: true });
            syncScrollShadows();
            swapDone.push(syncScrollShadows);
        }

        let hoveredTh = null;
        let tipTarget = null;

        const hideTip = () => {
            tipTarget = null;
            if (cellTip) cellTip.classList.remove('show');
        };

        table.addEventListener('pointerover', (e) => {
            const td = e.target.closest('tbody td');
            const nextTh = (td && headRow.children[td.cellIndex]) ? headRow.children[td.cellIndex] : null;
            if (hoveredTh !== nextTh) {
                if (hoveredTh) hoveredTh.classList.remove('col-hover');
                hoveredTh = nextTh;
                if (hoveredTh && hoveredTh.cellIndex > 0) hoveredTh.classList.add('col-hover');
            }

            if (!cellTip || !td || td.querySelector('input, select, button')) {
                hideTip();
                return;
            }
            const explicitTip = td.dataset.tip || td.getAttribute('title') || '';
            const isOverflowing = td.scrollWidth > td.clientWidth + 2;
            const text = explicitTip || (isOverflowing ? td.textContent.trim() : '');
            if (!text) {
                hideTip();
                return;
            }
            if (td.hasAttribute('title')) {
                td.dataset.tip = td.getAttribute('title');
                td.removeAttribute('title');
            }
            if (tipTarget === td) return;
            tipTarget = td;
            cellTip.textContent = text;
            cellTip.classList.add('show');

            const r = td.getBoundingClientRect();
            const tipRect = cellTip.getBoundingClientRect();
            let left = r.left + (r.width - tipRect.width) / 2;
            left = Math.max(10, Math.min(left, window.innerWidth - tipRect.width - 10));
            let top = r.top - tipRect.height - 8;
            if (top < 10) top = r.bottom + 8;
            cellTip.style.left = `${left}px`;
            cellTip.style.top = `${top}px`;
        }, { passive: true });

        table.addEventListener('pointerleave', () => {
            if (hoveredTh) {
                hoveredTh.classList.remove('col-hover');
                hoveredTh = null;
            }
            hideTip();
        }, { passive: true });

        const K_ORDER = `pen_order_${CFG.entreprise}_${CFG.sheet}_${colCount}`;
        const K_HIDE  = `pen_hide_${CFG.entreprise}_${CFG.sheet}_${colCount}`;

        const allRows = () => Array.from(table.querySelectorAll('tr'));
        ths.forEach((th, idx) => { th.dataset.i = String(idx); });
        let indexed = false;
        let reordered = false;
        const indexRow = (tr) => Array.from(tr.children).forEach((cell, idx) => { cell.dataset.i = String(idx); });
        const ensureIndexed = () => {
            if (indexed) return;
            indexed = true;
            allRows().forEach(indexRow);
        };

        const colName = (idx) => (ths[idx] ? (ths[idx].dataset.col || '') : '');
        const loadStore = (key, fallback) => {
            try {
                const raw = localStorage.getItem(key);
                return raw === null ? fallback : JSON.parse(raw);
            } catch (e) {
                return fallback;
            }
        };
        const saveStore = (key, value, removeIfDefault) => {
            try {
                if (removeIfDefault) localStorage.removeItem(key);
                else localStorage.setItem(key, JSON.stringify(value));
            } catch (e) {}
        };

        let order = Array.from({ length: Math.max(0, colCount - 1) }, (_, k) => k + 1);
        const savedOrder = loadStore(K_ORDER, null);
        if (Array.isArray(savedOrder) && savedOrder.length === order.length && order.every((x) => savedOrder.includes(x))) {
            order = savedOrder;
        }
        const hidden = new Set(
            (loadStore(K_HIDE, []) || []).filter((x) => Number.isInteger(x) && x > 0 && x < colCount)
        );

        const hideStyleEl = document.createElement('style');
        document.head.appendChild(hideStyleEl);
        const resetBtn = document.getElementById('resetOrder');
        const colMenu = document.getElementById('colMenu');

        const isDefaultOrder = () => order.every((x, k) => x === k + 1);
        const persistCols = () => {
            saveStore(K_ORDER, order, isDefaultOrder());
            saveStore(K_HIDE, Array.from(hidden), hidden.size === 0);
        };

        function renderColMenu() {
            if (!colMenu) return;
            colMenu.innerHTML = '';

            const showAll = document.createElement('a');
            showAll.href = '#';
            showAll.innerHTML = '<i class="fa-solid fa-eye"></i> Tout afficher';
            showAll.addEventListener('click', (e) => {
                e.preventDefault();
                hidden.clear();
                applyHidden();
                persistCols();
            });
            colMenu.appendChild(showAll);

            const sep = document.createElement('div');
            sep.className = 'col-sep';
            colMenu.appendChild(sep);

            order.forEach((idx) => {
                const label = document.createElement('label');
                label.className = 'col-item';
                const cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.checked = !hidden.has(idx);
                cb.addEventListener('change', () => {
                    if (cb.checked) hidden.delete(idx);
                    else hidden.add(idx);
                    applyHidden();
                    persistCols();
                });
                label.appendChild(cb);
                label.appendChild(document.createTextNode(colName(idx)));
                colMenu.appendChild(label);
            });
        }

        function applyHidden() {
            if (hidden.size) ensureIndexed();
            hideStyleEl.textContent = Array.from(hidden)
                .map((idx) => `.tbl-card [data-i="${idx}"] { display: none; }`)
                .join('\n');
            if (resetBtn) resetBtn.style.display = (isDefaultOrder() && hidden.size === 0) ? 'none' : '';
            renderColMenu();
        }

        function orderRow(tr) {
            const map = {};
            Array.from(tr.children).forEach((cell) => { map[cell.dataset.i] = cell; });
            if (!map[0]) return;
            tr.appendChild(map[0]);
            order.forEach((idx) => {
                if (map[idx]) tr.appendChild(map[idx]);
            });
        }

        function applyOrder() {
            if (isDefaultOrder() && !reordered) return;
            ensureIndexed();
            allRows().forEach(orderRow);
            reordered = !isDefaultOrder();
        }

        let dragIdx = null;
        ths.forEach((th) => {
            if (th.dataset.i === '0') return;
            th.classList.add('movable');
            th.draggable = true;

            th.addEventListener('dragstart', (e) => {
                if (e.target.closest('.th-btn')) {
                    e.preventDefault();
                    return;
                }
                dragIdx = Number(th.dataset.i);
                th.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(dragIdx));
            });

            th.addEventListener('dragend', () => {
                dragIdx = null;
                th.classList.remove('dragging');
                ths.forEach((t) => t.classList.remove('drop-l', 'drop-r'));
            });

            th.addEventListener('dragover', (e) => {
                if (dragIdx === null) return;
                e.preventDefault();
                const targetIdx = Number(th.dataset.i);
                ths.forEach((t) => t.classList.remove('drop-l', 'drop-r'));
                if (targetIdx === dragIdx) return;
                th.classList.add(order.indexOf(dragIdx) > order.indexOf(targetIdx) ? 'drop-l' : 'drop-r');
            });

            th.addEventListener('drop', (e) => {
                e.preventDefault();
                const targetIdx = Number(th.dataset.i);
                if (dragIdx === null || targetIdx === dragIdx) return;
                const toPos = order.indexOf(targetIdx);
                order.splice(order.indexOf(dragIdx), 1);
                order.splice(toPos, 0, dragIdx);
                dragIdx = null;
                applyOrder();
                applyHidden();
                persistCols();
            });

            const hideBtn = th.querySelector('.th-h');
            if (hideBtn) {
                hideBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    hidden.add(Number(th.dataset.i));
                    applyHidden();
                    persistCols();
                });
            }
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                order = order.slice().sort((a, b) => a - b);
                hidden.clear();
                applyOrder();
                applyHidden();
                persistCols();
                fxToast('Ordre des colonnes réinitialisé');
            });
        }

        const getParams = () => new URLSearchParams(location.search);
        const navigateWith = (params) => {
            if (fpop) fpop.style.display = 'none';
            params.delete('page');
            softNavigate(location.pathname + '?' + params.toString());
        };

        let filterReqId = 0;

        function openFilter(btn, col) {
            if (!fpop || !valuesUrl) return;
            const reqId = ++filterReqId;
            const params = getParams();
            const curText = params.get(`flt[${col}]`) || '';
            const curSel = params.getAll(`sel[${col}][]`);

            fpop.innerHTML =
                `<h4>${escHtml(col)}</h4>` +
                `<input type="text" id="fText" placeholder="Contient…" value="${escHtml(curText)}">` +
                `<input type="text" id="fSearch" placeholder="Chercher dans les valeurs…">` +
                `<div class="fl" id="fList"><div class="f-msg"><i class="fa-solid fa-spinner fa-spin"></i> Chargement…</div></div>` +
                `<div class="f-note" id="fNote"></div>` +
                `<div class="fa">` +
                    `<span><span class="lk" id="fAll">Tout</span><span class="lk" id="fNone">Aucun</span></span>` +
                    `<span>` +
                        `<button type="button" class="btn btn-white btn-sm" id="fClear">Effacer</button> ` +
                        `<button type="button" class="btn btn-navy btn-sm" id="fOk">Appliquer</button>` +
                    `</span>` +
                `</div>`;

            const rect = btn.getBoundingClientRect();
            const left = Math.max(8, Math.min(rect.left, window.innerWidth - 338));
            const top = Math.max(8, Math.min(rect.bottom + 6, window.innerHeight - 395));
            fpop.style.left = `${left}px`;
            fpop.style.top = `${top}px`;
            fpop.style.display = 'block';

            const listEl = fpop.querySelector('#fList');
            const noteEl = fpop.querySelector('#fNote');
            const sep = valuesUrl.includes('?') ? '&' : '?';

            fetch(`${valuesUrl}${sep}sheet=${encodeURIComponent(CFG.sheet)}&col=${encodeURIComponent(col)}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            })
                .then((res) => {
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    return res.json();
                })
                .then((data) => {
                    if (reqId !== filterReqId) return;
                    listEl.innerHTML = '';
                    const items = data.values || [];
                    if (!items.length) {
                        listEl.innerHTML = '<div class="f-msg">Aucune valeur.</div>';
                        return;
                    }
                    items.forEach((item) => {
                        const lab = document.createElement('label');
                        const shown = item.v === '' ? '(vide)' : cleanText(item.v);
                        lab.dataset.t = shown.toLowerCase();

                        const cb = document.createElement('input');
                        cb.type = 'checkbox';
                        cb.value = item.v;
                        cb.checked = curSel.includes(item.v);

                        const valSpan = document.createElement('span');
                        valSpan.className = 'v';
                        valSpan.title = shown;
                        valSpan.textContent = shown;

                        const countSpan = document.createElement('span');
                        countSpan.className = 'n';
                        countSpan.textContent = String(item.n);

                        lab.appendChild(cb);
                        lab.appendChild(valSpan);
                        lab.appendChild(countSpan);
                        listEl.appendChild(lab);
                    });
                    if (data.truncated && noteEl) {
                        noteEl.textContent = 'Plus de 300 valeurs : utilisez « Contient… ».';
                    }
                })
                .catch((err) => {
                    if (reqId !== filterReqId) return;
                    listEl.innerHTML = `<div class="f-msg err">Erreur de chargement (${escHtml(err.message)})</div>`;
                });

            fpop.querySelector('#fSearch').addEventListener('input', (e) => {
                const needle = e.target.value.toLowerCase();
                listEl.querySelectorAll('label').forEach((lab) => {
                    lab.classList.toggle('hide', needle !== '' && !lab.dataset.t.includes(needle));
                });
            });
            fpop.querySelector('#fAll').addEventListener('click', () => {
                listEl.querySelectorAll('label:not(.hide) input').forEach((cb) => { cb.checked = true; });
            });
            fpop.querySelector('#fNone').addEventListener('click', () => {
                listEl.querySelectorAll('input').forEach((cb) => { cb.checked = false; });
            });
            fpop.querySelector('#fClear').addEventListener('click', () => {
                const next = getParams();
                next.delete(`flt[${col}]`);
                next.delete(`sel[${col}][]`);
                navigateWith(next);
            });
            const applyFilter = () => {
                const next = getParams();
                next.delete(`flt[${col}]`);
                next.delete(`sel[${col}][]`);
                const text = fpop.querySelector('#fText').value.trim();
                if (text) next.set(`flt[${col}]`, text);
                const boxes = Array.from(listEl.querySelectorAll('input'));
                const checked = boxes.filter((cb) => cb.checked);
                if (checked.length > 0 && checked.length < boxes.length) {
                    checked.forEach((cb) => next.append(`sel[${col}][]`, cb.value));
                }
                navigateWith(next);
            };
            fpop.querySelector('#fOk').addEventListener('click', applyFilter);
            const fText = fpop.querySelector('#fText');
            fText.focus();
            fText.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') applyFilter();
            });
        }

        ths.forEach((th) => {
            const filterBtn = th.querySelector('.th-f');
            if (filterBtn) {
                filterBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openFilter(filterBtn, th.dataset.col);
                });
            }
        });

        function renderChips() {
            const bar = document.getElementById('chipBar');
            if (!bar) return;
            bar.classList.remove('show');
            bar.innerHTML = '';
            const params = getParams();
            const items = [];
            const sels = {};

            params.forEach((val, key) => {
                let m = key.match(/^flt\[(.+)\]$/);
                if (m) items.push({ col: m[1], label: `${m[1]} contient « ${val} »` });
                m = key.match(/^sel\[(.+)\]\[\]$/);
                if (m) {
                    const labelVal = val === '' ? '(vide)' : cleanText(val);
                    (sels[m[1]] = sels[m[1]] || []).push(labelVal);
                }
            });
            Object.keys(sels).forEach((col) => {
                const preview = sels[col].slice(0, 3).join(', ');
                const extra = sels[col].length > 3 ? ` +${sels[col].length - 3}` : '';
                items.push({ col, label: `${col} : ${preview}${extra}` });
            });

            if (!items.length) return;
            bar.classList.add('show');
            bar.innerHTML = '<strong><i class="fa-solid fa-filter"></i> Filtres actifs :</strong>';

            items.forEach((item) => {
                const chip = document.createElement('span');
                chip.className = 'chip';
                chip.appendChild(document.createTextNode(item.label + ' '));
                const closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.title = 'Retirer ce filtre';
                closeBtn.textContent = '✕';
                closeBtn.addEventListener('click', () => {
                    const next = getParams();
                    next.delete(`flt[${item.col}]`);
                    next.delete(`sel[${item.col}][]`);
                    navigateWith(next);
                });
                chip.appendChild(closeBtn);
                bar.appendChild(chip);
            });

            const clearAll = document.createElement('button');
            clearAll.type = 'button';
            clearAll.className = 'btn btn-white btn-sm';
            clearAll.style.height = '28px';
            clearAll.textContent = 'Tout effacer';
            clearAll.addEventListener('click', () => {
                const next = getParams();
                Array.from(next.keys()).forEach((k) => {
                    if (/^(flt|sel)\[/.test(k)) next.delete(k);
                });
                navigateWith(next);
            });
            bar.appendChild(clearAll);
        }
        renderChips();

        const syncFilterButtons = () => {
            const params = getParams();
            ths.forEach((th) => {
                const btn = th.querySelector('.th-f');
                const col = th.dataset.col;
                if (!btn || !col) return;
                btn.classList.toggle('on', params.has(`flt[${col}]`) || params.has(`sel[${col}][]`));
            });
        };
        swapDone.push(() => {
            renderChips();
            syncFilterButtons();
        });

        rowHooks.push((trs) => {
            if (indexed) trs.forEach(indexRow);
            if (reordered) trs.forEach(orderRow);
        });

        applyOrder();
        applyHidden();
    }

    /* ------------------------------------------------------------------ */
    /*  3. Édition (Commentaire + EPS), Bulk Save (1 requête) & Masse     */
    /* ------------------------------------------------------------------ */
    if (CFG.hasBatch && CFG.editable && CFG.isAdmin) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const basePath = toRelUrl(CFG.commentBaseUrl).replace(/\/$/, '');
        const commentUrl = (rowId) => `${basePath}/${rowId}?entreprise=${encodeURIComponent(CFG.entreprise)}`;
        const bulkCommentUrl = toRelUrl(CFG.bulkCommentUrl) || `${basePath}/bulk?entreprise=${encodeURIComponent(CFG.entreprise)}`;

        const saveAllBtn = document.getElementById('saveAllBtn');
        const saveAllCount = document.getElementById('saveAllCount');
        const cancelAllBtn = document.getElementById('cancelAllBtn');
        const saveStatus = document.getElementById('saveStatus');

        const dirtySet = new Set();
        const rowApi = new Map();
        let isBatchSaving = false;
        let prevDirtyCount = 0;

        function setGlobalStatus(text, kind) {
            if (!saveStatus) return;
            clearTimeout(saveStatus._timer);
            saveStatus.textContent = text || '';
            saveStatus.className = 'save-status' + (kind ? ` ${kind}` : '');
            if (text && kind === 'ok') {
                saveStatus._timer = setTimeout(() => {
                    saveStatus.textContent = '';
                    saveStatus.className = 'save-status';
                }, 3400);
            }
        }

        function refreshDirtyState(animateTotals = false) {
            let sumDelta = 0;
            dirtySet.forEach((tr) => {
                const api = rowApi.get(tr);
                if (api) sumDelta += api.delta();
            });
            dirtyDelta = cleanMoney(sumDelta);

            const n = dirtySet.size;
            if (saveAllBtn && !isBatchSaving) {
                saveAllBtn.disabled = n === 0;
                saveAllBtn.classList.toggle('dirty', n > 0);
            }
            if (saveAllCount) {
                saveAllCount.hidden = n === 0;
                saveAllCount.textContent = String(n);
                if (n > 0 && n !== prevDirtyCount) {
                    fxFlash(saveAllCount, 'fx-st-pop', 320);
                }
            }
            prevDirtyCount = n;
            if (cancelAllBtn && !isBatchSaving) {
                cancelAllBtn.hidden = n === 0;
            }
            renderDisplayedTotals(animateTotals);
        }

        function setServerTotals(totals) {
            serverTotals.net = Number(totals.net || 0);
            serverTotals.brut = Number(totals.brut || 0);
            if (totals.sheets) {
                serverTotals.sheets = Object.assign({}, serverTotals.sheets, totals.sheets);
            }
        }

        function setRowState(el, mode) {
            if (!el) return;
            clearTimeout(el._timer);
            el.className = 'cm-state';
            if (mode === 'saving') {
                el.classList.add('saving');
                el.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
            } else if (mode === 'saved') {
                el.classList.add('saved');
                el.innerHTML = '<i class="fa-solid fa-check"></i>';
                el._timer = setTimeout(() => el.classList.remove('saved'), 1800);
            } else if (mode === 'error') {
                el.classList.add('error');
                el.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i>';
            }
        }

        const initRow = (tr) => {
            if (rowApi.has(tr)) return;
            const sel = tr.querySelector('.cm-st');
            const note = tr.querySelector('.cm-note');
            const epsInp = tr.querySelector('.eps-inp');
            const stateEl = tr.querySelector('.cm-state');
            const mfCell = tr.querySelector('.mf');
            const mkCell = tr.querySelector('.mk');
            const etatSel = tr.querySelector('.etat-sel');
            const ppCell = tr.querySelector('.pp');
            if (!sel || !note) return;

            let baseNonContestable = Number(tr.dataset.montant || 0);
            let savedFinal = Number(tr.dataset.final || 0);
            let lastPreview = savedFinal;
            let savedStatut = sel.value;
            let savedNote = note.value;
            let savedEps = epsInp ? epsInp.value : '';
            let savedEtat = etatSel ? etatSel.value : '';

            const previewFinal = () => (
                sel.value === 'contestable' && (!etatSel || etatSel.value !== 'refuse') ? 0 : baseNonContestable
            );
            const partnerText = (final) => {
                if (final === 0) return `${fmtNum(0)} €`;
                const prix = ppCell ? ppCell.dataset.prix : '';
                return prix === '' ? '—' : `${fmtNum(prix)} €`;
            };

            const syncRow = (animateAmount = false, skipGlobalRefresh = false) => {
                if (etatSel) {
                    etatSel.className = 'etat-sel' + (etatSel.value ? ` et-${etatSel.value}` : '');
                }
                const nextPreview = cleanMoney(previewFinal());
                const amountChanged = Math.abs(nextPreview - lastPreview) >= 0.005;
                lastPreview = nextPreview;

                sel.className = 'cm-st' + (sel.value ? ` st-${sel.value}` : '');
                if (mfCell) {
                    mfCell.textContent = `${fmtNum(nextPreview)} €`;
                    if (animateAmount && amountChanged) {
                        fxFlash(mfCell, 'fx-mf-flash', 720);
                    }
                }
                if (mkCell) mkCell.textContent = `${fmtNum(sel.value === 'contestable' ? 0 : baseNonContestable)} €`;
                if (ppCell) ppCell.textContent = partnerText(nextPreview);
                const isDirty = sel.value !== savedStatut
                    || (etatSel ? etatSel.value !== savedEtat : false)
                    || note.value !== savedNote
                    || (epsInp ? epsInp.value !== savedEps : false);
                tr.classList.toggle('is-dirty', isDirty);
                if (isDirty) dirtySet.add(tr);
                else dirtySet.delete(tr);
                if (!skipGlobalRefresh) {
                    refreshDirtyState(animateAmount && amountChanged);
                }
            };

            const getPayload = () => {
                const payload = {
                    id: Number(tr.dataset.id),
                    statut: sel.value || null,
                    note: note.value,
                };
                if (epsInp) payload.eps = epsInp.value;
                if (etatSel) payload.etat_final = etatSel.value || null;
                return payload;
            };

            const commitSaved = (submitted, serverFinal, flashRow = true) => {
                savedStatut = submitted.statut || '';
                savedNote = submitted.note;
                savedEtat = submitted.etat_final || '';
                if (epsInp && Object.prototype.hasOwnProperty.call(submitted, 'eps')) {
                    savedEps = submitted.eps;
                }
                if (serverFinal !== null && serverFinal !== undefined) {
                    savedFinal = Number(serverFinal);
                    if (savedStatut !== 'contestable') {
                        baseNonContestable = savedFinal;
                    }
                    tr.dataset.montant = String(baseNonContestable);
                    tr.dataset.final = String(savedFinal);
                } else {
                    savedFinal = savedStatut === 'contestable' && savedEtat !== 'refuse' ? 0 : baseNonContestable;
                }
                setRowState(stateEl, 'saved');
                syncRow(false, true);
                if (flashRow) fxFlash(tr, 'fx-row-saved', 1080);
            };

            const saveRow = () => {
                const epsChanged = epsInp ? epsInp.value !== savedEps : false;
                const etatChanged = etatSel ? etatSel.value !== savedEtat : false;
                if (sel.value === savedStatut && note.value === savedNote && !epsChanged && !etatChanged) {
                    return Promise.resolve(true);
                }

                const submitted = getPayload();
                setRowState(stateEl, 'saving');

                return fetch(commentUrl(tr.dataset.id), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(submitted),
                })
                    .then((res) => {
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        return res.json();
                    })
                    .then((data) => {
                        if (!data || !data.ok) throw new Error('Réponse invalide');
                        if (data.totals) setServerTotals(data.totals);
                        commitSaved(submitted, data.montant_final, true);
                        refreshDirtyState(true);
                        return true;
                    })
                    .catch(() => {
                        setRowState(stateEl, 'error');
                        return false;
                    });
            };

            const revertRow = () => {
                sel.value = savedStatut;
                note.value = savedNote;
                if (epsInp) epsInp.value = savedEps;
                if (etatSel) etatSel.value = savedEtat;
                syncRow(true);
            };

            const applyBulk = (statutMode, noteVal, shouldSetNote, etatMode) => {
                if (statutMode === '__clear__') sel.value = '';
                else if (statutMode !== '__keep__') sel.value = statutMode;
                if (shouldSetNote) note.value = noteVal;
                if (etatSel && etatMode !== '__keep__') {
                    etatSel.value = etatMode === '__clear__' ? '' : etatMode;
                }
                syncRow(false, true);
            };

            rowApi.set(tr, {
                save: saveRow,
                revert: revertRow,
                applyBulk,
                getPayload,
                commitSaved,
                setState: (mode) => setRowState(stateEl, mode),
                delta: () => cleanMoney(previewFinal() - savedFinal),
            });

            sel.addEventListener('change', () => {
                syncRow(true);
                fxFlash(sel, 'fx-st-pop', 320);
            });
            note.addEventListener('input', () => syncRow(false));
            if (etatSel) {
                etatSel.addEventListener('change', () => {
                    syncRow(true);
                    fxFlash(etatSel, 'fx-st-pop', 320);
                });
            }
            note.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    note.blur();
                }
            });
            if (epsInp) {
                epsInp.addEventListener('input', () => syncRow(false));
                epsInp.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        epsInp.blur();
                    }
                });
            }
        };

        document.querySelectorAll('tr[data-id]').forEach(initRow);
        rowHooks.push((trs) => trs.forEach((tr) => {
            if (tr.matches && tr.matches('tr[data-id]')) initRow(tr);
        }));

        swapGuard = () => {
            if (isBatchSaving) return false;
            return dirtySet.size === 0 || confirm('Des modifications ne sont pas enregistrées. Continuer et les perdre ?');
        };
        swapReset.push(() => {
            dirtySet.clear();
            rowApi.clear();
            prevDirtyCount = 0;
            refreshDirtyState(false);
            setGlobalStatus('', '');
        });

        const origSaveIcon = saveAllBtn ? saveAllBtn.querySelector('i') : null;
        const origSaveLabel = saveAllBtn ? saveAllBtn.querySelector('.save-label') : null;

        async function runBatchSave() {
            const targets = Array.from(dirtySet).filter((tr) => rowApi.has(tr));
            if (!targets.length || isBatchSaving) return;

            const payloads = targets.map((tr) => rowApi.get(tr).getPayload());
            const showSpinners = targets.length <= 100;
            const shouldFlash = targets.length <= 50;

            isBatchSaving = true;
            if (saveAllBtn) saveAllBtn.disabled = true;
            if (cancelAllBtn) cancelAllBtn.disabled = true;
            if (origSaveIcon) origSaveIcon.className = 'fa-solid fa-spinner fa-spin';
            if (origSaveLabel) origSaveLabel.textContent = `Enregistrement (${targets.length})…`;
            setGlobalStatus('', '');

            if (showSpinners) {
                targets.forEach((tr) => rowApi.get(tr).setState('saving'));
            }

            try {
                const res = await fetch(bulkCommentUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        entreprise: CFG.entreprise,
                        items: payloads,
                    }),
                });

                let data = null;
                try { data = await res.json(); } catch (_) {}

                if (!res.ok) {
                    const msg = (data && data.message) ? data.message : `HTTP ${res.status}`;
                    throw new Error(msg);
                }
                if (!data || !data.ok) {
                    throw new Error('Réponse invalide');
                }

                if (data.totals) setServerTotals(data.totals);
                const updatedMap = data.updated || {};

                targets.forEach((tr, idx) => {
                    const api = rowApi.get(tr);
                    const sent = payloads[idx];
                    if (!api || !sent) return;
                    const rowRes = updatedMap[sent.id] ?? updatedMap[String(sent.id)] ?? null;
                    const serverFinal = (rowRes && rowRes.montant_final !== undefined)
                        ? rowRes.montant_final
                        : null;
                    api.commitSaved(sent, serverFinal, shouldFlash);
                });

                fxBurst(saveAllBtn || kpiTotalCard);

                isBatchSaving = false;
                if (origSaveIcon) origSaveIcon.className = 'fa-solid fa-floppy-disk';
                if (origSaveLabel) origSaveLabel.textContent = 'Enregistrer';
                if (cancelAllBtn) cancelAllBtn.disabled = false;
                refreshDirtyState(true);

                const count = Number(data.count || targets.length);
                setGlobalStatus(`${count} modification(s) enregistrée(s)`, 'ok');
                fxToast(`${count} modification(s) enregistrée(s) en une seule fois !`, 'ok');
            } catch (err) {
                targets.forEach((tr) => rowApi.get(tr)?.setState('error'));
                isBatchSaving = false;
                if (origSaveIcon) origSaveIcon.className = 'fa-solid fa-floppy-disk';
                if (origSaveLabel) origSaveLabel.textContent = 'Enregistrer';
                if (cancelAllBtn) cancelAllBtn.disabled = false;
                refreshDirtyState(false);

                setGlobalStatus('Échec de l’enregistrement groupé', 'err');
                fxToast(`Erreur lors de l'enregistrement (${err.message})`, 'err');
            }
        }

        if (saveAllBtn) {
            saveAllBtn.addEventListener('click', runBatchSave);
        }

        if (cancelAllBtn) {
            cancelAllBtn.addEventListener('click', () => {
                if (isBatchSaving) return;
                Array.from(dirtySet).forEach((tr) => {
                    const api = rowApi.get(tr);
                    if (api) api.revert();
                });
                setGlobalStatus('', '');
                fxToast('Modifications annulées');
            });
        }

        /* --- Barre d'action en masse (les 5 feuilles éditables) --- */
        if (CFG.showBulkBar && table) {
            const chkAll = document.getElementById('chkAllRows');
            const bulkStatut = document.getElementById('bulkStatut');
            const bulkNote = document.getElementById('bulkNote');
            const bulkEtat = document.getElementById('bulkEtat');
            const bulkClearNote = document.getElementById('bulkClearNote');
            const bulkApplyBtn = document.getElementById('bulkApplyBtn');
            const bulkApplyLbl = document.getElementById('bulkApplyLbl');
            const bulkApplySaveBtn = document.getElementById('bulkApplySaveBtn');
            const bulkCountBadge = document.getElementById('bulkCountBadge');
            const unitLabel = CFG.bulkTargetUnit || 'ligne(s)';
            const unitSuffix = unitLabel === 'EPS' ? ' EPS' : '';
            let lastClickedChk = null;

            const getRowChks = () => Array.from(table.querySelectorAll('tbody .row-chk'));
            const getCheckedRows = () => getRowChks()
                .filter((cb) => cb.checked)
                .map((cb) => cb.closest('tr[data-id]'))
                .filter(Boolean);

            function updateSelectionUI() {
                const allChks = getRowChks();
                const checkedCount = allChks.filter((cb) => cb.checked).length;
                const totalCount = Number(CFG.totalPageRows || allChks.length);

                if (chkAll) {
                    chkAll.checked = checkedCount > 0 && checkedCount === totalCount;
                    chkAll.indeterminate = checkedCount > 0 && checkedCount < totalCount;
                }
                if (bulkCountBadge) {
                    bulkCountBadge.textContent = checkedCount > 0
                        ? `${checkedCount} ${unitLabel} sélectionnée(s)`
                        : `Toutes les ${totalCount} affichées`;
                }
                if (bulkApplyLbl) {
                    bulkApplyLbl.textContent = checkedCount > 0
                        ? `Appliquer (${checkedCount})`
                        : `Appliquer (${totalCount})`;
                }
            }

            table.addEventListener('click', (e) => {
                const cb = e.target.closest('.row-chk');
                if (!cb) return;
                const allChks = getRowChks();
                if (e.shiftKey && lastClickedChk && lastClickedChk !== cb) {
                    const start = allChks.indexOf(lastClickedChk);
                    const end = allChks.indexOf(cb);
                    if (start !== -1 && end !== -1) {
                        const [lo, hi] = start < end ? [start, end] : [end, start];
                        for (let i = lo; i <= hi; i++) {
                            allChks[i].checked = cb.checked;
                            allChks[i].closest('tr')?.classList.toggle('is-selected', cb.checked);
                        }
                    }
                } else {
                    cb.closest('tr')?.classList.toggle('is-selected', cb.checked);
                }
                lastClickedChk = cb;
                updateSelectionUI();
            });

            if (chkAll) {
                chkAll.addEventListener('change', () => {
                    mountAllChunks();
                    const checked = chkAll.checked;
                    getRowChks().forEach((cb) => {
                        cb.checked = checked;
                        cb.closest('tr')?.classList.toggle('is-selected', checked);
                    });
                    updateSelectionUI();
                });
            }

            function executeBulkApply(andSave = false) {
                if (isBatchSaving) return;
                const statutMode = bulkStatut ? bulkStatut.value : '__keep__';
                const noteVal = bulkNote ? bulkNote.value.trim() : '';
                const clearIfEmpty = bulkClearNote ? bulkClearNote.checked : false;
                const shouldSetNote = noteVal !== '' || clearIfEmpty;
                const etatMode = bulkEtat ? bulkEtat.value : '__keep__';

                if (statutMode === '__keep__' && !shouldSetNote && etatMode === '__keep__') {
                    fxToast('Choisissez un statut ou saisissez un commentaire à appliquer', 'err');
                    if (bulkNote) bulkNote.focus();
                    return;
                }

                mountAllChunks();
                let targets = getCheckedRows();
                if (!targets.length) {
                    targets = Array.from(table.querySelectorAll('tbody tr[data-id]'));
                }
                if (!targets.length) return;

                if (andSave && targets.length > 1) {
                    if (!confirm(`Appliquer et enregistrer sur ${targets.length} ligne(s)${unitSuffix} ?`)) {
                        return;
                    }
                }

                targets.forEach((tr) => {
                    const api = rowApi.get(tr);
                    if (api) api.applyBulk(statutMode, noteVal, shouldSetNote, etatMode);
                });

                refreshDirtyState(true);

                if (andSave) {
                    runBatchSave();
                } else {
                    fxToast(`Appliqué à ${targets.length} ligne(s) — cliquez sur Enregistrer pour valider`, 'ok');
                }
            }

            if (bulkApplyBtn) {
                bulkApplyBtn.addEventListener('click', () => executeBulkApply(false));
            }
            if (bulkApplySaveBtn) {
                bulkApplySaveBtn.addEventListener('click', () => executeBulkApply(true));
            }
            if (bulkNote) {
                bulkNote.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        executeBulkApply(false);
                    }
                });
            }

            updateSelectionUI();
            swapDone.push(() => {
                lastClickedChk = null;
                updateSelectionUI();
            });
        }

        window.addEventListener('beforeunload', (e) => {
            if (dirtySet.size > 0) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /*  4. Chargement progressif des lignes (jusqu'à 5000 lignes fluides) */
    /* ------------------------------------------------------------------ */
    if (table) {
        const scroller = table.closest('.tbl-card');
        const tbody = table.tBodies[0];
        if (scroller && tbody) {
            let chunks = [];
            let next = 0;
            const mountNextChunk = (animateChunk = false) => {
                if (next >= chunks.length) return false;
                const tpl = chunks[next++];
                const frag = tpl.content;
                const trs = Array.from(frag.children);
                if (animateChunk && !prefersReduced) {
                    trs.slice(0, 14).forEach((tr, i) => {
                        tr.classList.add('fx-row-enter');
                        tr.style.setProperty('--row-i', String(i));
                    });
                }
                tbody.appendChild(frag);
                tpl.remove();
                rowHooks.forEach((hook) => hook(trs));
                return true;
            };
            const loadMore = () => {
                while (
                    next < chunks.length &&
                    scroller.scrollHeight - scroller.scrollTop - scroller.clientHeight < 700
                ) {
                    mountNextChunk(true);
                }
            };
            mountAllChunks = () => {
                while (mountNextChunk(false)) {}
            };
            setupChunks = () => {
                chunks = Array.from(tbody.querySelectorAll('template.row-chunk'));
                next = 0;
                scroller.scrollTop = 0;
                loadMore();
            };
            scroller.addEventListener('scroll', loadMore, { passive: true });
            window.addEventListener('resize', loadMore);
            setupChunks();
        }
    }

    /* ------------------------------------------------------------------ */
    /*  5. Navigation douce : seul le tableau est rechargé                */
    /* ------------------------------------------------------------------ */
    let navCtl = null;

    async function softNavigate(url, push = true) {
        const tbl = document.getElementById('penTable');
        if (!tbl) { location.href = url; return; }
        if (!swapGuard()) return;

        const body = tbl.tBodies[0];
        const wrap = tbl.closest('.tbl-card');
        if (navCtl) navCtl.abort();
        const ctl = new AbortController();
        navCtl = ctl;
        if (wrap) wrap.classList.add('is-loading');
        if (topLoader) topLoader.classList.add('active');

        let doc = null;
        try {
            const res = await fetch(url, {
                headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                signal: ctl.signal,
            });
            if (!res.ok || res.redirected) throw new Error('fallback');
            doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            if (!doc.getElementById('penTable')) throw new Error('fallback');
        } catch (err) {
            if (err && err.name === 'AbortError') return;
            location.href = url;
            return;
        }
        if (navCtl !== ctl) return;
        navCtl = null;

        try {
            const newBody = doc.getElementById('penTable').tBodies[0];
            body.replaceChildren(...Array.from(newBody.childNodes));

            const oldPag = document.querySelector('.main-panel .pag-bar');
            const newPag = doc.querySelector('.main-panel .pag-bar');
            if (oldPag && newPag) oldPag.replaceWith(newPag);

            const tf = document.querySelector('form.panel-toolbar');
            const ntf = doc.querySelector('form.panel-toolbar');
            if (tf && ntf) {
                tf.querySelectorAll('input[type=hidden]').forEach((i) => {
                    if (/^(flt|sel)\[/.test(i.name)) i.remove();
                });
                const anchor = tf.querySelector('.s-input-wrap');
                ntf.querySelectorAll('input[type=hidden]').forEach((i) => {
                    if (/^(flt|sel)\[/.test(i.name)) tf.insertBefore(i, anchor);
                });
                const q = tf.querySelector('input[name="q"]');
                const nq = ntf.querySelector('input[name="q"]');
                if (q && nq) q.value = nq.value;
                const st = tf.querySelector('select[name="st"]');
                const nst = ntf.querySelector('select[name="st"]');
                if (st && nst) st.value = nst.value;
                const oldReset = tf.querySelector(':scope > a.btn');
                const newReset = ntf.querySelector(':scope > a.btn');
                if (oldReset) oldReset.remove();
                if (newReset) {
                    const insertBeforeEl = tf.querySelector('#bulkToggle, .tbl-save-actions');
                    if (insertBeforeEl) tf.insertBefore(newReset, insertBeforeEl);
                    else tf.appendChild(newReset);
                }
            }

            let count = body.querySelectorAll('tr[data-id]').length;
            body.querySelectorAll('template.row-chunk').forEach((t) => {
                count += t.content.querySelectorAll('tr[data-id]').length;
            });
            CFG.totalPageRows = count;

            if (push) history.pushState(null, '', url);

            swapReset.forEach((fn) => fn());
            setupChunks();
            const firstRows = Array.from(body.children).filter((el) => el.tagName === 'TR');
            rowHooks.forEach((hook) => hook(firstRows));
            swapDone.forEach((fn) => fn());
        } catch (err) {
            location.href = url;
            return;
        }

        if (wrap) wrap.classList.remove('is-loading');
        if (topLoader) topLoader.classList.remove('active');
    }

    document.addEventListener('submit', (e) => {
        const f = e.target;
        if (!f || !f.matches || !f.matches('form.panel-toolbar')) return;
        if (!document.getElementById('penTable')) return;
        e.preventDefault();
        const params = new URLSearchParams(new FormData(f));
        params.delete('page');
        softNavigate(location.pathname + '?' + params.toString());
    });

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest('.main-panel .pag-bar a.pg-btn, form.panel-toolbar > a.btn');
        if (!a || !document.getElementById('penTable')) return;
        const u = new URL(a.href, location.href);
        if (u.origin !== location.origin) return;
        e.preventDefault();
        softNavigate(u.pathname + u.search);
    });

    window.addEventListener('popstate', () => {
        softNavigate(location.pathname + location.search, false);
    });
})();
</script>
</body>
</html>