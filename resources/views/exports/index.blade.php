<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exports RACC / SAV / PRESTA - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-base: #eef4ff;
            --bg-top: #f6f9ff;
            --white: #ffffff;

            --navy-950: #050b1c;
            --navy-900: #0a1430;
            --navy-800: #102046;
            --blue-700: #133c94;
            --blue-600: #1d4ed8;
            --blue-500: #2563eb;
            --blue-400: #60a5fa;
            --blue-100: #dbeafe;
            --blue-50:  #eff6ff;

            --ink-900: #0b1c3f;
            --ink-700: #33486e;
            --ink-500: #64789c;
            --ink-400: #8799ba;

            --emerald: #10b981;
            --emerald-dark: #059669;
            --amber: #f59e0b;
            --teal: #14b8a6;
            --rose: #e11d48;

            --line: rgba(29, 78, 216, 0.12);
            --line-strong: rgba(29, 78, 216, 0.28);

            --ease-spring: cubic-bezier(0.16, 1, 0.3, 1);
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        *, *::before, *::after { box-sizing: border-box; }
        [hidden] { display: none !important; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0; min-height: 100vh;
            background: linear-gradient(180deg, var(--bg-top) 0%, var(--bg-base) 55%, #e6f0ff 100%);
            color: var(--ink-900);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            overflow-x: hidden; -webkit-font-smoothing: antialiased;
        }

        #bg-canvas { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; }

        .aurora-bg { position: fixed; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
        .aurora-blob { position: absolute; border-radius: 50%; filter: blur(115px); opacity: 0.42; will-change: transform; }
        .aurora-blob.b1 { width: 680px; height: 680px; background: radial-gradient(circle, #93c5fd, transparent 70%); top: -240px; left: -180px; animation: floatBlob1 19s ease-in-out infinite alternate; }
        .aurora-blob.b2 { width: 620px; height: 620px; background: radial-gradient(circle, #bfdbfe, transparent 70%); bottom: -220px; right: -180px; animation: floatBlob2 23s ease-in-out infinite alternate; }
        .aurora-blob.b3 { width: 440px; height: 440px; background: radial-gradient(circle, #c7d2fe, transparent 70%); top: 38%; left: 55%; opacity: 0.28; animation: floatBlob3 26s ease-in-out infinite alternate; }

        @keyframes floatBlob1 { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(150px, 120px) scale(1.16); } }
        @keyframes floatBlob2 { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(-140px, -110px) scale(1.14); } }
        @keyframes floatBlob3 { 0% { transform: translate(-50%, -50%) scale(0.95); } 100% { transform: translate(-30%, -65%) scale(1.2); } }

        .grid-overlay { position: fixed; inset: 0; z-index: 2; pointer-events: none;
            background-image: linear-gradient(rgba(37, 99, 235, 0.055) 1px, transparent 1px), linear-gradient(90deg, rgba(37, 99, 235, 0.055) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(circle at 50% 35%, #000 32%, transparent 82%);
            -webkit-mask-image: radial-gradient(circle at 50% 35%, #000 32%, transparent 82%);
        }

        .cursor-aura { position: fixed; width: 420px; height: 420px; border-radius: 50%; pointer-events: none; z-index: 2;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.11), transparent 65%); transform: translate(-50%, -50%);
            opacity: 0; transition: opacity 0.35s ease; will-change: left, top;
        }

        .container { position: relative; z-index: 10; max-width: 1180px; margin: 0 auto; padding: 36px 22px 72px; }

        .page-header { margin-bottom: 24px; }
        .page-title { margin: 0 0 8px; font-size: clamp(26px, 3vw, 34px); font-weight: 900; letter-spacing: -0.8px; line-height: 1.15; display: flex; flex-wrap: wrap; gap: 9px; }
        .title-word { display: inline-block; background: linear-gradient(115deg, #091d52 0%, #1d4ed8 48%, #0284c7 72%, #091d52 100%); background-size: 240% auto;
            -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; opacity: 0; transform: translateY(18px); filter: blur(6px);
            animation: wordReveal 0.72s var(--ease-spring) forwards, titleSheen 7s linear infinite; animation-delay: calc(var(--w) * 75ms), 0.7s;
        }

        @keyframes wordReveal { to { opacity: 1; transform: translateY(0); filter: blur(0); } }
        @keyframes titleSheen { to { background-position: 240% center; } }

        .page-meta-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; opacity: 0; transform: translateY(10px); animation: fadeSlideUp 0.65s var(--ease-spring) 0.28s forwards; }
        .page-sub { margin: 0; font-size: 13.5px; color: var(--ink-500); font-weight: 500; }
        .update-pill { display: inline-flex; align-items: center; gap: 8px; padding: 5px 13px; border-radius: 999px; background: rgba(255, 255, 255, 0.88); border: 1px solid var(--line); box-shadow: 0 4px 12px rgba(11, 42, 111, 0.05); font-size: 12px; color: var(--ink-700); font-weight: 600; }
        .update-pill b { color: var(--ink-900); font-weight: 700; }
        .live-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--emerald); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); animation: pulseDot 2s cubic-bezier(0, 0, 0.2, 1) infinite; }
        @keyframes pulseDot { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); } 70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        @keyframes fadeSlideUp { to { opacity: 1; transform: translateY(0); } }

        .societe-badge { display:inline-flex; align-items:center; gap:8px; padding:5px 13px; border-radius:999px; background:linear-gradient(135deg,#12368a,#1d4ed8); color:#fff; font-size:12px; font-weight:800; box-shadow:0 6px 16px rgba(29,78,216,.28); }
        .societe-badge.tesseo { background:linear-gradient(135deg,#9f1239,#e11d48); box-shadow:0 6px 16px rgba(225,29,72,.28); }

        .head-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
        .btn-suivi { display: inline-flex; align-items: center; gap: 8px; padding: 7px 16px; border-radius: 999px; border: 1px solid rgba(13, 148, 136, 0.35);
            background: linear-gradient(135deg, #065f46, #0d9488); color: #fff; font-size: 12.5px; font-weight: 800; text-decoration: none;
            box-shadow: 0 8px 18px rgba(13, 148, 136, 0.28); transition: all 0.25s var(--ease-spring); }
        .btn-suivi:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 24px rgba(13, 148, 136, 0.4); }
        .btn-suivi i { font-size: 12px; }

        /* Bouton période compact, aligné en haut à droite des cartes */
        .period-bar {
            position: relative;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin: 0 0 10px;
            z-index: 20;
        }
        .period-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 118px;
            height: 36px;
            padding: 0 13px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(135deg,#12368a,#1d4ed8);
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 5px 13px rgba(29,78,216,.22);
            transition: .2s ease;
        }
        .period-toggle:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(29,78,216,.3);
        }
        .period-toggle .period-chevron {
            font-size: 10px;
            transition: transform .2s ease;
        }
        .period-toggle.open .period-chevron { transform: rotate(180deg); }
        .period-dropdown {
            position: absolute;
            top: calc(100% + 7px);
            right: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 6px;
            width: min(390px, calc(100vw - 40px));
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: rgba(255,255,255,.98);
            box-shadow: 0 12px 30px rgba(11,42,111,.16);
            z-index: 50;
        }
        .period-dropdown[hidden] { display: none !important; }
        .period-btn {
            padding: 6px 11px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: #f8fbff;
            color: var(--ink-700);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s ease;
        }
        .period-btn:hover {
            border-color: var(--blue-500);
            color: var(--blue-600);
            background: var(--blue-50);
        }
        .period-btn.active {
            background: linear-gradient(135deg,#12368a,#1d4ed8);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 4px 12px rgba(29,78,216,.22);
        }
        .period-note { display: none; }

        .alert-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 18px; margin-bottom: 20px; border-radius: 14px; font-size: 13.5px; font-weight: 600; animation: alertIn 0.45s var(--ease-spring) both; }
        .alert-bar.success { background: rgba(236, 253, 245, 0.94); border: 1px solid rgba(16, 185, 129, 0.38); color: #065f46; box-shadow: 0 8px 22px rgba(16, 185, 129, 0.12); }
        .alert-bar.error { background: rgba(254, 242, 242, 0.94); border: 1px solid rgba(225, 29, 72, 0.32); color: #9f1239; box-shadow: 0 8px 22px rgba(225, 29, 72, 0.1); }
        .alert-dismiss { background: none; border: none; color: inherit; cursor: pointer; font-size: 14px; opacity: 0.65; transition: opacity 0.2s ease, transform 0.2s ease; }
        .alert-dismiss:hover { opacity: 1; transform: scale(1.15); }
        @keyframes alertIn { from { opacity: 0; transform: translateY(-10px) scale(0.985); } to { opacity: 1; transform: translateY(0) scale(1); } }

        .cards-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
        .dark-card { position: relative; border-radius: 22px; padding: 24px 24px 22px; background: radial-gradient(120% 80% at 15% 0%, rgba(37, 99, 235, 0.22), transparent 55%), linear-gradient(165deg, #0d1a3b 0%, #070e24 55%, #040814 100%);
            border: 1px solid rgba(96, 165, 250, 0.16); box-shadow: 0 22px 46px rgba(6, 15, 42, 0.22), 0 6px 16px rgba(6, 15, 42, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            color: #f1f5ff; overflow: hidden; transition: transform 0.38s var(--ease-spring), box-shadow 0.38s var(--ease-spring), border-color 0.3s ease; will-change: transform; }

        .dark-card[data-type="RACC"]   { --accent: #3b82f6; --accent-glow: rgba(59, 130, 246, 0.22); }
        .dark-card[data-type="SAV"]    { --accent: #f59e0b; --accent-glow: rgba(245, 158, 11, 0.18); }
        .dark-card[data-type="PRESTA"] { --accent: #14b8a6; --accent-glow: rgba(20, 184, 166, 0.20); }
        .dark-card[data-type="CHART"]  { --accent: #38bdf8; --accent-glow: rgba(56, 189, 248, 0.14); }

        .dark-card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent 5%, var(--accent) 50%, #60a5fa 80%, transparent 95%); background-size: 200% 100%; opacity: 0.9; animation: topLineFlow 5s linear infinite; }
        .dark-card::after { content: ""; position: absolute; inset: 0; background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 50%), var(--accent-glow), transparent 62%); opacity: 0; transition: opacity 0.35s ease; pointer-events: none; }
        .dark-card:hover::after { opacity: 1; }
        .dark-card:hover { border-color: rgba(147, 197, 253, 0.38); box-shadow: 0 28px 60px rgba(6, 15, 42, 0.32), 0 0 28px var(--accent-glow), inset 0 1px 0 rgba(255, 255, 255, 0.14); }
        @keyframes topLineFlow { from { background-position: 0% 0; } to { background-position: 200% 0; } }

        .type-pill { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 8px; padding: 5px 13px; border-radius: 999px; background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(148, 163, 184, 0.2); font-size: 11.5px; font-weight: 800; letter-spacing: 0.8px; color: #e2ecff; transition: transform 0.25s var(--ease-spring), border-color 0.25s ease; }
        .type-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 10px var(--accent); }
        .summary-card { display: flex; flex-direction: column; min-height: 205px; }
        .summary-clickable { position: relative; z-index: 1; cursor: pointer; }
        .summary-label { position: relative; z-index: 1; margin-top: 20px; font-size: 10.5px; font-weight: 700; letter-spacing: 0.65px; text-transform: uppercase; color: #8ba3d0; transition: opacity 0.2s ease; }
        .summary-amount { position: relative; z-index: 1; margin: 8px 0 18px; font-size: clamp(26px, 2.5vw, 33px); font-weight: 900; letter-spacing: -0.9px; color: #ffffff; font-variant-numeric: tabular-nums; line-height: 1.1; transition: transform 0.3s var(--ease-spring), opacity 0.22s ease, filter 0.22s ease; }
        .summary-amount .currency { font-size: 0.68em; font-weight: 700; color: #93c5fd; margin-left: 3px; }
        .summary-amount.morphing { opacity: 0; transform: translateY(-6px); filter: blur(4px); }
        .summary-brut-panel { position: relative; z-index: 1; max-height: 0; opacity: 0; overflow: hidden; margin-bottom: 0; padding: 0 14px; border-radius: 14px; background: rgba(59, 130, 246, 0.13); border: 1px solid transparent; transition: max-height 0.35s var(--ease-spring), opacity 0.28s ease, margin-bottom 0.3s ease, padding 0.3s ease, border-color 0.3s ease; }
        .summary-card.show-both .summary-brut-panel { max-height: 96px; opacity: 1; margin-bottom: 16px; padding: 11px 14px; border-color: rgba(96, 165, 250, 0.38); }
        .summary-brut-label { font-size: 10px; font-weight: 700; letter-spacing: 0.65px; text-transform: uppercase; color: #93c5fd; }
        .summary-brut-amount { margin-top: 4px; font-family: 'JetBrains Mono', monospace; font-size: clamp(18px, 1.8vw, 22px); font-weight: 800; color: #e0f2fe; font-variant-numeric: tabular-nums; line-height: 1.15; }
        .summary-brut-amount .currency { font-size: 0.75em; font-weight: 700; color: #7dd3fc; margin-left: 3px; }
        .btn-brut-toggle { position: relative; z-index: 1; margin-top: auto; align-self: flex-start; display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 999px; border: 1px solid rgba(148, 163, 184, 0.22); background: rgba(255, 255, 255, 0.06); color: #cbd9f5; font-family: inherit; font-size: 11.5px; font-weight: 600; cursor: pointer; transition: all 0.26s var(--ease-spring); overflow: hidden; }
        .btn-brut-toggle:hover { background: rgba(59, 130, 246, 0.2); border-color: rgba(96, 165, 250, 0.55); color: #fff; transform: translateY(-2px); }
        .btn-brut-toggle.is-brut { background: rgba(37, 99, 235, 0.28); border-color: rgba(96, 165, 250, 0.7); color: #fff; box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28); }
        .btn-brut-toggle i { transition: transform 0.3s var(--ease-spring); }
        .btn-brut-toggle:hover i { transform: scale(1.18); }

        .section-label { display: inline-flex; align-items: center; gap: 9px; margin: 30px 0 16px; font-size: 14.5px; font-weight: 800; color: var(--ink-900); letter-spacing: -0.2px; }
        .section-label i { color: var(--blue-600); font-size: 14px; }
        .cq-card { display: flex; flex-direction: column; }
        .cq-form { position: relative; z-index: 1; display: flex; flex-direction: column; flex: 1; margin-top: 16px; }
        .cq-rows { display: flex; flex-direction: column; }
        .cq-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 0; border-bottom: 1px solid rgba(148, 163, 184, 0.11); font-size: 13px; transition: border-color 0.25s ease; }
        .cq-row:last-of-type { border-bottom: none; }
        .cq-k { color: #a6b9dc; font-weight: 600; }
        .cq-v { font-family: 'JetBrains Mono', monospace; font-size: 13.5px; font-weight: 800; color: #ffffff; font-variant-numeric: tabular-nums; transition: color 0.25s ease, transform 0.25s var(--ease-spring); }
        .cq-v.bump { transform: scale(1.06); color: #7dd3fc; }
        .cq-input { width: 126px; height: 36px; padding: 0 12px; border-radius: 10px; border: 1px solid rgba(148, 163, 184, 0.22); background: rgba(5, 11, 28, 0.72); color: #ffffff; font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 700; text-align: right; outline: none; transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease; }
        .cq-input:focus { border-color: #60a5fa; background: rgba(10, 22, 54, 0.92); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25); }
        .delta-box { margin-top: 14px; padding: 15px 18px; border-radius: 14px; background: #ffffff; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.24); transition: transform 0.3s var(--ease-spring), box-shadow 0.3s ease; }
        .delta-box.flash { animation: deltaPulse 0.45s var(--ease-spring); }
        @keyframes deltaPulse { 0% { transform: scale(1); } 45% { transform: scale(1.025); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.35), 0 12px 26px rgba(0, 0, 0, 0.28); } 100% { transform: scale(1); } }
        .delta-label { font-size: 13px; font-weight: 700; color: var(--ink-900); }
        .delta-val { font-family: 'JetBrains Mono', monospace; font-size: 18px; font-weight: 800; letter-spacing: -0.4px; font-variant-numeric: tabular-nums; color: var(--emerald-dark); transition: color 0.25s ease; }
        .delta-val.neg { color: var(--rose); }
        .delta-val.muted { color: var(--ink-400); }

        /* Styles dédiés aux 3 cartes Bonus (même design dark-card) */
        .cq-row.cq-row-realise {
            background: rgba(245, 158, 11, 0.11);
            border: 1px solid rgba(245, 158, 11, 0.25);
            margin: 4px -8px;
            padding: 10px 10px;
            border-radius: 10px;
        }
        .cq-row.cq-row-realise .cq-k { color: #fde68a; }
        .cq-row.cq-row-base {
            background: rgba(56, 189, 248, 0.11);
            border: 1px solid rgba(56, 189, 248, 0.25);
            margin: 4px -8px 6px;
            padding: 10px 10px;
            border-radius: 10px;
        }
        .cq-row.cq-row-base .cq-k { color: #bae6fd; }
        .bonus-bottom {
            margin-top: auto;
            padding-top: 8px;
            display: flex;
            flex-direction: column;
        }
        .bonus-box {
            padding: 13px 16px;
            border-radius: 13px;
            background: rgba(16, 185, 129, 0.18);
            border: 1px solid rgba(16, 185, 129, 0.48);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: transform 0.3s var(--ease-spring), box-shadow 0.3s ease, background 0.25s ease, border-color 0.25s ease;
        }
        .bonus-box.neg {
            background: rgba(225, 29, 72, 0.18);
            border-color: rgba(225, 29, 72, 0.48);
        }
        .bonus-box.muted {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(148, 163, 184, 0.2);
        }
        .bonus-box.flash { animation: bonusPulse 0.45s var(--ease-spring); }
        @keyframes bonusPulse {
            0% { transform: scale(1); }
            45% { transform: scale(1.022); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.28); }
            100% { transform: scale(1); }
        }
        .bonus-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 800;
            color: #6ee7b7;
        }
        .bonus-box.neg .bonus-label { color: #fda4af; }
        .bonus-box.muted .bonus-label { color: #a6b9dc; }
        .bonus-val {
            font-family: 'JetBrains Mono', monospace;
            font-size: 15.5px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            color: #34d399;
        }
        .bonus-box.neg .bonus-val { color: #fb7185; }
        .bonus-box.muted .bonus-val { color: #8ba3d0; }
        .empty-card-msg {
            position: relative;
            z-index: 1;
            margin-top: 20px;
            padding: 18px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px dashed rgba(148, 163, 184, 0.25);
            color: #9fb4dc;
            font-size: 13px;
            text-align: center;
        }

        .btn-save { position: relative; margin-top: 14px; width: 100%; height: 42px; border: none; border-radius: 12px; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #1e40af 100%); color: #ffffff; font-family: inherit; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; box-shadow: 0 8px 20px rgba(29, 78, 216, 0.38); transition: transform 0.26s var(--ease-spring), box-shadow 0.26s ease, filter 0.25s ease; overflow: hidden; }
        .btn-save::after { content: ""; position: absolute; top: 0; left: -120%; width: 70%; height: 100%; background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, 0.28) 50%, transparent 80%); transition: left 0.65s var(--ease-spring); pointer-events: none; }
        .btn-save:hover::after { left: 140%; }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(37, 99, 235, 0.52); filter: brightness(1.06); }
        .btn-save:disabled:hover { transform: none; filter: none; box-shadow: 0 8px 20px rgba(29, 78, 216, 0.38); }

        .white-card { position: relative; margin-top: 24px; border-radius: 22px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(22px) saturate(160%); -webkit-backdrop-filter: blur(22px) saturate(160%); border: 1px solid var(--line); box-shadow: 0 20px 50px rgba(11, 42, 111, 0.08), 0 2px 8px rgba(11, 42, 111, 0.04), inset 0 1px 0 rgba(255, 255, 255, 0.9); overflow: hidden; transition: box-shadow 0.35s ease, border-color 0.3s ease; }
        .white-card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #1d4ed8, #38bdf8, #1d4ed8); background-size: 200% 100%; animation: topLineFlow 6s linear infinite; }
        .import-card { padding: 24px 26px 26px; }
        .import-head { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 20px; }
        .import-title-wrap { display: flex; align-items: center; gap: 12px; }
        .import-ico { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; background: linear-gradient(135deg, #0b1c3f, #1d4ed8); color: #fff; font-size: 15px; box-shadow: 0 8px 18px rgba(11, 28, 63, 0.24); transition: transform 0.3s var(--ease-spring); }
        .import-card:hover .import-ico { transform: translateY(-2px) scale(1.06); }
        .import-title { margin: 0; font-size: 15.5px; font-weight: 800; color: var(--ink-900); }
        .formats-pill { padding: 6px 14px; border-radius: 999px; background: var(--blue-50); border: 1px solid rgba(37, 99, 235, 0.16); color: var(--blue-600); font-size: 11.5px; font-weight: 700; }
        .import-grid { display: grid; grid-template-columns: 240px 1fr 220px; gap: 16px; align-items: end; }
        .field-label { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: var(--ink-700); margin-bottom: 8px; }
        .field-label i { color: var(--blue-500); font-size: 11.5px; }
        .select-fx { width: 100%; height: 44px; padding: 0 14px; border-radius: 12px; border: 1.5px solid var(--line); background: #f8fbff; color: var(--ink-900); font-family: inherit; font-size: 13px; font-weight: 600; outline: none; cursor: pointer; transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease; }
        .select-fx:focus { border-color: var(--blue-500); background: #fff; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12); }
        .file-picker { position: relative; display: flex; align-items: center; height: 44px; border-radius: 12px; border: 1.5px solid var(--line); background: #f8fbff; overflow: hidden; transition: all 0.26s var(--ease-spring); cursor: pointer; }
        .file-picker:hover, .file-picker.dragover { border-color: var(--blue-500); background: var(--blue-50); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12); }
        .file-picker input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2; }
        .file-btn-part { height: 100%; padding: 0 16px; display: inline-flex; align-items: center; background: #ffffff; border-right: 1px solid var(--line); color: var(--ink-900); font-size: 12.5px; font-weight: 700; white-space: nowrap; transition: background 0.2s ease, color 0.2s ease; }
        .file-picker:hover .file-btn-part { background: var(--blue-100); color: var(--blue-700); }
        .file-name-part { padding: 0 14px; font-size: 12.5px; color: var(--ink-500); font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; }
        .file-name-part.has-file { color: var(--ink-900); font-weight: 700; }
        .file-size-tag { margin-right: 10px; padding: 3px 9px; border-radius: 999px; background: rgba(16, 185, 129, 0.12); color: var(--emerald-dark); font-size: 11px; font-weight: 700; white-space: nowrap; display: none; }
        .file-size-tag.show { display: inline-flex; animation: alertIn 0.3s var(--ease-spring) both; }
        .btn-import { position: relative; width: 100%; height: 44px; border: none; border-radius: 12px; background: linear-gradient(135deg, #0b1f52 0%, #1d4ed8 100%); color: #ffffff; font-family: inherit; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; box-shadow: 0 10px 22px rgba(11, 31, 82, 0.28); transition: transform 0.26s var(--ease-spring), box-shadow 0.26s ease, filter 0.25s ease; overflow: hidden; }
        .btn-import:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(29, 78, 216, 0.38); filter: brightness(1.08); }

        .history-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 18px 22px; border-bottom: 1px solid var(--line); }
        .search-box { position: relative; flex: 1; min-width: 240px; max-width: 540px; }
        .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--ink-400); font-size: 13px; pointer-events: none; transition: color 0.2s ease; }
        .search-box input { width: 100%; height: 40px; padding: 0 14px 0 38px; border-radius: 999px; border: 1.5px solid var(--line); background: #f8fbff; color: var(--ink-900); font-family: inherit; font-size: 13px; outline: none; transition: all 0.25s ease; }
        .search-box input:focus { border-color: var(--blue-500); background: #fff; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.11); }
        .filter-group { display: inline-flex; gap: 5px; padding: 4px; border-radius: 999px; background: #f1f6ff; border: 1px solid var(--line); }
        .filter-pill { border: none; background: transparent; color: var(--ink-500); padding: 6px 14px; border-radius: 999px; font-family: inherit; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.25s var(--ease-spring); }
        .filter-pill.active { background: linear-gradient(135deg, #0b1c3f, #1d4ed8); color: #ffffff; box-shadow: 0 6px 14px rgba(11, 28, 63, 0.24); }

        .table-wrap { overflow-x: auto; }
        .hist-table { width: 100%; border-collapse: collapse; }
        .hist-table th { padding: 13px 20px; text-align: left; font-size: 10.5px; font-weight: 800; letter-spacing: 0.7px; text-transform: uppercase; color: var(--ink-500); background: #f5f9ff; border-bottom: 1px solid var(--line); white-space: nowrap; }
        .hist-table td { padding: 15px 20px; font-size: 13px; color: var(--ink-700); border-bottom: 1px solid rgba(29, 78, 216, 0.08); vertical-align: middle; white-space: nowrap; }
        .hist-table tbody tr:hover { background: rgba(239, 246, 255, 0.85); }
        .file-cell { display: flex; align-items: center; gap: 11px; }
        .file-badge-ico { width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; background: var(--blue-50); border: 1px solid rgba(37, 99, 235, 0.16); color: var(--blue-600); font-size: 13px; flex-shrink: 0; }
        .file-name-txt { font-weight: 700; color: var(--ink-900); max-width: 280px; overflow: hidden; text-overflow: ellipsis; }
        .type-tag { display: inline-flex; align-items: center; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: 0.4px; }
        .type-tag.RACC   { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .type-tag.SAV    { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .type-tag.PRESTA { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .date-main { font-weight: 600; color: var(--ink-700); font-size: 12.5px; }
        .date-time { font-size: 11px; color: var(--ink-400); margin-top: 2px; }
        .num-col { font-variant-numeric: tabular-nums; text-align: right; }
        .num-bold { font-weight: 800; color: var(--ink-900); }
        .row-acts { display: flex; align-items: center; justify-content: flex-end; gap: 8px; }
        .act-btn { width: 32px; height: 32px; border-radius: 9px; border: 1px solid var(--line); background: #ffffff; color: var(--blue-600); display: inline-grid; place-items: center; font-size: 12.5px; text-decoration: none; transition: all 0.24s var(--ease-spring); }
        .act-btn:hover { background: var(--blue-600); border-color: var(--blue-600); color: #fff; transform: translateY(-2px) scale(1.06); box-shadow: 0 6px 14px rgba(37, 99, 235, 0.28); }

        .hist-footer { padding: 14px 22px; border-top: 1px solid var(--line); display: flex; flex-direction: column; align-items: center; gap: 12px; background: rgba(248, 251, 255, 0.7); }
        .btn-more { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 999px; border: 1px solid var(--line-strong); background: #ffffff; color: var(--blue-600); font-family: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; transition: all 0.25s var(--ease-spring); }
        .btn-more:hover { background: var(--blue-50); transform: translateY(-2px); box-shadow: 0 8px 18px rgba(37, 99, 235, 0.14); }
        .btn-more i { transition: transform 0.3s var(--ease-spring); }
        .btn-more.expanded i { transform: rotate(180deg); }
        .pager-row { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12px; color: var(--ink-500); }
        .pager-links { display: flex; gap: 6px; }
        .pager-links a, .pager-links span { padding: 5px 12px; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink-700); font-weight: 700; text-decoration: none; transition: all 0.2s ease; }
        .pager-links a:hover { background: var(--blue-600); border-color: var(--blue-600); color: #fff; }
        .pager-links .cur { background: var(--blue-600); border-color: var(--blue-600); color: #fff; }

        .chart-card { margin-top: 26px; padding: 26px 28px 24px; }
        .chart-head { position: relative; z-index: 2; display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; flex-wrap: wrap; margin-bottom: 20px; }
        .chart-title-block h2 { margin: 0 0 4px; font-size: 17px; font-weight: 800; letter-spacing: -0.3px; color: #ffffff; display: flex; align-items: center; gap: 10px; }
        .chart-title-block h2 i { color: #38bdf8; }
        .chart-title-block p { margin: 0; font-size: 12.5px; color: #8ba3d0; }
        .chart-controls { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .chart-pills { display: inline-flex; gap: 4px; padding: 4px; border-radius: 999px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(148, 163, 184, 0.2); }
        .chart-pill { border: none; background: transparent; color: #9fb4dc; padding: 6px 13px; border-radius: 999px; font-family: inherit; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.25s var(--ease-spring); }
        .chart-pill.active { background: linear-gradient(135deg, #1d4ed8, #2563eb); color: #fff; box-shadow: 0 6px 16px rgba(37, 99, 235, 0.42); }
        .chart-pill .swatch { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
        .chart-select { height: 34px; padding: 0 12px; border-radius: 999px; border: 1px solid rgba(148, 163, 184, 0.24); background: rgba(255, 255, 255, 0.06); color: #e2ecff; font-family: inherit; font-size: 12px; font-weight: 700; outline: none; cursor: pointer; }
        .chart-legend { position: relative; z-index: 2; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .legend-chip { display: inline-flex; align-items: center; gap: 9px; padding: 7px 14px; border-radius: 12px; border: 1px solid rgba(148, 163, 184, 0.2); background: rgba(255, 255, 255, 0.04); color: #e2ecff; font-family: inherit; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.25s var(--ease-spring); }
        .legend-chip.off { opacity: 0.36; filter: grayscale(0.7); }
        .legend-line { width: 14px; height: 3.5px; border-radius: 4px; display: inline-block; }
        .legend-sum { font-family: 'JetBrains Mono', monospace; font-size: 12px; color: #93c5fd; margin-left: 2px; }
        .chart-stage { position: relative; z-index: 2; width: 100%; height: 340px; border-radius: 16px; background: rgba(4, 9, 22, 0.55); border: 1px solid rgba(96, 165, 250, 0.12); overflow: hidden; }
        #evolution-chart { width: 100%; height: 100%; display: block; cursor: crosshair; }
        .chart-tooltip { position: absolute; top: 0; left: 0; pointer-events: none; opacity: 0; transform: translate3d(0, 6px, 0) scale(0.96); transition: opacity 0.18s ease, transform 0.22s var(--ease-spring); min-width: 210px; padding: 12px 14px; border-radius: 14px; background: rgba(8, 16, 38, 0.94); backdrop-filter: blur(14px); border: 1px solid rgba(96, 165, 250, 0.35); box-shadow: 0 18px 40px rgba(0, 0, 0, 0.5); z-index: 10; }
        .chart-tooltip.show { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        .tt-head { font-size: 11.5px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; color: #93c5fd; margin-bottom: 8px; padding-bottom: 6px; border-bottom: 1px solid rgba(148, 163, 184, 0.16); }
        .tt-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 3px 0; font-size: 12px; }
        .tt-name { display: inline-flex; align-items: center; gap: 7px; color: #cbd9f5; font-weight: 600; }
        .tt-val { font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #ffffff; }
        .tt-total { margin-top: 6px; padding-top: 6px; border-top: 1px dashed rgba(148, 163, 184, 0.22); display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #7dd3fc; font-weight: 800; }

        .reveal { opacity: 0; transform: translateY(24px) scale(0.985); transition: opacity 0.72s var(--ease-spring), transform 0.72s var(--ease-spring); transition-delay: var(--d, 0ms); }
        .reveal.visible { opacity: 1; transform: translateY(0) scale(1); }
        .ripple { position: absolute; border-radius: 50%; background: rgba(255, 255, 255, 0.38); transform: scale(0); animation: rippleExpand 0.6s linear; pointer-events: none; }
        @keyframes rippleExpand { to { transform: scale(4); opacity: 0; } }

        .loading-overlay { position: fixed; inset: 0; z-index: 9999; display: none; flex-direction: column; align-items: center; justify-content: center; gap: 16px; background: rgba(246, 249, 255, 0.88); backdrop-filter: blur(12px); }
        .loading-overlay.active { display: flex; animation: alertIn 0.25s ease; }
        .spinner-ring { width: 58px; height: 58px; border-radius: 50%; border: 3.5px solid rgba(37, 99, 235, 0.16); border-top-color: #1d4ed8; border-right-color: #38bdf8; animation: spin 0.9s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 992px) { .cards-3 { grid-template-columns: 1fr; } .import-grid { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .container { padding: 24px 14px 56px; } .chart-card { padding: 20px 16px; } .chart-stage { height: 280px; } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } .reveal, .title-word, .page-meta-row { opacity: 1 !important; transform: none !important; filter: none !important; } }
    </style>
    @include('partials.favicon')
</head>
<body>
@php
    $role = auth()->user()->role ?? 'viewer';
    $isAdmin = $role === 'admin';
    $canCalc = $isAdmin;
    $canKyntus = $isAdmin || (bool) auth()->user()->can_kyntus;
    $canTesseo = $isAdmin || (bool) auth()->user()->can_tesseo;

    $societe = strtolower((string) ($societe ?? request('societe', 'kyntus')));
    $societeLabel = $societe === 'tesseo' ? 'Tesseo' : 'Kyntus';

    $kyntusQs = ['societe' => 'kyntus'];
    $tesseoQs = ['societe' => 'tesseo'];

    $isKyntus = $societe === 'kyntus';
    $isTesseo = $societe === 'tesseo';

    $lastUpdated = $allBatches->first()?->created_at;
    $types = ['RACC', 'SAV', 'PRESTA'];

    $chartByYear = [];
    $yearCalcs = [];

    $toFloatOrNull = static function ($arr, string $key): ?float {
        if (!is_array($arr) || !array_key_exists($key, $arr)) {
            return null;
        }
        $v = $arr[$key];
        return ($v !== null && $v !== '') ? (float) $v : null;
    };

    foreach ($allBatches as $b) {
        $bType = $b->type;
        if (!in_array($bType, $types, true)) { continue; }
        $bYear = $b->created_at ? (int) $b->created_at->format('Y') : (int) date('Y');
        $pTotals = [];
        if (!empty($b->period_totals)) {
            $decoded = is_array($b->period_totals) ? $b->period_totals : json_decode((string) $b->period_totals, true);
            if (is_array($decoded)) { $pTotals = $decoded; }
        }
        $globalBonus = is_array($pTotals['_global_bonus'] ?? null) ? $pTotals['_global_bonus'] : [];
        $realPeriods = array_filter(
            $pTotals,
            fn ($k) => trim((string) $k) !== '_global_bonus',
            ARRAY_FILTER_USE_KEY
        );

        if (!empty($realPeriods)) {
            $monthCountInBatch = 0;
            foreach ($realPeriods as $pkCheck => $_) {
                if (!preg_match('/^Y-(20\d{2})$/', trim((string) $pkCheck))) {
                    $monthCountInBatch++;
                }
            }

            foreach ($realPeriods as $pKey => $pVal) {
                if (!is_array($pVal)) { continue; }
                $pStr = trim((string) $pKey);

                if (preg_match('/^Y-(20\d{2})$/', $pStr, $ym)) {
                    $yKey = $ym[1];
                    if (!isset($yearCalcs[$yKey][$bType])) {
                        $yearCalcs[$yKey][$bType] = [
                            'cq'            => $toFloatOrNull($pVal, 'cq'),
                            'mt_facture'    => $toFloatOrNull($pVal, 'mt_facture'),
                            'bonus_cq'      => $toFloatOrNull($pVal, 'bonus_cq'),
                            'bonus_cq_base' => $toFloatOrNull($pVal, 'bonus_cq_base'),
                        ];
                    }
                    continue;
                }

                $yr = $bYear;
                $mo = null;
                if (preg_match('/(20\d{2})[-_\/\s]+M?[-_]?(\d{1,2})\b/i', $pStr, $m)) { $yr = (int) $m[1]; $mo = (int) $m[2]; }
                elseif (preg_match('/\b(\d{1,2})[-_\/\s]+(20\d{2})\b/', $pStr, $m)) { $mo = (int) $m[1]; $yr = (int) $m[2]; }
                elseif (preg_match('/M[-_\s]?(\d{1,2})\b/i', $pStr, $m)) { $mo = (int) $m[1]; }

                if ($mo !== null && $mo >= 1 && $mo <= 12) {
                    $yrKey = (string) $yr;
                    if (!isset($chartByYear[$yrKey][$bType][$mo])) {
                        $hasPeriodCq = array_key_exists('cq', $pVal);
                        $hasPeriodFac = array_key_exists('mt_facture', $pVal);

                        if ($hasPeriodCq || $hasPeriodFac) {
                            $cqCell = $toFloatOrNull($pVal, 'cq');
                            $facCell = $toFloatOrNull($pVal, 'mt_facture');
                        } elseif ($monthCountInBatch === 1) {
                            $cqCell = $b->cq !== null ? (float) $b->cq : null;
                            $facCell = $b->mt_facture !== null ? (float) $b->mt_facture : null;
                        } else {
                            $cqCell = null;
                            $facCell = null;
                        }

                        $chartByYear[$yrKey][$bType][$mo] = [
                            'batch_id'      => (int) $b->id,
                            'total'         => round((float) ($pVal['total'] ?? 0), 2),
                            'brut'          => round((float) ($pVal['total_brut'] ?? 0), 2),
                            'mat'           => round((float) ($pVal['materiel'] ?? 0), 2),
                            'cq'            => $cqCell,
                            'mt_facture'    => $facCell,
                            'bonus_cq'      => $toFloatOrNull($pVal, 'bonus_cq'),
                            'bonus_cq_base' => $toFloatOrNull($pVal, 'bonus_cq_base'),
                        ];
                    }
                }
            }
        } else {
            $fname = (string) ($b->original_filename ?? '');
            $yr = $bYear;
            $mo = $b->created_at ? (int) $b->created_at->format('n') : (int) date('n');
            if (preg_match('/(?:^|[^A-Za-z])M[-_\s]?(\d{1,2})(?:[^\d]|$)/i', $fname, $m)) { $cand = (int) $m[1]; if ($cand >= 1 && $cand <= 12) { $mo = $cand; } }
            if (preg_match('/(20\d{2})/', $fname, $ym)) { $yr = (int) $ym[1]; }
            $yrKey = (string) $yr;
            if (!isset($chartByYear[$yrKey][$bType][$mo])) {
                $chartByYear[$yrKey][$bType][$mo] = [
                    'batch_id'      => (int) $b->id,
                    'total'         => round((float) $b->total, 2),
                    'brut'          => round((float) $b->total_brut, 2),
                    'mat'           => round((float) ($b->materiel ?? 0), 2),
                    'cq'            => $b->cq !== null ? (float) $b->cq : null,
                    'mt_facture'    => $b->mt_facture !== null ? (float) $b->mt_facture : null,
                    'bonus_cq'      => $toFloatOrNull($globalBonus, 'bonus_cq'),
                    'bonus_cq_base' => $toFloatOrNull($globalBonus, 'bonus_cq_base'),
                ];
            }
        }
    }
    if (empty($chartByYear)) { $chartByYear[(string) date('Y')] = []; }
    krsort($chartByYear);
    $chartYears = array_keys($chartByYear);
    $defaultChartYear = $chartYears[0];
    $chartPayload = [];
    foreach ($chartByYear as $yr => $byType) {
        foreach ($types as $t) {
            $netArr = []; $brutArr = []; $matArr = [];
            for ($m = 1; $m <= 12; $m++) {
                $netArr[] = isset($byType[$t][$m]) ? $byType[$t][$m]['total'] : 0;
                $brutArr[] = isset($byType[$t][$m]) ? $byType[$t][$m]['brut'] : 0;
                $matArr[] = isset($byType[$t][$m]) ? ($byType[$t][$m]['mat'] ?? 0) : 0;
            }
            $chartPayload[$yr][$t] = ['total' => $netArr, 'brut' => $brutArr, 'mat' => $matArr];
        }
    }
    $moNames = [1=>'M01',2=>'M02',3=>'M03',4=>'M04',5=>'M05',6=>'M06',7=>'M07',8=>'M08',9=>'M09',10=>'M10',11=>'M11',12=>'M12'];

    $periodData = [];
    $periodOptions = [];

    $currentYearForBtns = !empty($chartYears) ? $chartYears[0] : date('Y');

    // Dernier mois ayant des données importées pour l'année active (période par défaut)
    $latestMonth = null;
    foreach ($types as $t) {
        if (!empty($chartByYear[$currentYearForBtns][$t]) && is_array($chartByYear[$currentYearForBtns][$t])) {
            foreach (array_keys($chartByYear[$currentYearForBtns][$t]) as $mNum) {
                $mInt = (int) $mNum;
                if ($mInt >= 1 && $mInt <= 12 && ($latestMonth === null || $mInt > $latestMonth)) {
                    $latestMonth = $mInt;
                }
            }
        }
    }
    if ($latestMonth === null) {
        $latestMonth = (int) date('n');
    }
    $defaultPeriodKey = 'M-' . $currentYearForBtns . '-' . $latestMonth;

    // Ajouter le bouton "Année"
    $periodOptions[] = ['key' => 'Y-' . $currentYearForBtns, 'label' => 'Année ' . $currentYearForBtns, 'year' => $currentYearForBtns, 'month' => 'Y'];

    // Ajouter les boutons M01 à M12
    for ($m = 1; $m <= 12; $m++) {
        $periodOptions[] = ['key' => 'M-' . $currentYearForBtns . '-' . $m, 'label' => $moNames[$m], 'year' => $currentYearForBtns, 'month' => $m];
    }

    // Remplir les données par période (chaque période garde ses propres CQ, MT facturé et Bonus)
    foreach ($chartPayload as $yr => $byT) {
        foreach ($types as $t) {
            $latestYrBatchId = $latest->get($t)?->id;
            for ($m = 12; $m >= 1; $m--) {
                if (!empty($chartByYear[$yr][$t][$m]['batch_id'])) {
                    $latestYrBatchId = $chartByYear[$yr][$t][$m]['batch_id'];
                    break;
                }
            }
            $periodData['Y-' . $yr][$t] = [
                'batch_id'      => $latestYrBatchId,
                'net'           => array_sum($byT[$t]['total']),
                'brut'          => array_sum($byT[$t]['brut']),
                'mat'           => array_sum($byT[$t]['mat']),
                'cq'            => $yearCalcs[$yr][$t]['cq'] ?? null,
                'mt_facture'    => $yearCalcs[$yr][$t]['mt_facture'] ?? null,
                'bonus_cq'      => $yearCalcs[$yr][$t]['bonus_cq'] ?? null,
                'bonus_cq_base' => $yearCalcs[$yr][$t]['bonus_cq_base'] ?? null,
            ];
        }
        for ($m = 1; $m <= 12; $m++) {
            foreach ($types as $t) {
                $cell = $chartByYear[$yr][$t][$m] ?? null;
                $periodData['M-' . $yr . '-' . $m][$t] = [
                    'batch_id'      => $cell['batch_id'] ?? null,
                    'net'           => $byT[$t]['total'][$m - 1] ?? 0,
                    'brut'          => $byT[$t]['brut'][$m - 1] ?? 0,
                    'mat'           => $byT[$t]['mat'][$m - 1] ?? 0,
                    'cq'            => $cell['cq'] ?? null,
                    'mt_facture'    => $cell['mt_facture'] ?? null,
                    'bonus_cq'      => $cell['bonus_cq'] ?? null,
                    'bonus_cq_base' => $cell['bonus_cq_base'] ?? null,
                ];
            }
        }
    }

    $requestedPeriod = (string) request('period', '');
@endphp

    <canvas id="bg-canvas" aria-hidden="true"></canvas>
    <div class="aurora-bg" aria-hidden="true"><div class="aurora-blob b1"></div><div class="aurora-blob b2"></div><div class="aurora-blob b3"></div></div>
    <div class="grid-overlay" aria-hidden="true"></div>
    <div class="cursor-aura" id="cursor-aura" aria-hidden="true"></div>

    <div class="loading-overlay" id="loading-overlay">
        <div class="spinner-ring"></div>
        <div style="font-size:15px;font-weight:800;color:var(--ink-900);">Importation en cours…</div>
        <div style="font-size:12.5px;color:var(--ink-500);">Lecture et archivage du fichier, veuillez patienter</div>
    </div>

    {{-- NAVBAR COMMUNE --}}
    @include('partials.topbar', ['active' => $isTesseo ? 'tesseo' : 'kyntus'])

    <!-- MAIN CONTENT -->
    <main class="container">

        <header class="page-header">
            <h1 class="page-title">
                <span class="title-word" style="--w:0">Exports</span>
                <span class="title-word" style="--w:1">RACC</span>
                <span class="title-word" style="--w:2">/</span>
                <span class="title-word" style="--w:3">SAV</span>
                <span class="title-word" style="--w:4">/</span>
                <span class="title-word" style="--w:5">PRESTA</span>
            </h1>
            <div class="head-actions">
                <span class="societe-badge {{ $societe }}"><i class="fa-solid fa-building"></i> {{ $societeLabel }}</span>
                <a href="{{ route('suivi.index', ['societe' => $societe]) }}" class="btn-suivi">
                    <i class="fa-solid fa-table-list"></i> Suivi mensuel
                </a>
            </div>

            <div class="page-meta-row">
                <p class="page-sub">Totaux calculés selon les fichiers injectés par période (Année / Mois / Jour)</p>
                <span class="update-pill">
                    <span class="live-dot"></span>
                    @if($lastUpdated)
                        Dernière mise à jour : <b>{{ $lastUpdated->format('d/m/Y') }} à {{ $lastUpdated->format('H:i') }}</b>
                    @else
                        Aucun export importé
                    @endif
                </span>
            </div>
        </header>

        @if(session('success'))
            <div class="alert-bar success">
                <span><i class="fa-solid fa-circle-check" style="margin-right:8px;"></i>{{ session('success') }}</span>
                <button type="button" class="alert-dismiss" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert-bar error">
                <span><i class="fa-solid fa-triangle-exclamation" style="margin-right:8px;"></i>{{ session('error') }}</span>
                <button type="button" class="alert-dismiss" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert-bar error">
                <span><i class="fa-solid fa-triangle-exclamation" style="margin-right:8px;"></i>{{ $errors->first() }}</span>
                <button type="button" class="alert-dismiss" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <!-- BOUTON PERIODE : petit, en haut à droite au-dessus des cartes -->
        <div class="period-bar reveal">
            <button type="button" class="period-toggle" id="period-toggle" aria-expanded="false" aria-controls="period-dropdown">
                <i class="fa-regular fa-calendar"></i>
                <span id="period-toggle-label">Période</span>
                <i class="fa-solid fa-chevron-down period-chevron"></i>
            </button>

            <div class="period-dropdown" id="period-dropdown" hidden>
                @foreach($periodOptions as $po)
                    @php
                        $isInitialBtn = $requestedPeriod !== ''
                            ? ($po['key'] === $requestedPeriod)
                            : ($po['key'] === $defaultPeriodKey);
                    @endphp
                    <button type="button" class="period-btn {{ $isInitialBtn ? 'active' : '' }}" data-key="{{ $po['key'] }}">
                        {{ $po['label'] }}
                    </button>
                @endforeach
            </div>
            <span class="period-note" id="period-note"></span>
        </div>

        <!-- ROW 1: 3 TOTAL CARDS -->
        <section class="cards-3">
            @foreach($types as $type)
                @php
                    $batch = $latest->get($type);
                    $tot = $batch ? (float) $batch->total : 0.0;
                    $brut = $batch ? (float) $batch->total_brut : 0.0;
                @endphp
                <article class="dark-card summary-card js-tilt reveal" data-type="{{ $type }}" data-net="{{ $tot }}" data-brut="{{ $brut }}" style="--d: {{ $loop->index * 90 }}ms">
                    <span class="type-pill"><span class="type-dot"></span>{{ $type }}</span>
                    <div class="summary-clickable js-toggle-both-area" title="Cliquer pour afficher Total brut + Total net">
                        <div class="summary-label js-sum-label">TOTAL NET · Dernière période</div>
                        <div class="summary-amount"><span class="js-count js-sum-num" data-target="{{ round($tot, 2) }}">0,00</span><span class="currency">€</span></div>
                    </div>
                    <div class="summary-brut-panel" aria-hidden="true">
                        <div class="summary-brut-label js-sum-brut-label">TOTAL BRUT · Dernière période</div>
                        <div class="summary-brut-amount"><span class="js-sum-brut-num">{{ number_format($brut, 2, ',', ' ') }}</span><span class="currency">€</span></div>
                    </div>
                    <button type="button" class="btn-brut-toggle js-toggle-brut js-ripple"><i class="fa-regular fa-eye"></i><span>Brut + Net</span></button>
                </article>
            @endforeach
        </section>

        <!-- ROW 2: CONTRÔLE QUALITÉ & DELTA -->
        <div class="section-label reveal" style="--d: 80ms"><i class="fa-solid fa-calculator"></i><span>Contrôle qualité &amp; Delta</span></div>
        <section class="cards-3">
            @foreach($types as $type)
                @php
                    $batch = $latest->get($type);
                    $tot = $batch ? (float) $batch->total : 0.0;
                    $mat = $batch ? (float) ($batch->materiel ?? 0) : 0.0;
                    $totMinusMat = $tot - $mat;
                @endphp
                <article class="dark-card cq-card js-cq-card reveal" data-type="{{ $type }}" data-total="{{ $tot }}" data-materiel="{{ $mat }}" style="--d: {{ $loop->index * 100 }}ms">
                    <span class="type-pill"><span class="type-dot"></span>{{ $type }}</span>
                    @if($batch)
                        <form action="{{ route('exports.calc', $batch) }}" data-action-template="{{ route('exports.calc', ['batch' => '__BATCH__']) }}" method="POST" class="cq-form">
                            @csrf
                            <input type="hidden" name="period_key" class="js-period-key" value="">
                            <div class="cq-rows">
                                <div class="cq-row"><span class="cq-k">Totale</span><span class="cq-v js-cq-total">{{ number_format($tot, 2, ',', ' ') }} €</span></div>
                                @if($type === 'RACC')
                                    <div class="cq-row"><span class="cq-k">Matériel</span><span class="cq-v js-cq-mat">{{ number_format($mat, 2, ',', ' ') }} €</span></div>
                                    <div class="cq-row"><span class="cq-k">Totale − Matériel</span><span class="cq-v js-cq-net">{{ number_format($totMinusMat, 2, ',', ' ') }} €</span></div>
                                @endif
                                @if($type !== 'PRESTA')
                                    <div class="cq-row">
                                        <span class="cq-k">CQ (%)</span>
                                        @if($canCalc)
                                            <input type="text" name="cq" class="cq-input js-cq-in" value="" placeholder="0.00">
                                        @else
                                            <span class="cq-v js-cq-view">—</span>
                                        @endif
                                    </div>
                                    <div class="cq-row"><span class="cq-k">MT après CQ</span><span class="cq-v js-mt-cq">—</span></div>
                                @endif
                                <div class="cq-row">
                                    <span class="cq-k">MT facturé</span>
                                    @if($canCalc)
                                        <input type="text" name="mt_facture" class="cq-input js-mt-fac" value="" placeholder="0.00">
                                    @else
                                        <span class="cq-v js-fac-view">—</span>
                                    @endif
                                </div>
                            </div>
                            <div class="delta-box js-delta-box" style="margin-top:auto;">
                                <span class="delta-label">Delta</span>
                                <span class="delta-val js-delta-val muted">—</span>
                            </div>
                            @if($canCalc)
                                <button type="submit" class="btn-save js-ripple"><i class="fa-regular fa-floppy-disk"></i><span>Enregistrer</span></button>
                            @endif
                        </form>
                    @else
                        <div class="empty-card-msg">Aucun export <b>{{ $type }}</b> importé pour le calcul.</div>
                    @endif
                </article>
            @endforeach
        </section>

        <!-- ROW 3: BONUS -->
        <div class="section-label reveal" style="--d: 95ms"><i class="fa-solid fa-award"></i><span>Bonus</span></div>
        <section class="cards-3">
            @foreach($types as $type)
                @php
                    $batch = $latest->get($type);
                    $tot = $batch ? (float) $batch->total : 0.0;
                    $mat = $batch ? (float) ($batch->materiel ?? 0) : 0.0;
                    $totMinusMat = $tot - $mat;
                @endphp
                <article class="dark-card cq-card js-bonus-card reveal" data-type="{{ $type }}" data-total="{{ $tot }}" data-materiel="{{ $mat }}" style="--d: {{ $loop->index * 100 }}ms">
                    <span class="type-pill"><span class="type-dot"></span>Bonus {{ $type }}</span>
                    @if($batch)
                        <form action="{{ route('exports.bonus', $batch) }}" data-action-template="{{ route('exports.bonus', ['batch' => '__BATCH__']) }}" method="POST" class="cq-form">
                            @csrf
                            <input type="hidden" name="period_key" class="js-period-key" value="">
                            <div class="cq-rows">
                                <div class="cq-row"><span class="cq-k">Totale</span><span class="cq-v js-bonus-total">{{ number_format($tot, 2, ',', ' ') }} €</span></div>
                                @if($type === 'RACC')
                                    <div class="cq-row"><span class="cq-k">Matériel</span><span class="cq-v js-bonus-mat">{{ number_format($mat, 2, ',', ' ') }} €</span></div>
                                    <div class="cq-row"><span class="cq-k">Totale − Matériel</span><span class="cq-v js-bonus-net">{{ number_format($totMinusMat, 2, ',', ' ') }} €</span></div>
                                @endif
                                <div class="cq-row">
                                    <span class="cq-k">CQ réalisé (%)</span>
                                    @if($canCalc)
                                        <input type="text" name="bonus_cq" class="cq-input js-bonus-cq-in" value="" placeholder="0.00">
                                    @else
                                        <span class="cq-v js-bonus-cq-view">—</span>
                                    @endif
                                </div>
                                <div class="cq-row cq-row-realise">
                                    <span class="cq-k js-bonus-after-real-label">MT après CQ réalisé</span>
                                    <span class="cq-v js-bonus-after-real">—</span>
                                </div>
                                <div class="cq-row">
                                    <span class="cq-k">CQ base (%)</span>
                                    @if($canCalc)
                                        <input type="text" name="bonus_cq_base" class="cq-input js-bonus-base-in" value="90" placeholder="90">
                                    @else
                                        <span class="cq-v js-bonus-base-view">90,00 %</span>
                                    @endif
                                </div>
                                <div class="cq-row cq-row-base">
                                    <span class="cq-k js-bonus-after-base-label">MT après CQ 90%</span>
                                    <span class="cq-v js-bonus-after-base">—</span>
                                </div>
                            </div>

                            <div class="bonus-bottom">
                                <div class="bonus-box js-bonus-box muted">
                                    <span class="bonus-label"><i class="fa-solid fa-star"></i><span>Bonus</span></span>
                                    <span class="bonus-val js-bonus-val">—</span>
                                </div>
                                @if($canCalc)
                                    <button type="submit" class="btn-save js-ripple"><i class="fa-regular fa-floppy-disk"></i><span>Enregistrer</span></button>
                                @endif
                            </div>
                        </form>
                    @else
                        <div class="empty-card-msg">Aucun export <b>{{ $type }}</b> importé pour le calcul du bonus.</div>
                    @endif
                </article>
            @endforeach
        </section>

        @if($isAdmin)
            <section class="white-card import-card reveal" style="--d: 90ms">
                <div class="import-head">
                    <div class="import-title-wrap">
                        <span class="import-ico"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                        <h2 class="import-title">Importer un nouvel export</h2>
                    </div>
                    <span class="formats-pill">Formats acceptés : .xlsx, .xls, .csv, .txt</span>
                </div>
                <form id="import-form" action="{{ route('exports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="societe" value="{{ $societe }}">
                    <div class="import-grid">
                        <div>
                            <label class="field-label" for="export-type"><i class="fa-solid fa-tag"></i> Type d'export</label>
                            <select id="export-type" name="type" class="select-fx" required>
                                <option value="RACC" {{ old('type', 'RACC') === 'RACC' ? 'selected' : '' }}>RACC</option>
                                <option value="SAV" {{ old('type') === 'SAV' ? 'selected' : '' }}>SAV</option>
                                <option value="PRESTA" {{ old('type') === 'PRESTA' ? 'selected' : '' }}>PRESTA</option>
                            </select>
                        </div>
                        <div>
                            <label class="field-label" for="export-file"><i class="fa-regular fa-file"></i> Fichier à importer</label>
                            <div class="file-picker" id="file-picker">
                                <input type="file" id="export-file" name="file" accept=".xlsx,.xls,.csv,.txt" required>
                                <span class="file-btn-part">Choisir un fichier</span>
                                <span class="file-name-part" id="file-name-part">Aucun fichier choisi</span>
                                <span class="file-size-tag" id="file-size-tag"></span>
                            </div>
                        </div>
                        <div><button type="submit" class="btn-import js-ripple"><i class="fa-solid fa-upload"></i><span>Importer</span></button></div>
                    </div>
                </form>
            </section>
        @endif

        @if($isAdmin)
        <section class="white-card reveal" style="--d: 120ms">
            <div class="history-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="hist-search" placeholder="Rechercher un fichier...">
                </div>
                <div class="filter-group" id="hist-filters">
                    <button type="button" class="filter-pill active" data-filter="ALL">Tous</button>
                    <button type="button" class="filter-pill" data-filter="RACC">RACC</button>
                    <button type="button" class="filter-pill" data-filter="SAV">SAV</button>
                    <button type="button" class="filter-pill" data-filter="PRESTA">PRESTA</button>
                </div>
            </div>
            <div class="table-wrap">
                <table class="hist-table" id="hist-table">
                    <thead>
                        <tr>
                            <th>Fichier</th>
                            <th>Type</th>
                            <th>Date d'import</th>
                            <th class="num-col">Lignes</th>
                            <th class="num-col">Total net</th>
                            <th class="num-col">Total brut</th>
                            <th class="num-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $item)
                            <tr class="js-hist-row" data-row-type="{{ $item->type }}">
                                <td><div class="file-cell"><span class="file-badge-ico"><i class="fa-regular fa-file-lines"></i></span><span class="file-name-txt" title="{{ $item->original_filename }}">{{ $item->original_filename }}</span></div></td>
                                <td><span class="type-tag {{ $item->type }}">{{ $item->type }}</span></td>
                                <td><div class="date-main">{{ $item->created_at->format('d/m/Y') }}</div><div class="date-time">{{ $item->created_at->format('H:i') }}</div></td>
                                <td class="num-col">{{ number_format((int) $item->row_count, 0, ',', ' ') }}</td>
                                <td class="num-col num-bold">{{ number_format((float) $item->total, 2, ',', ' ') }} €</td>
                                <td class="num-col">{{ number_format((float) $item->total_brut, 2, ',', ' ') }} €</td>
                                <td>
                                    <div class="row-acts">
                                        <a href="{{ route('exports.show', $item) }}" class="act-btn" title="Voir les lignes"><i class="fa-regular fa-eye"></i></a>
                                        @if($isAdmin)
                                            <a href="{{ route('exports.original', $item) }}" class="act-btn" title="Télécharger original"><i class="fa-solid fa-download"></i></a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="text-align:center;padding:38px;color:var(--ink-400);">Aucun fichier importé pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($history->count() > 3 || $history->hasPages())
                <div class="hist-footer">
                    @if($history->count() > 3)
                        <button type="button" class="btn-more" id="hist-toggle-btn"><i class="fa-solid fa-angles-down"></i><span>Afficher tout l'historique</span></button>
                    @endif
                    @if($history->hasPages())
                        <div class="pager-row" id="hist-pager" @if($history->count() > 3) hidden @endif>
                            <span>{{ $history->firstItem() }}–{{ $history->lastItem() }} sur {{ $history->total() }} fichier(s)</span>
                            <div class="pager-links">
                                @if($history->onFirstPage())<span style="opacity:0.45;">‹ Préc.</span>@else<a href="{{ $history->previousPageUrl() }}">‹ Préc.</a>@endif
                                <span class="cur">{{ $history->currentPage() }} / {{ $history->lastPage() }}</span>
                                @if($history->hasMorePages())<a href="{{ $history->nextPageUrl() }}">Suiv. ›</a>@else<span style="opacity:0.45;">Suiv. ›</span>@endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </section>
        @endif

        <section class="dark-card chart-card reveal" data-type="CHART" id="chart-section" style="--d: 140ms">
            <div class="chart-head">
                <div class="chart-title-block">
                    <h2><i class="fa-solid fa-chart-area"></i> Évolution mensuelle par catégorie (M01 → M12)</h2>
                    <p>Comparez les courbes RACC, SAV et PRESTA sur les 12 mois ou filtrez par type d'export</p>
                </div>
                <div class="chart-controls">
                    <div class="chart-pills" id="chart-filter-pills">
                        <button type="button" class="chart-pill active" data-series="ALL">Tous</button>
                        <button type="button" class="chart-pill" data-series="RACC"><span class="swatch" style="background:#3b82f6;"></span> RACC</button>
                        <button type="button" class="chart-pill" data-series="SAV"><span class="swatch" style="background:#f59e0b;"></span> SAV</button>
                        <button type="button" class="chart-pill" data-series="PRESTA"><span class="swatch" style="background:#14b8a6;"></span> PRESTA</button>
                    </div>
                    <div class="chart-pills" id="chart-metric-pills">
                        <button type="button" class="chart-pill active" data-metric="total">Total net</button>
                        <button type="button" class="chart-pill" data-metric="brut">Total brut</button>
                    </div>
                    @if(count($chartYears) > 0)
                        <select id="chart-year-select" class="chart-select" aria-label="Année">
                            @foreach($chartYears as $yr)<option value="{{ $yr }}" {{ $yr === $defaultChartYear ? 'selected' : '' }}>{{ $yr }}</option>@endforeach
                        </select>
                    @endif
                </div>
            </div>
            <div class="chart-legend" id="chart-legend">
                <button type="button" class="legend-chip" data-toggle="RACC"><span class="legend-line" style="background:#3b82f6;box-shadow:0 0 8px #3b82f6;"></span><span>RACC</span><span class="legend-sum" data-sum="RACC">0 €</span></button>
                <button type="button" class="legend-chip" data-toggle="SAV"><span class="legend-line" style="background:#f59e0b;box-shadow:0 0 8px #f59e0b;"></span><span>SAV</span><span class="legend-sum" data-sum="SAV">0 €</span></button>
                <button type="button" class="legend-chip" data-toggle="PRESTA"><span class="legend-line" style="background:#14b8a6;box-shadow:0 0 8px #14b8a6;"></span><span>PRESTA</span><span class="legend-sum" data-sum="PRESTA">0 €</span></button>
            </div>
            <div class="chart-stage" id="chart-stage">
                <canvas id="evolution-chart"></canvas>
                <div class="chart-tooltip" id="chart-tooltip"></div>
            </div>
        </section>

    </main>

    <script>
    (function () {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fmt = (n) => new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n);
        const fmtPctLabel = (n) => {
            if (Math.abs(n - Math.round(n)) < 0.0001) return Math.round(n) + '%';
            return fmt(n) + '%';
        };
        const fmtCompact = (n) => {
            if (n >= 1000000) return (n / 1000000).toFixed(1).replace('.', ',') + ' M€';
            if (n >= 1000) return Math.round(n / 1000) + ' k€';
            return Math.round(n) + ' €';
        };
        const parseVal = (s) => {
            if (s === undefined || s === null) return null;
            const trimmed = String(s).trim();
            if (trimmed === '' || trimmed === '—') return null;
            const clean = trimmed.replace(/[\s\u00a0\u202f€%]/g, '').replace(',', '.');
            const n = parseFloat(clean);
            return Number.isFinite(n) ? n : null;
        };

        if (!reduced) {
            const canvas = document.getElementById('bg-canvas');
            const ctx = canvas.getContext('2d');
            const aura = document.getElementById('cursor-aura');
            let w, h, nodes = [], rings = [];
            const mouse = { x: -9999, y: -9999, active: false };

            function initCanvas() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
                const count = Math.min(55, Math.max(24, Math.floor((w * h) / 28000)));
                nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * w, y: Math.random() * h,
                    vx: (Math.random() - 0.5) * 0.36, vy: (Math.random() - 0.5) * 0.36,
                    r: Math.random() * 1.8 + 1.1
                }));
            }

            window.addEventListener('resize', initCanvas);
            initCanvas();

            window.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX; mouse.y = e.clientY; mouse.active = true;
                if (aura) { aura.style.opacity = '1'; aura.style.left = e.clientX + 'px'; aura.style.top = e.clientY + 'px'; }
            });
            window.addEventListener('mouseleave', () => { mouse.active = false; if (aura) aura.style.opacity = '0'; });
            window.addEventListener('click', (e) => { rings.push({ x: e.clientX, y: e.clientY, r: 4, a: 0.28 }); });

            function frame() {
                ctx.clearRect(0, 0, w, h);
                for (let i = rings.length - 1; i >= 0; i--) {
                    const ring = rings[i]; ring.r += 3.8; ring.a *= 0.93;
                    ctx.beginPath(); ctx.arc(ring.x, ring.y, ring.r, 0, Math.PI * 2);
                    ctx.strokeStyle = `rgba(37, 99, 235, ${ring.a})`; ctx.lineWidth = 1.4; ctx.stroke();
                    if (ring.a < 0.015) rings.splice(i, 1);
                }
                for (let i = 0; i < nodes.length; i++) {
                    const p = nodes[i]; p.x += p.vx; p.y += p.vy;
                    if (p.x < 0 || p.x > w) p.vx *= -1;
                    if (p.y < 0 || p.y > h) p.vy *= -1;
                    if (mouse.active) {
                        const dx = p.x - mouse.x; const dy = p.y - mouse.y; const dist = Math.hypot(dx, dy);
                        if (dist < 130 && dist > 1) {
                            const push = (130 - dist) / 130;
                            p.x += (dx / dist) * push * 1.1; p.y += (dy / dist) * push * 1.1;
                        }
                    }
                    ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(37, 99, 235, 0.26)'; ctx.fill();
                    for (let j = i + 1; j < nodes.length; j++) {
                        const q = nodes[j]; const d = Math.hypot(p.x - q.x, p.y - q.y);
                        if (d < 135) {
                            ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y);
                            ctx.strokeStyle = `rgba(59, 130, 246, ${(1 - d / 135) * 0.13})`; ctx.lineWidth = 1; ctx.stroke();
                        }
                    }
                    if (mouse.active) {
                        const dm = Math.hypot(p.x - mouse.x, p.y - mouse.y);
                        if (dm < 165) {
                            ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = `rgba(37, 99, 235, ${(1 - dm / 165) * 0.22})`; ctx.lineWidth = 1; ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(frame);
            }
            frame();
        }

        function runCountUp(el) {
            if (el.dataset.counted) return;
            el.dataset.counted = '1';
            const target = parseFloat(el.dataset.target || '0');
            if (reduced) { el.textContent = fmt(target); return; }
            const duration = 950; const start = performance.now();
            function step(now) {
                const p = Math.min(1, (now - start) / duration);
                const ease = 1 - Math.pow(1 - p, 3);
                el.textContent = fmt(target * ease);
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }

        let triggerChartAnim = null;
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('visible');
                entry.target.querySelectorAll('.js-count').forEach(runCountUp);
                if (entry.target.id === 'chart-section' && typeof triggerChartAnim === 'function') triggerChartAnim();
                io.unobserve(entry.target);
            });
        }, { threshold: 0.08 });
        document.querySelectorAll('.reveal').forEach((el) => io.observe(el));

        document.querySelectorAll('.dark-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect(); const x = e.clientX - r.left; const y = e.clientY - r.top;
                card.style.setProperty('--mx', x + 'px'); card.style.setProperty('--my', y + 'px');
                if (!reduced && card.classList.contains('js-tilt')) {
                    const rx = ((y / r.height) - 0.5) * -5; const ry = ((x / r.width) - 0.5) * 5;
                    card.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
                }
            });
            card.addEventListener('mouseleave', () => { card.style.transform = ''; });
        });

        // Bascule affichage Brut + Net sur les cartes totales
        document.querySelectorAll('.summary-card').forEach((card) => {
            const toggleBoth = () => {
                const active = card.classList.toggle('show-both');
                const btn = card.querySelector('.js-toggle-brut');
                if (btn) btn.classList.toggle('is-brut', active);
            };
            const btn = card.querySelector('.js-toggle-brut');
            const area = card.querySelector('.js-toggle-both-area');
            if (btn) btn.addEventListener('click', toggleBoth);
            if (area) area.addEventListener('click', toggleBoth);
        });

        // LOGIQUE DES BOUTONS DE PERIODE (chaque période garde ses propres CQ, MT facturé et Bonus)
        const periodBtns = document.querySelectorAll('.period-btn');
        const periodNote = document.getElementById('period-note');
        const periodToggleLabel = document.getElementById('period-toggle-label');
        const periodData = @json($periodData);

        let currentPeriodKey = null;

        function applyPeriod(key, btnLabel) {
            currentPeriodKey = key;
            if (periodToggleLabel) periodToggleLabel.textContent = btnLabel;

            document.querySelectorAll('.summary-card').forEach((card) => {
                const type = card.dataset.type;
                if (!card.dataset.net0) { card.dataset.net0 = card.dataset.net; card.dataset.brut0 = card.dataset.brut; }
                let net, brut;

                if (!key) {
                    net = parseFloat(card.dataset.net0 || '0');
                    brut = parseFloat(card.dataset.brut0 || '0');
                } else {
                    const d = (periodData[key] && periodData[key][type]) || { net: 0, brut: 0 };
                    net = d.net;
                    brut = d.brut;
                }

                card.dataset.net = net; card.dataset.brut = brut;
                const numEl = card.querySelector('.js-sum-num'); const label = card.querySelector('.js-sum-label');
                const brutNumEl = card.querySelector('.js-sum-brut-num'); const brutLabel = card.querySelector('.js-sum-brut-label');
                const amountWrap = card.querySelector('.summary-amount');

                amountWrap.classList.add('morphing');
                setTimeout(() => {
                    numEl.dataset.counted = '1'; numEl.textContent = fmt(net);
                    label.textContent = 'TOTAL NET · ' + btnLabel;
                    if (brutNumEl) brutNumEl.textContent = fmt(brut);
                    if (brutLabel) brutLabel.textContent = 'TOTAL BRUT · ' + btnLabel;
                    amountWrap.classList.remove('morphing');
                }, 170);
            });
            if (periodNote) periodNote.textContent = 'Totaux des cartes : ' + btnLabel;
            updateCqCards();
            updateBonusCards();
        }

        // Les cartes « Contrôle qualité & Delta » affichent uniquement les valeurs de la période sélectionnée
        function updateCqCards() {
            document.querySelectorAll('.js-cq-card').forEach((card) => {
                if (typeof card._recalc !== 'function') return;
                const type = card.dataset.type;
                if (card.dataset.total0 === undefined) { card.dataset.total0 = card.dataset.total; card.dataset.materiel0 = card.dataset.materiel; }

                let t = 0, m = 0, cqVal = null, facVal = null, batchId = null;
                if (!currentPeriodKey) {
                    t = parseFloat(card.dataset.total0 || '0');
                    m = parseFloat(card.dataset.materiel0 || '0');
                } else {
                    const d = (periodData[currentPeriodKey] && periodData[currentPeriodKey][type]) || {};
                    t = d.net || 0;
                    m = d.mat || 0;
                    cqVal = (d.cq !== undefined && d.cq !== null && d.cq !== '') ? d.cq : null;
                    facVal = (d.mt_facture !== undefined && d.mt_facture !== null && d.mt_facture !== '') ? d.mt_facture : null;
                    batchId = d.batch_id || null;
                }

                card.dataset.total = t;
                card.dataset.materiel = m;

                const setTxt = (sel, v) => { const e = card.querySelector(sel); if (e) e.textContent = fmt(v) + ' €'; };
                setTxt('.js-cq-total', t);
                setTxt('.js-cq-mat', m);
                setTxt('.js-cq-net', t - m);

                const form = card.querySelector('.cq-form');
                if (form) {
                    const periodInput = form.querySelector('.js-period-key');
                    if (periodInput) periodInput.value = currentPeriodKey || '';
                    if (batchId && form.dataset.actionTemplate) {
                        form.action = form.dataset.actionTemplate.replace('__BATCH__', String(batchId));
                    }
                    const saveBtn = form.querySelector('.btn-save');
                    if (saveBtn) {
                        saveBtn.disabled = !batchId;
                        saveBtn.style.opacity = batchId ? '' : '0.45';
                        saveBtn.style.cursor = batchId ? '' : 'not-allowed';
                    }
                }

                const cqIn = card.querySelector('.js-cq-in');
                const cqView = card.querySelector('.js-cq-view');
                if (cqIn) {
                    cqIn.value = cqVal !== null ? String(Number(cqVal).toFixed(2)).replace(/\.?0+$/, '') : '';
                }
                if (cqView) {
                    cqView.textContent = cqVal !== null ? fmt(Number(cqVal)) + ' %' : '—';
                }

                const facIn = card.querySelector('.js-mt-fac');
                const facView = card.querySelector('.js-fac-view');
                if (facIn) {
                    facIn.value = facVal !== null ? Number(facVal).toFixed(2) : '';
                }
                if (facView) {
                    facView.textContent = facVal !== null ? fmt(Number(facVal)) + ' €' : '—';
                }

                card._recalc(true);
            });
        }

        // Les 3 cartes « Bonus » se synchronisent avec la période sélectionnée
        function updateBonusCards() {
            document.querySelectorAll('.js-bonus-card').forEach((card) => {
                if (typeof card._recalc !== 'function') return;
                const type = card.dataset.type;
                if (card.dataset.total0 === undefined) { card.dataset.total0 = card.dataset.total; card.dataset.materiel0 = card.dataset.materiel; }

                let t = 0, m = 0, cqReal = null, cqBase = null, batchId = null;
                if (!currentPeriodKey) {
                    t = parseFloat(card.dataset.total0 || '0');
                    m = parseFloat(card.dataset.materiel0 || '0');
                } else {
                    const d = (periodData[currentPeriodKey] && periodData[currentPeriodKey][type]) || {};
                    t = d.net || 0;
                    m = d.mat || 0;
                    cqReal = (d.bonus_cq !== undefined && d.bonus_cq !== null && d.bonus_cq !== '') ? d.bonus_cq : null;
                    cqBase = (d.bonus_cq_base !== undefined && d.bonus_cq_base !== null && d.bonus_cq_base !== '') ? d.bonus_cq_base : null;
                    batchId = d.batch_id || null;
                }

                card.dataset.total = t;
                card.dataset.materiel = m;

                const setTxt = (sel, v) => { const e = card.querySelector(sel); if (e) e.textContent = fmt(v) + ' €'; };
                setTxt('.js-bonus-total', t);
                setTxt('.js-bonus-mat', m);
                setTxt('.js-bonus-net', t - m);

                const form = card.querySelector('.cq-form');
                if (form) {
                    const periodInput = form.querySelector('.js-period-key');
                    if (periodInput) periodInput.value = currentPeriodKey || '';
                    if (batchId && form.dataset.actionTemplate) {
                        form.action = form.dataset.actionTemplate.replace('__BATCH__', String(batchId));
                    }
                    const saveBtn = form.querySelector('.btn-save');
                    if (saveBtn) {
                        saveBtn.disabled = !batchId;
                        saveBtn.style.opacity = batchId ? '' : '0.45';
                        saveBtn.style.cursor = batchId ? '' : 'not-allowed';
                    }
                }

                const cqRealIn = card.querySelector('.js-bonus-cq-in');
                const cqRealView = card.querySelector('.js-bonus-cq-view');
                if (cqRealIn) {
                    cqRealIn.value = cqReal !== null ? String(Number(cqReal).toFixed(2)).replace(/\.?0+$/, '') : '';
                }
                if (cqRealView) {
                    cqRealView.textContent = cqReal !== null ? fmt(Number(cqReal)) + ' %' : '—';
                }

                const cqBaseIn = card.querySelector('.js-bonus-base-in');
                const cqBaseView = card.querySelector('.js-bonus-base-view');
                const effectiveBase = cqBase !== null ? Number(cqBase) : 90;
                if (cqBaseIn) {
                    cqBaseIn.value = String(effectiveBase.toFixed(2)).replace(/\.?0+$/, '');
                }
                if (cqBaseView) {
                    cqBaseView.textContent = fmt(effectiveBase) + ' %';
                }

                card._recalc(true);
            });
        }

        const periodToggle = document.getElementById('period-toggle');
        const periodDropdown = document.getElementById('period-dropdown');

        if (periodToggle && periodDropdown) {
            periodToggle.addEventListener('click', () => {
                const willOpen = periodDropdown.hidden;
                periodDropdown.hidden = !willOpen;
                periodToggle.classList.toggle('open', willOpen);
                periodToggle.setAttribute('aria-expanded', String(willOpen));
            });
        }

        // Calcul ROW 2 : Contrôle qualité & Delta
        document.querySelectorAll('.js-cq-card').forEach((card) => {
            const type = card.dataset.type;
            const cqIn = card.querySelector('.js-cq-in');
            const cqView = card.querySelector('.js-cq-view');
            const facIn = card.querySelector('.js-mt-fac');
            const facView = card.querySelector('.js-fac-view');
            const mtCqOut = card.querySelector('.js-mt-cq');
            const deltaVal = card.querySelector('.js-delta-val');
            const deltaBox = card.querySelector('.js-delta-box');

            function recalc(silent) {
                const total = parseFloat(card.dataset.total || '0');
                const mat = parseFloat(card.dataset.materiel || '0');
                const cq = cqIn ? parseVal(cqIn.value) : (cqView ? parseVal(cqView.textContent) : null);
                const fac = facIn ? parseVal(facIn.value) : (facView ? parseVal(facView.textContent) : null);

                let afterCq = null;
                if (type === 'PRESTA') {
                    afterCq = total;
                } else if (cq !== null) {
                    if (type === 'RACC') afterCq = ((total - mat) * (cq / 100)) + mat;
                    else if (type === 'SAV') afterCq = total * (cq / 100);
                }

                if (mtCqOut) {
                    if (afterCq === null) {
                        mtCqOut.textContent = '—';
                    } else {
                        mtCqOut.textContent = fmt(afterCq) + ' €';
                        if (silent !== true) {
                            mtCqOut.classList.add('bump');
                            clearTimeout(mtCqOut._t);
                            mtCqOut._t = setTimeout(() => mtCqOut.classList.remove('bump'), 260);
                        }
                    }
                }

                if (deltaVal) {
                    if (fac === null || afterCq === null) {
                        deltaVal.textContent = '—';
                        deltaVal.className = 'delta-val js-delta-val muted';
                    } else {
                        const delta = afterCq - fac;
                        deltaVal.textContent = fmt(delta) + ' €';
                        deltaVal.className = 'delta-val js-delta-val' + (delta < 0 ? ' neg' : '');
                        if (deltaBox && silent !== true) {
                            deltaBox.classList.remove('flash');
                            void deltaBox.offsetWidth;
                            deltaBox.classList.add('flash');
                        }
                    }
                }
            }

            if (cqIn) cqIn.addEventListener('input', () => recalc());
            if (facIn) facIn.addEventListener('input', () => recalc());
            card._recalc = recalc;
        });

        // Calcul ROW 3 : Bonus (RACC : ((MT-MAT)*CQ)+MAT | SAV & PRESTA : MT*CQ | Bonus = MT AP CQ réalisé - MT AP CQ base)
        document.querySelectorAll('.js-bonus-card').forEach((card) => {
            const type = card.dataset.type;
            const cqRealIn = card.querySelector('.js-bonus-cq-in');
            const cqRealView = card.querySelector('.js-bonus-cq-view');
            const cqBaseIn = card.querySelector('.js-bonus-base-in');
            const cqBaseView = card.querySelector('.js-bonus-base-view');
            const afterRealLabel = card.querySelector('.js-bonus-after-real-label');
            const afterRealOut = card.querySelector('.js-bonus-after-real');
            const afterBaseLabel = card.querySelector('.js-bonus-after-base-label');
            const afterBaseOut = card.querySelector('.js-bonus-after-base');
            const bonusBox = card.querySelector('.js-bonus-box');
            const bonusVal = card.querySelector('.js-bonus-val');

            function recalc(silent) {
                const total = parseFloat(card.dataset.total || '0');
                const mat = parseFloat(card.dataset.materiel || '0');
                const cqReal = cqRealIn ? parseVal(cqRealIn.value) : (cqRealView ? parseVal(cqRealView.textContent) : null);
                const cqBase = cqBaseIn ? parseVal(cqBaseIn.value) : (cqBaseView ? parseVal(cqBaseView.textContent) : 90);

                const calcAfter = (pct) => {
                    if (pct === null) return null;
                    return type === 'RACC'
                        ? ((total - mat) * (pct / 100)) + mat
                        : total * (pct / 100);
                };

                const afterReal = calcAfter(cqReal);
                const afterBase = calcAfter(cqBase);

                if (afterRealLabel) {
                    afterRealLabel.textContent = cqReal !== null ? 'MT après CQ ' + fmtPctLabel(cqReal) : 'MT après CQ réalisé';
                }
                if (afterRealOut) {
                    afterRealOut.textContent = afterReal === null ? '—' : fmt(afterReal) + ' €';
                }

                if (afterBaseLabel) {
                    afterBaseLabel.textContent = cqBase !== null ? 'MT après CQ ' + fmtPctLabel(cqBase) : 'MT après CQ base';
                }
                if (afterBaseOut) {
                    afterBaseOut.textContent = afterBase === null ? '—' : fmt(afterBase) + ' €';
                }

                let bonus = null;
                if (afterReal !== null && afterBase !== null) {
                    bonus = afterReal - afterBase;
                }

                if (bonusBox && bonusVal) {
                    if (bonus === null) {
                        bonusVal.textContent = '—';
                        bonusBox.className = 'bonus-box js-bonus-box muted';
                    } else {
                        bonusVal.textContent = fmt(bonus) + ' €';
                        bonusBox.className = 'bonus-box js-bonus-box' + (bonus < 0 ? ' neg' : '');
                        if (silent !== true) {
                            bonusBox.classList.remove('flash');
                            void bonusBox.offsetWidth;
                            bonusBox.classList.add('flash');
                        }
                    }
                }
            }

            if (cqRealIn) cqRealIn.addEventListener('input', () => recalc());
            if (cqBaseIn) cqBaseIn.addEventListener('input', () => recalc());
            card._recalc = recalc;
        });

        if (periodBtns.length > 0) {
            const initialBtn = document.querySelector('.period-btn.active') || periodBtns[0];
            applyPeriod(initialBtn.dataset.key, initialBtn.textContent.trim());

            periodBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    periodBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    applyPeriod(btn.dataset.key, btn.textContent.trim());

                    if (periodDropdown) periodDropdown.hidden = true;
                    if (periodToggle) {
                        periodToggle.classList.remove('open');
                        periodToggle.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        }

        document.querySelectorAll('.js-ripple').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                const r = btn.getBoundingClientRect(); const s = Math.max(r.width, r.height);
                const wave = document.createElement('span'); wave.className = 'ripple';
                wave.style.width = wave.style.height = s + 'px';
                wave.style.left = (e.clientX - r.left - s / 2) + 'px'; wave.style.top = (e.clientY - r.top - s / 2) + 'px';
                btn.appendChild(wave); setTimeout(() => wave.remove(), 620);
            });
        });

        const picker = document.getElementById('file-picker');
        const fileInput = document.getElementById('export-file');
        const namePart = document.getElementById('file-name-part');
        const sizeTag = document.getElementById('file-size-tag');
        const importForm = document.getElementById('import-form');
        const overlay = document.getElementById('loading-overlay');

        if (picker && fileInput) {
            const syncFile = () => {
                const f = fileInput.files && fileInput.files[0];
                if (!f) { namePart.textContent = 'Aucun fichier choisi'; namePart.classList.remove('has-file'); sizeTag.classList.remove('show'); return; }
                namePart.textContent = f.name; namePart.classList.add('has-file');
                const mb = f.size / (1024 * 1024);
                sizeTag.textContent = mb >= 1 ? mb.toFixed(1) + ' Mo' : Math.max(1, Math.round(f.size / 1024)) + ' Ko';
                sizeTag.classList.add('show');
            };
            fileInput.addEventListener('change', syncFile);
            ['dragenter', 'dragover'].forEach((ev) => { picker.addEventListener(ev, (e) => { e.preventDefault(); picker.classList.add('dragover'); }); });
            ['dragleave', 'drop'].forEach((ev) => { picker.addEventListener(ev, () => picker.classList.remove('dragover')); });
            picker.addEventListener('drop', (e) => { e.preventDefault(); if (e.dataTransfer.files && e.dataTransfer.files.length) { fileInput.files = e.dataTransfer.files; syncFile(); } });
        }
        if (importForm && overlay) {
            importForm.addEventListener('submit', () => {
                if (fileInput && fileInput.files && fileInput.files.length) {
                    overlay.classList.add('active');
                    const submitBtn = importForm.querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.disabled = true;
                }
            });

            window.addEventListener('pageshow', () => {
                overlay.classList.remove('active');
                const submitBtn = importForm.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = false;
            });
        }

        const rows = Array.from(document.querySelectorAll('.js-hist-row'));
        const searchIn = document.getElementById('hist-search');
        const filterBtns = document.querySelectorAll('#hist-filters .filter-pill');
        const toggleBtn = document.getElementById('hist-toggle-btn');
        const pager = document.getElementById('hist-pager');
        const LIMIT = 3; let activeType = 'ALL'; let expanded = false;
        function renderHistory() {
            const q = (searchIn ? searchIn.value : '').trim().toLowerCase();
            const isFiltering = activeType !== 'ALL' || q !== '';
            let shown = 0;
            rows.forEach((tr) => {
                const matchType = activeType === 'ALL' || tr.dataset.rowType === activeType;
                const matchText = !q || tr.textContent.toLowerCase().includes(q);
                const matches = matchType && matchText;
                if (!matches) { tr.style.display = 'none'; return; }
                if (!expanded && !isFiltering && shown >= LIMIT) tr.style.display = 'none';
                else tr.style.display = '';
                shown++;
            });
            if (toggleBtn) {
                toggleBtn.hidden = isFiltering || rows.length <= LIMIT;
                toggleBtn.classList.toggle('expanded', expanded);
                toggleBtn.querySelector('span').textContent = expanded ? 'Réduire l\'historique' : 'Afficher tout l\'historique';
            }
            if (pager) pager.hidden = !expanded && !isFiltering;
        }
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterBtns.forEach((b) => b.classList.remove('active')); btn.classList.add('active');
                activeType = btn.dataset.filter; renderHistory();
            });
        });
        if (searchIn) searchIn.addEventListener('input', renderHistory);
        if (toggleBtn) { toggleBtn.addEventListener('click', () => { expanded = !expanded; renderHistory(); }); }
        renderHistory();

        const chartData = @json($chartPayload);
        const chartCanvas = document.getElementById('evolution-chart');
        const chartStage = document.getElementById('chart-stage');
        const tooltip = document.getElementById('chart-tooltip');
        const yearSelect = document.getElementById('chart-year-select');
        const filterPills = document.querySelectorAll('#chart-filter-pills .chart-pill');
        const metricPills = document.querySelectorAll('#chart-metric-pills .chart-pill');
        const legendChips = document.querySelectorAll('#chart-legend .legend-chip');

        if (chartCanvas && chartStage) {
            const ctx = chartCanvas.getContext('2d');
            const MONTHS_SHORT = ['M01', 'M02', 'M03', 'M04', 'M05', 'M06', 'M07', 'M08', 'M09', 'M10', 'M11', 'M12'];
            const MONTHS_FULL = ['Mois 1 · Janvier', 'Mois 2 · Février', 'Mois 3 · Mars', 'Mois 4 · Avril', 'Mois 5 · Mai', 'Mois 6 · Juin', 'Mois 7 · Juillet', 'Mois 8 · Août', 'Mois 9 · Septembre', 'Mois 10 · Octobre', 'Mois 11 · Novembre', 'Mois 12 · Décembre'];
            const SERIES = [
                { key: 'RACC', color: '#3b82f6', glow: 'rgba(59, 130, 246, 0.55)', fillTop: 'rgba(59, 130, 246, 0.28)', fillBot: 'rgba(59, 130, 246, 0.0)' },
                { key: 'SAV', color: '#f59e0b', glow: 'rgba(245, 158, 11, 0.55)', fillTop: 'rgba(245, 158, 11, 0.25)', fillBot: 'rgba(245, 158, 11, 0.0)' },
                { key: 'PRESTA', color: '#14b8a6', glow: 'rgba(20, 184, 166, 0.55)', fillTop: 'rgba(20, 184, 166, 0.26)', fillBot: 'rgba(20, 184, 166, 0.0)' }
            ];
            let currentYear = yearSelect ? yearSelect.value : Object.keys(chartData)[0];
            let currentMetric = 'total';
            let visibleSeries = { RACC: true, SAV: true, PRESTA: true };
            let hoverIdx = -1; let animProgress = reduced ? 1 : 0; let animId = null;
            let layout = { w: 0, h: 0, padL: 78, padR: 26, padT: 26, padB: 48 };

            function getValues(key) {
                const yr = chartData[currentYear] || {}; const s = yr[key] || {};
                return Array.isArray(s[currentMetric]) ? s[currentMetric] : new Array(12).fill(0);
            }
            function updateLegendSums() {
                SERIES.forEach((s) => {
                    const sum = getValues(s.key).reduce((a, b) => a + b, 0);
                    const el = document.querySelector(`[data-sum="${s.key}"]`);
                    if (el) el.textContent = fmtCompact(sum);
                });
            }
            function syncLegendUI() {
                legendChips.forEach((chip) => { chip.classList.toggle('off', !visibleSeries[chip.dataset.toggle]); });
                const activeKeys = SERIES.filter((s) => visibleSeries[s.key]).map((s) => s.key);
                filterPills.forEach((p) => {
                    const target = p.dataset.series;
                    const isActive = (target === 'ALL' && activeKeys.length === 3) || (activeKeys.length === 1 && activeKeys[0] === target);
                    p.classList.toggle('active', isActive);
                });
            }
            function resizeChart() {
                const rect = chartStage.getBoundingClientRect(); const dpr = Math.min(window.devicePixelRatio || 1, 2);
                layout.w = Math.max(300, rect.width); layout.h = Math.max(240, rect.height);
                layout.padL = layout.w < 520 ? 58 : 78;
                chartCanvas.width = Math.round(layout.w * dpr); chartCanvas.height = Math.round(layout.h * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0); drawChart();
            }
            function niceMax(rawMax) {
                if (rawMax <= 0) return 1000;
                const exp = Math.floor(Math.log10(rawMax)); const base = Math.pow(10, exp); const norm = rawMax / base;
                let step = 1;
                if (norm <= 1.2) step = 1.2; else if (norm <= 1.5) step = 1.5; else if (norm <= 2) step = 2;
                else if (norm <= 2.5) step = 2.5; else if (norm <= 3) step = 3; else if (norm <= 4) step = 4;
                else if (norm <= 5) step = 5; else if (norm <= 6) step = 6; else if (norm <= 8) step = 8;
                else step = 10;
                return step * base;
            }
            function traceSmoothCurve(points, yBase, yTop) {
                ctx.moveTo(points[0].x, points[0].y);
                for (let i = 0; i < points.length - 1; i++) {
                    const p0 = points[i - 1] || points[i]; const p1 = points[i]; const p2 = points[i + 1]; const p3 = points[i + 2] || p2;
                    const clampY = (val) => Math.max(yTop, Math.min(yBase, val));
                    let cp1x = p1.x + (p2.x - p0.x) / 6; let cp1y = clampY(p1.y + (p2.y - p0.y) / 6);
                    let cp2x = p2.x - (p3.x - p1.x) / 6; let cp2y = clampY(p2.y - (p3.y - p1.y) / 6);
                    if (p1.val === 0 && p2.val === 0) { cp1y = yBase; cp2y = yBase; }
                    ctx.bezierCurveTo(cp1x, cp1y, cp2x, cp2y, p2.x, p2.y);
                }
            }
            function drawChart() {
                const { w, h, padL, padR, padT, padB } = layout;
                const plotW = w - padL - padR; const plotH = h - padT - padB; const yBase = padT + plotH;
                ctx.clearRect(0, 0, w, h);
                let rawMax = 0;
                SERIES.forEach((s) => { if (!visibleSeries[s.key]) return; getValues(s.key).forEach((v) => { if (v > rawMax) rawMax = v; }); });
                const maxY = niceMax(rawMax * 1.12);
                const xAt = (i) => padL + (plotW * i) / 11; const yAt = (v) => yBase - (v / maxY) * plotH;
                const ticks = 5;
                ctx.font = '600 11px "JetBrains Mono", monospace'; ctx.textAlign = 'right'; ctx.textBaseline = 'middle';
                for (let t = 0; t <= ticks; t++) {
                    const val = (maxY / ticks) * t; const y = yBase - (plotH / ticks) * t;
                    ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(w - padR, y);
                    ctx.strokeStyle = t === 0 ? 'rgba(148, 163, 184, 0.28)' : 'rgba(148, 163, 184, 0.1)'; ctx.lineWidth = 1; ctx.stroke();
                    ctx.fillStyle = '#7e96c4'; ctx.fillText(fmtCompact(val), padL - 10, y);
                }
                ctx.textAlign = 'center'; ctx.textBaseline = 'top';
                for (let i = 0; i < 12; i++) {
                    const x = xAt(i); const isHov = i === hoverIdx;
                    ctx.beginPath(); ctx.moveTo(x, padT); ctx.lineTo(x, yBase);
                    ctx.strokeStyle = isHov ? 'rgba(96, 165, 250, 0.35)' : 'rgba(148, 163, 184, 0.05)'; ctx.lineWidth = isHov ? 1.5 : 1; ctx.stroke();
                    ctx.font = isHov ? '800 12px "Inter", sans-serif' : '700 11.5px "Inter", sans-serif';
                    ctx.fillStyle = isHov ? '#ffffff' : '#93acd8'; ctx.fillText(MONTHS_SHORT[i], x, yBase + 14);
                }
                ctx.save(); ctx.beginPath(); ctx.rect(padL - 8, 0, (plotW + 16) * animProgress, h); ctx.clip();
                SERIES.forEach((s) => {
                    if (!visibleSeries[s.key]) return;
                    const vals = getValues(s.key); const pts = vals.map((v, i) => ({ x: xAt(i), y: yAt(v), val: v }));
                    const grad = ctx.createLinearGradient(0, padT, 0, yBase); grad.addColorStop(0, s.fillTop); grad.addColorStop(1, s.fillBot);
                    ctx.beginPath(); traceSmoothCurve(pts, yBase, padT);
                    ctx.lineTo(pts[pts.length - 1].x, yBase); ctx.lineTo(pts[0].x, yBase); ctx.closePath();
                    ctx.fillStyle = grad; ctx.fill();
                    ctx.save(); ctx.beginPath(); traceSmoothCurve(pts, yBase, padT);
                    ctx.strokeStyle = s.color; ctx.lineWidth = 2.8; ctx.shadowColor = s.glow; ctx.shadowBlur = 12; ctx.stroke();
                    ctx.restore();
                    pts.forEach((pt, idx) => {
                        const isHov = idx === hoverIdx;
                        if (pt.val === 0 && !isHov) return;
                        if (isHov) { ctx.beginPath(); ctx.arc(pt.x, pt.y, 9, 0, Math.PI * 2); ctx.fillStyle = s.fillTop; ctx.fill(); }
                        ctx.beginPath(); ctx.arc(pt.x, pt.y, isHov ? 5 : 3.6, 0, Math.PI * 2);
                        ctx.fillStyle = '#070e24'; ctx.fill(); ctx.lineWidth = 2.5; ctx.strokeStyle = s.color; ctx.stroke();
                    });
                });
                ctx.restore();
            }
            function startChartAnimation() {
                if (animId) cancelAnimationFrame(animId);
                if (reduced) { animProgress = 1; drawChart(); return; }
                animProgress = 0; const start = performance.now(); const duration = 780;
                function tick(now) {
                    const t = Math.min(1, (now - start) / duration); animProgress = 1 - Math.pow(1 - t, 3); drawChart();
                    if (t < 1) animId = requestAnimationFrame(tick);
                }
                animId = requestAnimationFrame(tick);
            }
            triggerChartAnim = startChartAnimation;
            function updateTooltip(idx, clientX, clientY) {
                if (idx < 0 || !tooltip) { if (tooltip) tooltip.classList.remove('show'); return; }
                const stageRect = chartStage.getBoundingClientRect(); let rowsHtml = ''; let sum = 0; let countVisible = 0;
                SERIES.forEach((s) => {
                    if (!visibleSeries[s.key]) return;
                    const v = getValues(s.key)[idx] || 0; sum += v; countVisible++;
                    rowsHtml += `<div class="tt-row"><span class="tt-name"><span style="width:8px;height:8px;border-radius:50%;background:${s.color};box-shadow:0 0 8px ${s.color};"></span>${s.key}</span><span class="tt-val">${fmt(v)} €</span></div>`;
                });
                const totalHtml = countVisible > 1 ? `<div class="tt-total"><span>Total cumulé</span><span>${fmt(sum)} €</span></div>` : '';
                tooltip.innerHTML = `<div class="tt-head">${MONTHS_FULL[idx]} ${currentYear}</div>${rowsHtml}${totalHtml}`;
                const relX = clientX - stageRect.left; const relY = clientY - stageRect.top;
                const ttW = tooltip.offsetWidth || 220; const ttH = tooltip.offsetHeight || 120;
                let left = relX + 16; if (left + ttW > stageRect.width - 10) left = relX - ttW - 16; left = Math.max(10, left);
                let top = relY - ttH / 2; top = Math.max(10, Math.min(stageRect.height - ttH - 10, top));
                tooltip.style.left = left + 'px'; tooltip.style.top = top + 'px'; tooltip.classList.add('show');
            }
            chartCanvas.addEventListener('mousemove', (e) => {
                const r = chartCanvas.getBoundingClientRect(); const mx = e.clientX - r.left;
                const plotW = layout.w - layout.padL - layout.padR; const ratio = (mx - layout.padL) / plotW;
                const idx = Math.max(0, Math.min(11, Math.round(ratio * 11)));
                if (idx !== hoverIdx) { hoverIdx = idx; drawChart(); }
                updateTooltip(idx, e.clientX, e.clientY);
            });
            chartCanvas.addEventListener('mouseleave', () => { hoverIdx = -1; drawChart(); if (tooltip) tooltip.classList.remove('show'); });
            filterPills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    const target = pill.dataset.series;
                    if (target === 'ALL') visibleSeries = { RACC: true, SAV: true, PRESTA: true };
                    else visibleSeries = { RACC: target === 'RACC', SAV: target === 'SAV', PRESTA: target === 'PRESTA' };
                    syncLegendUI(); startChartAnimation();
                });
            });
            legendChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    const k = chip.dataset.toggle;
                    const activeCount = Object.values(visibleSeries).filter(Boolean).length;
                    if (visibleSeries[k] && activeCount === 1) return;
                    visibleSeries[k] = !visibleSeries[k]; syncLegendUI(); startChartAnimation();
                });
            });
            metricPills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    metricPills.forEach((p) => p.classList.remove('active')); pill.classList.add('active');
                    currentMetric = pill.dataset.metric; updateLegendSums(); startChartAnimation();
                });
            });
            if (yearSelect) { yearSelect.addEventListener('change', () => { currentYear = yearSelect.value; updateLegendSums(); startChartAnimation(); }); }
            updateLegendSums(); syncLegendUI(); resizeChart();
            if (typeof ResizeObserver !== 'undefined') new ResizeObserver(resizeChart).observe(chartStage);
            else window.addEventListener('resize', resizeChart);
        }
    })();
    </script>
</body>
</html>