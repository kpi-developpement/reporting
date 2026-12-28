<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pénalités {{ $entrepriseLabel }} · {{ $selectedMoisLabel ?: 'Suivi' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg: #eef3fb;
            --white: #ffffff;
            --surface-soft: #f8faff;

            --ink-900: #09132b;
            --ink-700: #1e2f52;
            --ink-500: #52658a;
            --ink-400: #7587a8;

            --line: #e2e8f4;
            --line-strong: #cbd5e8;

            --navy: #0a1f52;
            --navy-2: #16337a;
            --blue: #1d4ed8;
            --blue-50: #edf3ff;
            --blue-100: #d5e3ff;

            --green: #047857;
            --green-accent: #059669;
            --green-soft: #e9f8f2;
            --green-line: #6ee7b7;

            --amber: #b45309;
            --amber-soft: #fffbeb;
            --amber-line: #fcd34d;

            --rose: #be123c;
            --rose-soft: #fff1f2;
            --rose-line: #fda4af;

            --purple: #6d28d9;
            --purple-soft: #f5f3ff;
            --purple-line: #c4b5fd;

            --shadow-card: 0 14px 32px -22px rgba(10, 31, 82, 0.24), 0 2px 6px -2px rgba(10, 31, 82, 0.05);
            --shadow-pop: 0 24px 50px -14px rgba(10, 31, 82, 0.28);
        }

        *, *::before, *::after { box-sizing: border-box; }
        [hidden] { display: none !important; }

        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 500;
            font-size: 13.5px;
            line-height: 1.4;
            -webkit-font-smoothing: antialiased;
        }

        .bg-aura {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(950px 520px at 4% -6%, rgba(59, 130, 246, 0.14), transparent 60%),
                radial-gradient(880px 540px at 98% 4%, rgba(56, 189, 248, 0.14), transparent 58%),
                radial-gradient(820px 500px at 96% 100%, rgba(16, 185, 129, 0.08), transparent 60%);
        }

        .wrap {
            position: relative;
            z-index: 2;
            max-width: 1560px;
            margin: 0 auto;
            padding: 14px 20px 56px;
        }

        /* Alerts */
        .alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 14px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .alert-body { display: inline-flex; align-items: center; gap: 9px; min-width: 0; }
        .alert-ok { background: var(--green-soft); border: 1.5px solid var(--green-line); color: #065f46; }
        .alert-err { background: var(--rose-soft); border: 1.5px solid var(--rose-line); color: #9f1239; }
        .alert-close {
            border: 0;
            background: transparent;
            color: inherit;
            opacity: 0.65;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 6px;
        }
        .alert-close:hover { opacity: 1; background: rgba(0, 0, 0, 0.06); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border-radius: 10px;
            text-decoration: none;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .btn-sm { height: 34px; padding: 0 12px; font-size: 12px; border-radius: 9px; }

        .btn-white {
            border: 1px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
        }
        .btn-white:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }

        .btn-soft {
            border: 1px solid var(--line);
            background: #f8faff;
            color: var(--ink-700);
        }
        .btn-soft:hover { border-color: var(--blue-100); background: var(--blue-50); color: var(--blue); }

        .btn-navy {
            border: 0;
            background: linear-gradient(135deg, var(--navy), var(--navy-2));
            color: #fff;
            box-shadow: 0 8px 18px -12px rgba(10, 31, 82, 0.7);
        }
        .btn-navy:hover { filter: brightness(1.08); }

        .btn-green {
            border: 0;
            background: linear-gradient(135deg, #047857, #10b981);
            color: #fff;
            box-shadow: 0 8px 20px -10px rgba(4, 120, 87, 0.7);
        }
        .btn-green:hover { filter: brightness(1.06); }

        .btn-danger {
            border: 1px solid #fecdd3;
            background: var(--rose-soft);
            color: var(--rose);
        }
        .btn-danger:hover { background: var(--rose); border-color: var(--rose); color: #fff; }

        /* -------------------------------------------------------------- */
        /*  1. Hero Header Card                                           */
        /* -------------------------------------------------------------- */
        .hero-card {
            position: relative;
            z-index: 30;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 16px 22px;
            margin-bottom: 16px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(219, 227, 242, 0.95);
            border-radius: 18px;
            box-shadow: var(--shadow-card);
            backdrop-filter: blur(8px);
        }
        .hero-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .co-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue);
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .co-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        .hero-left h1 {
            margin: 0;
            font-size: clamp(20px, 1.8vw, 24px);
            font-weight: 800;
            letter-spacing: -0.45px;
            color: var(--ink-900);
            line-height: 1.2;
        }
        .hero-left h1 span { color: var(--blue); }
        .hero-left p {
            margin: 4px 0 0;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--ink-500);
        }
        .tools {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .tool-sep {
            width: 1px;
            height: 24px;
            background: var(--line-strong);
            margin: 0 2px;
        }

        /* Period selector */
        .period-wrap { position: relative; display: inline-block; }
        .period-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px -10px rgba(29, 78, 216, 0.75);
        }
        .period-btn:hover { filter: brightness(1.06); }
        .period-btn .chev { font-size: 10px; transition: transform 0.18s ease; }
        .period-wrap.open .chev { transform: rotate(180deg); }
        .period-pop {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            z-index: 1000;
            width: 380px;
            max-width: calc(100vw - 32px);
            padding: 12px;
            background: var(--white);
            border: 1px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: var(--shadow-pop);
        }
        .period-wrap.open .period-pop {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(105px, 1fr));
            gap: 8px;
        }
        .m-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 10px;
            border-radius: 9px;
            border: 1px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
            text-decoration: none;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 700;
        }
        .m-pill:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }
        .m-pill.active { background: var(--blue); border-color: var(--blue); color: #fff; }

        /* Import drawer */
        .imp-card {
            position: relative;
            z-index: 25;
            display: none;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            margin-bottom: 16px;
            background: var(--white);
            border: 1px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: var(--shadow-card);
        }
        .imp-card.show { display: flex; }
        .imp-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink-500);
        }
        .imp-label i { color: var(--blue); }
        .imp-card input[type=file],
        .imp-card input[type=month],
        .imp-card select {
            height: 35px;
            padding: 4px 10px;
            border-radius: 9px;
            border: 1px solid var(--line-strong);
            background: var(--surface-soft);
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            outline: none;
        }
        .imp-card select:focus,
        .imp-card input[type=month]:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1);
        }
        .imp-hint { margin-left: auto; font-size: 12px; color: var(--ink-400); }

        /* -------------------------------------------------------------- */
        /*  2. Three Summary Cards Row                                    */
        /* -------------------------------------------------------------- */
        .summary-grid {
            position: relative;
            z-index: 20;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }
        .s-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            padding: 18px 20px 18px 24px;
            background: var(--white);
            border: 1px solid rgba(219, 227, 242, 0.95);
            border-radius: 18px;
            box-shadow: var(--shadow-card);
        }
        .s-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4.5px;
            border-radius: 18px 0 0 18px;
            background: var(--c, var(--blue));
        }
        .s-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }
        .s-card-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: var(--ink-500);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .s-icon {
            display: inline-grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--icon-bg, var(--blue-50));
            color: var(--c, var(--blue));
            font-size: 13px;
            flex-shrink: 0;
        }
        .s-value {
            margin: 2px 0 8px;
            font-size: clamp(24px, 2vw, 30px);
            font-weight: 800;
            letter-spacing: -0.6px;
            font-variant-numeric: tabular-nums;
            line-height: 1.1;
            color: var(--ink-900);
            white-space: nowrap;
            transform-origin: left center;
        }
        .s-value.sm {
            margin: 10px 0 4px;
            font-size: clamp(20px, 1.65vw, 24px);
        }
        .s-value i {
            font-style: normal;
            font-size: 0.62em;
            font-weight: 700;
            margin-left: 4px;
            color: var(--ink-500);
        }
        .s-sub {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink-500);
        }
        .brut-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: var(--ink-700);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .cat-select {
            width: 100%;
            height: 36px;
            padding: 0 34px 0 12px;
            border-radius: 10px;
            border: 1px solid var(--line-strong);
            background-color: #fbfdff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475b82' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 11px center;
            appearance: none;
            -webkit-appearance: none;
            color: var(--ink-900);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .cat-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1);
            background-color: var(--white);
        }

        /* File chip inside Card 3 */
        .file-chip-full {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            min-width: 0;
            padding: 9px 12px;
            margin-bottom: 12px;
            border-radius: 11px;
            background: linear-gradient(135deg, #0a1f52, #122c6b);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }
        .file-chip-full > i { color: #34d399; font-size: 14px; flex-shrink: 0; }
        .file-chip-name {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .file-chip-full .badge {
            flex-shrink: 0;
            padding: 2px 8px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.14);
            color: #fde68a;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
        }
        .s-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .s-actions form { margin: 0; }

        /* Dropdowns (Export / Colonnes / Supprimer) */
        .exp { position: relative; }
        .exp summary { list-style: none; }
        .exp summary::-webkit-details-marker { display: none; }
        .exp-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            z-index: 200;
            min-width: 255px;
            max-height: 60vh;
            overflow-y: auto;
            padding: 6px;
            background: var(--white);
            border: 1px solid var(--line-strong);
            border-radius: 13px;
            box-shadow: var(--shadow-pop);
        }
        .exp-menu.left { left: 0; right: auto; }
        .exp-menu a,
        .exp-menu button.exp-item {
            display: block;
            width: 100%;
            text-align: left;
            border: 0;
            background: transparent;
            padding: 9px 11px;
            border-radius: 8px;
            color: var(--ink-900);
            text-decoration: none;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.14s ease, color 0.14s ease;
        }
        .exp-menu a:hover,
        .exp-menu button.exp-item:hover { background: var(--blue-50); color: var(--blue); }
        .exp-menu a i,
        .exp-menu button.exp-item i { width: 18px; color: var(--blue); }
        .exp-menu button.exp-item.danger i { color: var(--rose); }
        .exp-menu button.exp-item.danger:hover { background: var(--rose-soft); color: var(--rose); }
        .exp-menu small {
            display: block;
            margin: 2px 0 0 18px;
            color: var(--ink-400);
            font-size: 11px;
            font-weight: 500;
        }
        .col-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink-700);
            cursor: pointer;
            transition: background 0.14s ease;
        }
        .col-item:hover { background: var(--blue-50); color: var(--ink-900); }
        .col-item input { width: 15px; height: 15px; accent-color: var(--blue); flex-shrink: 0; }
        .col-sep { height: 1px; background: var(--line); margin: 5px 6px; }

        /* -------------------------------------------------------------- */
        /*  3. Unified Main Table Panel                                   */
        /* -------------------------------------------------------------- */
        .main-panel {
            position: relative;
            z-index: 10;
            background: var(--white);
            border: 1px solid rgba(219, 227, 242, 0.95);
            border-radius: 18px;
            box-shadow: var(--shadow-card);
        }

        /* Tabs row */
        .panel-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 14px 18px;
            border-bottom: 1px solid #edf2f9;
        }
        .file-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: var(--white);
            color: var(--ink-700);
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 700;
        }
        .file-tab:hover { border-color: var(--blue-100); background: var(--blue-50); color: var(--blue); }
        .file-tab.active { background: var(--navy); border-color: var(--navy); color: #fff; }
        .file-tab .badge {
            padding: 1px 7px;
            border-radius: 6px;
            background: var(--blue-50);
            color: var(--blue);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
        }
        .file-tab.active .badge { background: rgba(255, 255, 255, 0.18); color: #fde68a; }

        /* Export comments strip inside panel */
        .exp-strip {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin: 12px 18px 0;
            padding: 10px 14px;
            background: #f5f9ff;
            border: 1px solid var(--blue-100);
            border-radius: 12px;
        }
        .exp-strip strong {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--navy);
        }
        .exp-strip strong i { color: var(--blue); }
        .exp-strip input[type=file] {
            height: 33px;
            padding: 3px 9px;
            border: 1px solid var(--line-strong);
            border-radius: 8px;
            background: var(--white);
            color: var(--ink-700);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
        }
        .exp-strip .info { font-size: 12px; font-weight: 500; color: var(--ink-500); }
        .exp-strip .info b { color: var(--green); font-family: 'JetBrains Mono', monospace; font-weight: 700; }

        /* Search toolbar */
        .panel-toolbar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 12px 18px 10px;
        }
        .s-input-wrap { position: relative; flex: 1 1 260px; min-width: 210px; }
        .s-input-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12.5px;
            color: var(--ink-400);
            pointer-events: none;
        }
        .s-input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 34px;
            border-radius: 10px;
            border: 1px solid var(--line-strong);
            background: var(--surface-soft);
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .s-input:focus { border-color: var(--blue); background: var(--white); box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1); }
        .s-select {
            height: 36px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1px solid var(--line-strong);
            background: var(--surface-soft);
            color: var(--ink-700);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .s-select:focus { border-color: var(--blue); background: var(--white); box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1); }

        /* Active filter chips & top bar above table */
        .chips {
            display: none;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin: 0 18px 8px;
            padding: 8px 12px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            color: var(--navy);
        }
        .chips.show { display: flex; }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--white);
            border: 1px solid var(--blue-100);
        }
        .chip button {
            border: 0;
            background: none;
            cursor: pointer;
            color: var(--rose);
            font-size: 11px;
            font-weight: 800;
            padding: 0 2px;
        }

        /* Bulk comment bar (Toutes les feuilles éditables) */
        .bulk-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin: 0 18px 10px;
            padding: 10px 14px;
            background: linear-gradient(135deg, #f5f3ff 0%, #eff6ff 100%);
            border: 1.5px solid #c7d2fe;
            border-radius: 12px;
        }
        .bulk-title {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--navy);
            white-space: nowrap;
        }
        .bulk-title i { color: var(--purple); }
        .bulk-count {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--white);
            border: 1px solid #c7d2fe;
            color: var(--purple);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .bulk-bar select,
        .bulk-bar input[type=text] {
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--line-strong);
            border-radius: 9px;
            background: var(--white);
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            outline: none;
        }
        .bulk-bar input[type=text] {
            flex: 1 1 240px;
            min-width: 190px;
            font-weight: 500;
        }
        .bulk-bar select:focus,
        .bulk-bar input[type=text]:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.1);
        }
        .bulk-clear-lbl {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--ink-500);
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }
        .bulk-clear-lbl input { accent-color: var(--purple); width: 14px; height: 14px; }

        .tbl-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 2px 18px 11px;
        }
        .hint {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--ink-400);
        }
        .hint i { color: var(--blue); opacity: 0.75; margin: 0 2px; }

        .tbl-save-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-left: auto;
        }
        .save-status {
            font-size: 12px;
            font-weight: 700;
            color: var(--ink-500);
            white-space: nowrap;
        }
        .save-status.ok { color: var(--green); }
        .save-status.err { color: var(--rose); }

        .btn-save-top {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 34px;
            padding: 0 15px;
            border-radius: 10px;
            border: 1px solid var(--line-strong);
            background: #f1f5f9;
            color: var(--ink-400);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: not-allowed;
            white-space: nowrap;
        }
        .btn-save-top.dirty {
            border: 0;
            background: linear-gradient(135deg, #047857, #10b981);
            color: #fff;
            cursor: pointer;
            box-shadow: 0 8px 18px -10px rgba(4, 120, 87, 0.85);
        }
        .btn-save-top.dirty:hover { filter: brightness(1.06); }
        .save-badge {
            display: inline-grid;
            place-items: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.24);
            color: #fef3c7;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 800;
        }

        /* Table wrapper */
        .tbl-card {
            border-top: 1px solid var(--line);
            overflow: auto;
            max-height: 66vh;
        }
        .tbl-card.no-pag { border-radius: 0 0 18px 18px; }
        .tbl-card.is-loading { opacity: 0.45; pointer-events: none; }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-variant-numeric: tabular-nums;
        }
        thead th {
            position: sticky;
            top: 0;
            z-index: 20;
            padding: 10px 12px;
            background: linear-gradient(180deg, #f9fbff, #eef3fc);
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
            border-bottom: 2px solid var(--line-strong);
            border-right: 1px solid #e6ecf7;
        }
        thead th:last-child { border-right: 0; }
        thead th.col-idx {
            left: 0;
            z-index: 30;
            width: 52px;
            min-width: 52px;
            text-align: center;
            border-right: 1px solid var(--line-strong);
        }
        thead th.col-idx.has-chk {
            width: 78px;
            min-width: 78px;
        }
        .idx-chk-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .idx-chk-wrap input[type=checkbox] {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--purple);
            cursor: pointer;
        }
        thead th.th-cm { min-width: 350px; }
        thead th.th-eps { min-width: 180px; }
        thead th.hl-green { background: linear-gradient(180deg, #ecfdf5, #d1fae5); color: var(--green); border-bottom-color: var(--green-line); }
        thead th.hl-blue { background: linear-gradient(180deg, #eff6ff, #dbeafe); color: var(--blue); border-bottom-color: #93c5fd; }
        thead th.hl-amber { background: linear-gradient(180deg, #fffbeb, #fef3c7); color: var(--amber); border-bottom-color: var(--amber-line); }
        thead th.hl-purple { background: linear-gradient(180deg, #f5f3ff, #ede9fe); color: var(--purple); border-bottom-color: var(--purple-line); }

        thead th.movable { cursor: grab; user-select: none; }
        thead th.dragging { opacity: 0.4; cursor: grabbing; }
        thead th.drop-l { box-shadow: inset 4px 0 0 var(--blue); }
        thead th.drop-r { box-shadow: inset -4px 0 0 var(--blue); }

        .th-inner { display: flex; align-items: center; gap: 5px; }
        .th-grip { font-size: 9px; color: var(--ink-400); opacity: 0.45; flex-shrink: 0; }
        .th-t { flex: 1; min-width: 0; }
        .th-actions { display: inline-flex; align-items: center; gap: 3px; flex-shrink: 0; }
        .th-btn {
            display: inline-grid;
            place-items: center;
            width: 20px;
            height: 20px;
            padding: 0;
            border: 1px solid rgba(192, 205, 230, 0.9);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--ink-500);
            cursor: pointer;
            font-size: 9px;
        }
        .th-btn:hover { background: var(--blue-50); color: var(--blue); border-color: var(--blue); }
        .th-f.on { background: var(--blue); border-color: var(--blue); color: #fff; }
        .th-h { opacity: 0.55; }
        .th-h:hover { opacity: 1; background: var(--rose-soft); color: var(--rose); border-color: var(--rose-line); }

        tbody td {
            padding: 8px 12px;
            border-bottom: 1px solid #edf1f8;
            border-right: 1px solid #f2f5fb;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--ink-900);
            white-space: nowrap;
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            background: var(--white);
            vertical-align: middle;
        }
        tbody td:last-child { border-right: 0; }
        tbody tr:nth-child(even) td { background: #fafcff; }
        tbody tr:hover td { background: #eef4ff; }
        tbody tr.is-selected td { background: #f3f0ff; }
        tbody tr.is-dirty td { background: #fffbeb !important; }
        tbody tr.is-dirty td.num-row { color: var(--amber); font-weight: 800; }

        td.num-row {
            position: sticky;
            left: 0;
            z-index: 10;
            width: 52px;
            min-width: 52px;
            max-width: 52px;
            text-align: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-400);
            border-right: 1px solid var(--line);
        }
        td.num-row.has-chk {
            width: 78px;
            min-width: 78px;
            max-width: 78px;
            padding: 8px 6px;
        }
        td.kyn-c {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 700;
            color: var(--purple);
        }
        td.cm-exp {
            min-width: 150px;
            max-width: 300px;
            color: var(--ink-700);
            background: #f5f9ff;
        }
        tbody tr:hover td.cm-exp { background: #e8f1ff; }
        td.num-main {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--green);
            background: #f6fdf9;
            text-align: right;
        }
        tbody tr:hover td.num-main { background: #e6f9f0; }
        td.num-final {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--amber);
            background: #fffdf2;
            text-align: right;
        }
        tbody tr:hover td.num-final { background: #fef6d4; }
        td.num-fin {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12.5px;
            font-weight: 800;
            color: #065f46;
            background: #ecfdf5;
            text-align: right;
        }
        tbody tr:hover td.num-fin { background: #d1fae5; }
        td.q { color: #94a3b8; text-align: center; font-weight: 700; }
        td.cm-cell {
            min-width: 350px;
            max-width: none;
            overflow: visible;
            padding: 6px 10px;
        }
        td.eps-cell {
            min-width: 180px;
            max-width: none;
            overflow: visible;
            padding: 6px 10px;
            background: #faf8ff;
        }
        tbody tr:hover td.eps-cell { background: #f1ecff; }
        .eps-inp {
            width: 100%;
            min-width: 155px;
            height: 30px;
            padding: 0 8px;
            border: 1px solid var(--purple-line);
            border-radius: 8px;
            background: var(--white);
            color: var(--ink-900);
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .eps-inp:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 2.5px rgba(109, 40, 217, 0.14);
        }
        .eps-inp[readonly] {
            background: #f3f6fb;
            border-color: var(--line-strong);
            color: var(--ink-500);
            cursor: default;
        }

        /* Comment inline editor */
        .cm {
            display: flex;
            align-items: center;
            gap: 6px;
            width: 100%;
            min-width: 326px;
        }
        .cm select,
        .cm input {
            height: 30px;
            padding: 0 8px;
            border: 1px solid var(--line-strong);
            border-radius: 8px;
            background: var(--white);
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .cm select { flex-shrink: 0; width: 112px; cursor: pointer; }
        .cm input { flex: 1; min-width: 170px; font-weight: 500; }
        .cm select:focus,
        .cm input:focus { border-color: var(--blue); box-shadow: 0 0 0 2.5px rgba(29, 78, 216, 0.12); }
        .cm select:disabled,
        .cm input[readonly] { background: #f3f6fb; color: var(--ink-500); cursor: default; }
        .cm select.st-valide { background: #e6f7f1; border-color: var(--green-line); color: var(--green); }
        .cm select.st-contestable { background: var(--rose-soft); border-color: var(--rose-line); color: var(--rose); }

        .cm-state {
            width: 18px;
            text-align: center;
            flex-shrink: 0;
            font-size: 12px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .cm-state.saving { opacity: 1; color: var(--blue); }
        .cm-state.saved { opacity: 1; color: var(--green); }
        .cm-state.error { opacity: 1; color: var(--rose); }

        td.etat-cell { min-width: 130px; overflow: visible; padding: 6px 10px; }
        .etat-sel {
            width: 100%;
            height: 30px;
            padding: 0 8px;
            border: 1px solid var(--line-strong);
            border-radius: 8px;
            background: var(--white);
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .etat-sel:disabled { background: #f3f6fb; color: var(--ink-400); cursor: default; }
        .etat-sel.et-accepte { background: #e6f7f1; border-color: var(--green-line); color: var(--green); }
        .etat-sel.et-refuse { background: var(--rose-soft); border-color: var(--rose-line); color: var(--rose); }
        td.num-part {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            color: var(--blue);
            text-align: right;
        }

        /* Column filter popover */
        #fpop {
            position: fixed;
            z-index: 3000;
            display: none;
            width: 310px;
            max-width: calc(100vw - 16px);
            padding: 12px;
            background: var(--white);
            border: 1px solid var(--line-strong);
            border-radius: 15px;
            box-shadow: var(--shadow-pop);
        }
        #fpop h4 {
            margin: 0 0 8px;
            font-size: 11.5px;
            font-weight: 800;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        #fpop input[type=text] {
            width: 100%;
            height: 33px;
            padding: 0 10px;
            margin-bottom: 6px;
            border: 1px solid var(--line-strong);
            border-radius: 8px;
            background: var(--surface-soft);
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            outline: none;
        }
        #fpop input[type=text]:focus { border-color: var(--blue); background: var(--white); }
        #fpop .fl {
            max-height: 220px;
            overflow-y: auto;
            padding: 4px;
            margin: 4px 0 6px;
            border: 1px solid var(--line);
            border-radius: 9px;
        }
        #fpop .fl label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-700);
            cursor: pointer;
        }
        #fpop .fl label:hover { background: var(--blue-50); }
        #fpop .fl label.hide { display: none; }
        #fpop .fl input { width: 14px; height: 14px; accent-color: var(--blue); flex-shrink: 0; }
        #fpop .fl .v { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #fpop .fl .n { color: var(--ink-400); font-family: 'JetBrains Mono', monospace; font-size: 11px; }
        #fpop .f-note { min-height: 14px; margin-bottom: 6px; font-size: 11px; font-weight: 500; color: var(--ink-400); }
        #fpop .fa { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        #fpop .lk {
            margin-right: 10px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--blue);
            cursor: pointer;
        }
        #fpop .lk:hover { text-decoration: underline; }
        .f-msg { padding: 10px; font-size: 12px; font-weight: 500; color: var(--ink-400); }
        .f-msg.err { color: var(--rose); }

        /* Pagination inside main panel */
        .pag-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 12px 18px;
            border-top: 1px solid #edf2f9;
            background: #fcfdff;
            border-radius: 0 0 18px 18px;
        }
        .pag-info { font-size: 12.5px; font-weight: 500; color: var(--ink-500); }
        .pag-info b { color: var(--navy); font-family: 'JetBrains Mono', monospace; font-weight: 700; }
        .pag-links { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
        .pg-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
            text-decoration: none;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 700;
        }
        .pg-btn:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }
        .pg-btn.active { background: var(--blue); border-color: var(--blue); color: #fff; }
        .pg-btn.disabled { opacity: 0.4; pointer-events: none; }

        /* Empty state */
        .empty-state {
            padding: 56px 20px;
            text-align: center;
            color: var(--ink-500);
        }
        .empty-card {
            background: var(--white);
            border: 1.5px dashed var(--line-strong);
            border-radius: 18px;
            box-shadow: var(--shadow-card);
        }
        .empty-state i { font-size: 32px; color: var(--blue); margin-bottom: 10px; }
        .empty-state h3 { margin: 0 0 6px; font-size: 16px; font-weight: 800; color: var(--navy); }
        .empty-state p { margin: 0 auto 14px; font-size: 13px; max-width: 460px; }

        /* ============================================================== */
        /*  Animations & effets lumineux (Glow + Ripple + Shine + Toast)  */
        /* ============================================================== */
        .bg-aura {
            animation: fxAuraFloat 16s ease-in-out infinite alternate;
        }
        .hero-card {
            animation: fxPageIn 0.46s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }
        .summary-grid .s-card:nth-child(1) {
            animation: fxPageIn 0.48s 0.06s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }
        .summary-grid .s-card:nth-child(2) {
            animation: fxPageIn 0.48s 0.13s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }
        .summary-grid .s-card:nth-child(3) {
            animation: fxPageIn 0.48s 0.20s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }
        .main-panel {
            animation: fxPageIn 0.52s 0.24s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }
        .alert {
            animation: fxSlideDown 0.32s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }

        .s-card {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.22s ease,
                        border-color 0.22s ease;
        }
        .s-card:hover {
            transform: translateY(-3px);
            border-color: rgba(59, 130, 246, 0.32);
            box-shadow: 0 20px 38px -20px rgba(10, 31, 82, 0.32),
                        0 0 0 1px rgba(29, 78, 216, 0.08);
        }
        .s-icon {
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .s-card:hover .s-icon {
            transform: scale(1.1) rotate(-4deg);
        }

        .period-wrap.open .period-pop,
        .exp[open] .exp-menu,
        .imp-card.show,
        #fpop {
            animation: fxPopIn 0.22s cubic-bezier(0.22, 1, 0.36, 1) backwards;
            transform-origin: top center;
        }

        .btn,
        .period-btn,
        .file-tab,
        .m-pill,
        .pg-btn,
        .btn-save-top,
        .th-btn {
            position: relative;
            overflow: hidden;
            -webkit-tap-highlight-color: transparent;
            transition: transform 0.14s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.22s ease,
                        background 0.18s ease,
                        border-color 0.18s ease,
                        color 0.18s ease,
                        filter 0.18s ease;
        }

        .btn:hover:not(:disabled),
        .period-btn:hover,
        .file-tab:hover,
        .m-pill:hover,
        .pg-btn:hover:not(.disabled),
        .btn-save-top.dirty:hover {
            transform: translateY(-1.5px);
        }

        .btn:active:not(:disabled),
        .period-btn:active,
        .file-tab:active,
        .m-pill:active,
        .pg-btn:active:not(.disabled),
        .btn-save-top.dirty:active,
        .th-btn:active {
            transform: scale(0.95) !important;
        }

        .btn-green::before,
        .btn-navy::before,
        .period-btn::before,
        .file-tab.active::before,
        .btn-save-top.dirty::before,
        .pg-btn.active::before {
            content: "";
            position: absolute;
            top: -10%;
            left: -130%;
            width: 65%;
            height: 120%;
            background: linear-gradient(
                110deg,
                transparent 0%,
                rgba(255, 255, 255, 0.42) 50%,
                transparent 100%
            );
            transform: skewX(-20deg);
            pointer-events: none;
        }
        .btn-green:hover::before,
        .btn-navy:hover::before,
        .period-btn:hover::before,
        .file-tab.active:hover::before,
        .btn-save-top.dirty:hover::before,
        .pg-btn.active:hover::before {
            animation: fxShine 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .fx-ripple {
            position: absolute;
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            pointer-events: none;
            z-index: 5;
            animation: fxRipple 0.62s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.85) 0%, rgba(125, 211, 252, 0.48) 45%, transparent 72%);
        }
        .btn-white .fx-ripple,
        .btn-soft .fx-ripple,
        .file-tab:not(.active) .fx-ripple,
        .m-pill:not(.active) .fx-ripple,
        .pg-btn:not(.active) .fx-ripple,
        .th-btn .fx-ripple {
            background: radial-gradient(circle, rgba(59, 130, 246, 0.52) 0%, rgba(96, 165, 250, 0.25) 48%, transparent 74%);
        }
        .btn-danger .fx-ripple {
            background: radial-gradient(circle, rgba(244, 63, 94, 0.58) 0%, rgba(251, 113, 133, 0.28) 48%, transparent 74%);
        }
        .btn-green .fx-ripple,
        .btn-save-top.dirty .fx-ripple {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.9) 0%, rgba(110, 231, 183, 0.55) 46%, transparent 74%);
        }

        .fx-glow-hit {
            animation: fxGlowBlue 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .btn-green.fx-glow-hit,
        .btn-save-top.dirty.fx-glow-hit {
            animation: fxGlowGreen 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .btn-danger.fx-glow-hit {
            animation: fxGlowRose 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-save-top.dirty:not(.fx-glow-hit) {
            animation: fxSavePulse 2s ease-in-out infinite;
        }

        .cm-st.fx-st-pop {
            animation: fxPopShort 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        tbody tr td.mf.fx-mf-flash,
        tbody tr.is-dirty td.mf.fx-mf-flash {
            animation: fxMfFlash 0.65s ease;
        }
        tbody tr.fx-row-saved td {
            animation: fxRowSaved 1.05s ease;
        }
        .s-value.fx-val-pop {
            animation: fxValPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .s-card.fx-kpi-flash {
            animation: fxKpiFlash 0.85s ease;
        }

        .fx-toast-wrap {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 4000;
            display: flex;
            flex-direction: column;
            gap: 8px;
            pointer-events: none;
        }
        .fx-toast {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            border-radius: 13px;
            background: var(--navy);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 18px 40px -12px rgba(10, 31, 82, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.12);
            animation: fxToastIn 0.3s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .fx-toast.ok {
            background: linear-gradient(135deg, #065f46, #059669);
            box-shadow: 0 16px 36px -10px rgba(5, 150, 105, 0.6), 0 0 18px rgba(52, 211, 153, 0.38);
        }
        .fx-toast.err {
            background: linear-gradient(135deg, #9f1239, #e11d48);
            box-shadow: 0 16px 36px -10px rgba(225, 29, 72, 0.55), 0 0 18px rgba(251, 113, 133, 0.35);
        }
        .fx-toast.hide {
            animation: fxToastOut 0.25s ease forwards;
        }

        @keyframes fxAuraFloat {
            0%   { transform: scale(1) translate3d(0, 0, 0); }
            100% { transform: scale(1.04) translate3d(10px, -8px, 0); }
        }
        @keyframes fxPageIn {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fxSlideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fxPopIn {
            from { opacity: 0; transform: translateY(-6px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes fxShine {
            0%   { left: -130%; }
            100% { left: 165%; }
        }
        @keyframes fxRipple {
            0%   { transform: translate(-50%, -50%) scale(0); opacity: 0.95; }
            100% { transform: translate(-50%, -50%) scale(2.8); opacity: 0; }
        }
        @keyframes fxGlowBlue {
            0%   { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.72), 0 0 22px rgba(96, 165, 250, 0.72); filter: brightness(1.16); }
            100% { box-shadow: 0 0 0 12px rgba(59, 130, 246, 0), 0 0 0 rgba(96, 165, 250, 0); filter: brightness(1); }
        }
        @keyframes fxGlowGreen {
            0%   { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.8), 0 0 24px rgba(52, 211, 153, 0.85); filter: brightness(1.18); }
            100% { box-shadow: 0 0 0 14px rgba(16, 185, 129, 0), 0 0 0 rgba(52, 211, 153, 0); filter: brightness(1); }
        }
        @keyframes fxGlowRose {
            0%   { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.72), 0 0 20px rgba(251, 113, 133, 0.72); filter: brightness(1.14); }
            100% { box-shadow: 0 0 0 12px rgba(244, 63, 94, 0), 0 0 0 rgba(251, 113, 133, 0); filter: brightness(1); }
        }
        @keyframes fxSavePulse {
            0%, 100% { box-shadow: 0 8px 18px -10px rgba(4, 120, 87, 0.85), 0 0 0 0 rgba(16, 185, 129, 0.45); }
            50%      { box-shadow: 0 8px 24px -8px rgba(4, 120, 87, 0.95), 0 0 0 6px rgba(16, 185, 129, 0); }
        }
        @keyframes fxPopShort {
            0%   { transform: scale(1); }
            45%  { transform: scale(1.06); box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.16); }
            100% { transform: scale(1); }
        }
        @keyframes fxMfFlash {
            0%   { background-color: #fde68a; color: #92400e; }
            100% { background-color: #fffdf2; }
        }
        @keyframes fxRowSaved {
            0%   { background-color: #86efac; }
            45%  { background-color: #dcfce7; }
            100% { background-color: transparent; }
        }
        @keyframes fxValPop {
            0%   { transform: scale(1); color: var(--ink-900); }
            45%  { transform: scale(1.08); color: #059669; }
            100% { transform: scale(1); color: var(--ink-900); }
        }
        @keyframes fxKpiFlash {
            0%   { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55), 0 18px 38px -18px rgba(5, 150, 105, 0.5); border-color: #34d399; }
            100% { box-shadow: var(--shadow-card); border-color: rgba(219, 227, 242, 0.95); }
        }
        @keyframes fxToastIn {
            from { opacity: 0; transform: translateY(18px) scale(0.94); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes fxToastOut {
            from { opacity: 1; transform: translateY(0) scale(1); }
            to   { opacity: 0; transform: translateY(10px) scale(0.96); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        @media (max-width: 1120px) {
            .summary-grid { grid-template-columns: 1fr 1fr; }
            .s-card.file-card { grid-column: 1 / -1; }
        }
        @media (max-width: 720px) {
            .wrap { padding: 12px 12px 48px; }
            .hero-card { padding: 14px 16px; }
            .summary-grid { grid-template-columns: 1fr; }
            .tool-sep { display: none; }
            .imp-hint { margin-left: 0; width: 100%; }
            .period-pop { left: 0; right: auto; }
            .panel-tabs, .panel-toolbar, .tbl-top-bar, .pag-bar { padding-left: 14px; padding-right: 14px; }
            .bulk-bar { margin-left: 14px; margin-right: 14px; }
            .tbl-save-actions { width: 100%; justify-content: flex-end; }
            .fx-toast-wrap { left: 12px; right: 12px; bottom: 14px; }
            .fx-toast { width: 100%; justify-content: center; }
        }
    </style>
    @include('partials.favicon')
</head>
<body>
<div class="bg-aura" aria-hidden="true"></div>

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
    $hasFilters = ($q !== '' || $st !== '' || !empty($activeFlt) || !empty($activeSel));
    $curSheetTotal = $totals['sheets'][$sheetKey] ?? ['n' => 0, 'net' => 0.0, 'brut' => 0.0];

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

    <!-- 1. Carte En-tête -->
    <header class="hero-card">
        <div class="hero-left">
            <div class="hero-title-row">
                <span class="co-pill">{{ $entrepriseLabel }}</span>
                <h1>Pénalités <span>{{ $selectedMoisLabel ?: 'Aucun mois' }}</span></h1>
            </div>
            <p>Suivi mensuel {{ $entrepriseLabel }} par catégorie de pénalité et total Montant final après contestation</p>
        </div>

        <div class="tools">
            <a class="btn btn-soft" href="{{ route('penalites.index', $switchParams) }}" title="Passer à {{ $otherLabel }}">
                <i class="fa-solid fa-right-left"></i> Passer à {{ $otherLabel }}
            </a>

            <a class="btn btn-soft" href="{{ route('penalites.annual', ['entreprise' => $entreprise, 'annee' => now()->year]) }}" title="Ouvrir le suivi annuel">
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
                        @foreach($months as $m)
                            @php [$yy, $mm] = explode('-', $m); @endphp
                            <a class="m-pill {{ $m === $selectedMois ? 'active' : '' }}"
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
        <!-- 2. Ligne des 3 cartes de synthèse -->
        <section class="summary-grid" aria-label="Synthèse mensuelle">
            <!-- Carte 1 : Total Montant final -->
            <article class="s-card" id="kpiTotalCard" style="--c:#059669; --icon-bg:#e6f7f1;">
                <div class="s-card-head">
                    <span class="s-card-label">Total pénalités · {{ $selectedMoisLabel }}</span>
                    <span class="s-icon" aria-hidden="true"><i class="fa-solid fa-euro-sign"></i></span>
                </div>
                <div class="s-value" id="kpiTotalValWrap" title="Somme de la colonne MONTANT FINAL (toutes feuilles confondues)">
                    <span data-total="net">{{ $fmt($totals['net']) }}</span><i>€</i>
                </div>
                <div class="s-sub">
                    <span class="brut-pill">Brut : <span data-total="brut">{{ $fmt($totals['brut']) }}</span> €</span>
                    <span>Montant final (net après contestation)</span>
                </div>
            </article>

            <!-- Carte 2 : Montant final par pénalité (select dynamique) -->
            <article class="s-card" id="kpiCatCard" style="--c:#2563eb; --icon-bg:#e8f0ff;">
                <div class="s-card-head">
                    <span class="s-card-label">Montant par pénalité</span>
                    <span class="s-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                </div>
                <select class="cat-select" id="catMetricSelect" aria-label="Sélectionner une catégorie de pénalité">
                    @foreach($sheets as $k => $s)
                        <option value="{{ $k }}" @selected($k === $sheetKey)>{{ $s['label'] }}</option>
                    @endforeach
                </select>
                <div class="s-value sm" id="kpiCatValWrap"><span id="catNetVal">{{ $fmt($curSheetTotal['net']) }}</span><i>€</i></div>
                <div class="s-sub"><span id="catLinesVal">{{ $curSheetTotal['n'] }}</span> ligne(s)</div>
            </article>

            <!-- Carte 3 : Fichier du mois & Export -->
            <article class="s-card file-card" style="--c:#1e3a8a; --icon-bg:#edf2fb;">
                <div class="s-card-head">
                    <span class="s-card-label">Fichier du mois &amp; export</span>
                    <span class="s-icon" aria-hidden="true"><i class="fa-regular fa-file-lines"></i></span>
                </div>
                <div class="file-chip-full" title="{{ $batch->original_filename ?: 'Pénalités' }}">
                    <i class="fa-solid fa-file-excel"></i>
                    <span class="file-chip-name">{{ $batch->original_filename ?: 'Pénalités' }}</span>
                    <span class="badge">{{ $fmt($totals['net']) }} €</span>
                </div>
                <div class="s-actions">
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
                        <button type="button" class="btn btn-soft btn-sm" id="openImpSheet" title="Remplacer uniquement la feuille {{ $spec['label'] }}">
                            <i class="fa-solid fa-arrows-rotate"></i> Remplacer feuille
                        </button>

                        <details class="exp">
                            <summary class="btn btn-danger btn-sm">
                                <i class="fa-solid fa-trash"></i> Supprimer <i class="fa-solid fa-chevron-down" style="font-size:9px;"></i>
                            </summary>
                            <div class="exp-menu">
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
            </article>
        </section>

        <!-- 3. Panneau principal unifié (Onglets + Recherche + Tableau) -->
        <section class="main-panel">
            <nav class="panel-tabs" aria-label="Catégories de pénalités">
                @foreach($sheets as $k => $s)
                    <a class="file-tab {{ $k === $sheetKey ? 'active' : '' }}"
                       href="{{ route('penalites.index', ['entreprise' => $entreprise, 'mois' => $selectedMois, 'sheet' => $k]) }}">
                        <span>{{ $s['label'] }}</span>
                        <span class="badge">{{ $totals['sheets'][$k]['n'] }}</span>
                    </a>
                @endforeach
            </nav>

            @if(!empty($spec['export_cols']) && $isAdmin)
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
            @elseif(!empty($spec['export_cols']) && ($batch->export_file ?? null))
                <div class="exp-strip">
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
                    <input class="s-input" type="text" name="q" value="{{ $q }}" placeholder="Rechercher dans {{ $spec['label'] }} ({{ $entreprise === 'tisseo' ? 'LOR' : 'EPS' }}, technicien, département…)">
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
            </form>

            @if($rows && $rows->count())
                <div class="chips" id="chipBar"></div>

                @if($showBulkBar)
                    <!-- Barre d'application de commentaire en masse (les 5 feuilles) -->
                    <div class="bulk-bar" id="bulkBar" aria-label="Appliquer un commentaire à plusieurs {{ $bulkTargetText }}">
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

                <div class="tbl-top-bar">
                    <div class="hint">
                        <i class="fa-solid fa-arrows-left-right"></i> Glissez un en-tête pour déplacer ·
                        <i class="fa-solid fa-filter"></i> Filtrer ·
                        <i class="fa-solid fa-eye-slash"></i> Masquer une colonne
                        @if($showBulkBar)
                            · <i class="fa-regular fa-square-check"></i> Cochez des {{ $bulkTargetText }} (Shift+clic pour une plage) ou appliquez à toutes les lignes filtrées
                        @else
                            (affichage seulement — l'export garde l'ordre Excel)
                        @endif
                    </div>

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
                </div>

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
                    $firstChunk = 200;
                    $chunkSize = 300;
                    $lazy = $rows->count() > $firstChunk;
                @endphp

                <div class="tbl-card">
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
                                @endphp
                                <tr data-id="{{ $r->id }}"
                                    data-montant="{{ $baseNonContestable }}"
                                    data-final="{{ $finalDisplay }}">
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
                                        <td @class(['q' => $cv === '?']) title="{{ $cv }}">{{ $cv }}</td>
                                        @if($label === $spec['ref'])
                                            <td class="kyn-c" title="{{ $r->kyn ?? '' }}">{{ $r->kyn ?? '' }}</td>
                                        @endif
                                    @endforeach
                                    @if(!empty($spec['export_cols']))
                                        @foreach($spec['export_cols'] as $ecDb)
                                            <td class="cm-exp" title="{{ $r->{$ecDb} }}">{{ $r->{$ecDb} }}</td>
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
    /*  0. Effets lumineux (ripple, glow au clic, flash KPI & toasts)     */
    /* ------------------------------------------------------------------ */
    const FX_SELECTOR = '.btn, .period-btn, .file-tab, .m-pill, .pg-btn, .btn-save-top, .th-btn';

    function fxFlash(el, cls, ms = 700) {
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
            setTimeout(() => toast.remove(), 320);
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
    /*  1. Menus, totaux Montant final & sélecteur de catégorie (Carte 2) */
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
    const catLinesVal = document.getElementById('catLinesVal');
    const kpiTotalCard = document.getElementById('kpiTotalCard');
    const kpiTotalValWrap = document.getElementById('kpiTotalValWrap');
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
        const entry = serverTotals.sheets[key] || { net: 0, n: 0 };
        const extra = key === CFG.sheet ? dirtyDelta : 0;
        catNetVal.textContent = fmtNum(Number(entry.net || 0) + extra);
        catLinesVal.textContent = String(entry.n);
        if (animate) {
            fxFlash(kpiCatValWrap, 'fx-val-pop', 440);
            fxFlash(kpiCatCard, 'fx-kpi-flash', 860);
        }
    }

    function renderDisplayedTotals(animate = false) {
        const displayNet = cleanMoney(serverTotals.net + dirtyDelta);
        document.querySelectorAll('[data-total="net"]').forEach((el) => { el.textContent = fmtNum(displayNet); });
        document.querySelectorAll('[data-total="brut"]').forEach((el) => { el.textContent = fmtNum(serverTotals.brut); });
        const chipBadge = document.querySelector('.file-chip-full .badge');
        if (chipBadge) chipBadge.textContent = `${fmtNum(displayNet)} €`;
        renderCatMetric(animate && catSelect && catSelect.value === CFG.sheet);
        if (animate) {
            fxFlash(kpiTotalValWrap, 'fx-val-pop', 440);
            fxFlash(kpiTotalCard, 'fx-kpi-flash', 860);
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

    if (openImpSheet && impCard && impTargetSheet) {
        openImpSheet.addEventListener('click', () => {
            impTargetSheet.value = CFG.sheet;
            updateImpHint();
            impCard.classList.add('show');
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
    /*  2. Tableau : ordre, masquage et filtres par colonne               */
    /* ------------------------------------------------------------------ */
    const table = document.getElementById('penTable');
    if (table) {
        const valuesUrl = toRelUrl(CFG.valuesUrl);
        const headRow = table.querySelector('thead tr');
        const ths = Array.from(headRow.children);
        const colCount = ths.length;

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
                `<div class="fl" id="fList"><div class="f-msg">Chargement…</div></div>` +
                `<div class="f-note" id="fNote"></div>` +
                `<div class="fa">` +
                    `<span><span class="lk" id="fAll">Tout</span><span class="lk" id="fNone">Aucun</span></span>` +
                    `<span>` +
                        `<button type="button" class="btn btn-white btn-sm" id="fClear">Effacer</button> ` +
                        `<button type="button" class="btn btn-navy btn-sm" id="fOk">Appliquer</button>` +
                    `</span>` +
                `</div>`;

            const rect = btn.getBoundingClientRect();
            const left = Math.max(8, Math.min(rect.left, window.innerWidth - 322));
            const top = Math.max(8, Math.min(rect.bottom + 6, window.innerHeight - 385));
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

        function setGlobalStatus(text, kind) {
            if (!saveStatus) return;
            clearTimeout(saveStatus._timer);
            saveStatus.textContent = text || '';
            saveStatus.className = 'save-status' + (kind ? ` ${kind}` : '');
            if (text && kind === 'ok') {
                saveStatus._timer = setTimeout(() => {
                    saveStatus.textContent = '';
                    saveStatus.className = 'save-status';
                }, 3200);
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
            }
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
                        fxFlash(mfCell, 'fx-mf-flash', 680);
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
            if (etatSel) etatSel.addEventListener('change', () => syncRow(true));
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
            const mountNextChunk = () => {
                if (next >= chunks.length) return false;
                const tpl = chunks[next++];
                const frag = tpl.content;
                const trs = Array.from(frag.children);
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
                    mountNextChunk();
                }
            };
            mountAllChunks = () => {
                while (mountNextChunk()) {}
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
    /*  5. Navigation douce : seul le tableau est rechargé (filtres,      */
    /*     recherche, statut, pagination) sans recharger toute la page    */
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
                if (newReset) tf.appendChild(newReset);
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