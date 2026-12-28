<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTT · {{ $selectedMoisLabel }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            --purple: #6d28d9;
            --pink: #db2777;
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
        }

        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(900px 500px at 5% -5%, rgba(26, 71, 214, 0.12), transparent 60%),
                radial-gradient(800px 500px at 98% 100%, rgba(13, 148, 136, 0.10), transparent 60%);
        }

        .wrap {
            position: relative;
            z-index: 2;
            max-width: 1560px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        /* Alertes */
        .alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 14px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .alert-ok {
            background: #ecfdf5;
            border: 1.5px solid #6ee7b7;
            color: #065f46;
        }
        .alert-err {
            background: #fff1f2;
            border: 1.5px solid #fda4af;
            color: #9f1239;
        }

        /* En-tête */
        .head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin: 0 4px 18px;
        }
        .head h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: -0.5px;
        }
        .head h1 span { color: var(--blue); }
        .head p {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--ink-500);
        }

        .tools {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-navy {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            border: 0;
            background: linear-gradient(135deg, var(--navy) 0%, #16337a 100%);
            color: #fff;
            text-decoration: none;
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            box-shadow: 0 10px 20px -12px rgba(10, 31, 82, 0.7);
            transition: 0.15s;
        }
        .btn-navy:hover { filter: brightness(1.08); }

        .btn-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 15px;
            border-radius: 12px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
            text-decoration: none;
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: 0.15s;
        }
        .btn-white:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-50);
        }

        .btn-green {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            border: 0;
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: #fff;
            text-decoration: none;
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            box-shadow: 0 10px 20px -10px rgba(4, 120, 87, 0.7);
            transition: 0.15s;
        }
        .btn-green:hover { filter: brightness(1.07); }

        .btn-danger {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 13px;
            border-radius: 10px;
            border: 1.5px solid #fecdd3;
            background: #fff1f2;
            color: #be123c;
            font: 800 12px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: 0.15s;
        }
        .btn-danger:hover {
            background: #be123c;
            border-color: #be123c;
            color: #fff;
        }

        /* Sélecteur compact de Période (M01..M12 + Année) */
        .period-wrap {
            position: relative;
            display: inline-block;
        }
        .period-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            height: 40px;
            padding: 0 16px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #1a47d6 0%, #2563eb 100%);
            color: #fff;
            font: 800 13.5px 'JetBrains Mono', monospace;
            cursor: pointer;
            box-shadow: 0 10px 22px -10px rgba(26, 71, 214, 0.75);
            transition: 0.15s;
        }
        .period-btn:hover { filter: brightness(1.07); }
        .period-btn .chev {
            font-size: 11px;
            transition: transform 0.18s ease;
        }
        .period-wrap.open .period-btn .chev {
            transform: rotate(180deg);
        }

        .period-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 48px;
            z-index: 1000;
            width: 500px;
            max-width: calc(100vw - 32px);
            padding: 16px;
            background: var(--white);
            border: 1.5px solid var(--line);
            border-radius: 18px;
            box-shadow: 0 24px 50px -14px rgba(10, 31, 82, 0.25);
        }
        .period-wrap.open .period-pop { display: block; }

        .period-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .period-row + .period-row {
            margin-top: 8px;
        }

        .yr-pill {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
            font: 800 12.5px 'JetBrains Mono', monospace;
            white-space: nowrap;
        }
        .yr-pill:hover {
            border-color: var(--blue);
            background: var(--blue-50);
        }
        .yr-pill select {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .m-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 56px;
            height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: var(--white);
            color: var(--ink-500);
            text-decoration: none;
            font: 800 12.5px 'JetBrains Mono', monospace;
            transition: 0.14s;
        }
        .m-pill.has-data {
            color: var(--ink-700);
            border-color: var(--line-strong);
        }
        .m-pill:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-50);
        }
        .m-pill.active {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
            box-shadow: 0 6px 14px -6px rgba(26, 71, 214, 0.7);
        }

        /* Barre des fichiers du mois */
        .files-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 12px 16px;
            margin-bottom: 16px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: 0 10px 24px -18px rgba(10, 31, 82, 0.25);
        }
        .file-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .file-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 11px;
            border: 1.5px solid var(--line-strong);
            background: #f8faff;
            color: var(--ink-700);
            text-decoration: none;
            font-size: 12.5px;
            transition: 0.14s;
        }
        .file-tab:hover {
            border-color: var(--blue);
            background: var(--blue-50);
        }
        .file-tab.active {
            background: var(--navy);
            border-color: var(--navy);
            color: #fff;
        }
        .file-tab .badge {
            padding: 2px 8px;
            border-radius: 7px;
            background: var(--blue-50);
            color: var(--blue);
            font: 800 11px 'JetBrains Mono', monospace;
        }
        .file-tab.active .badge {
            background: rgba(255, 255, 255, 0.16);
            color: #fde68a;
        }
        .file-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* KPIs */
        .kpis {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 16px;
        }
        @media (max-width: 900px) { .kpis { grid-template-columns: 1fr; } }

        .kpi {
            position: relative;
            overflow: hidden;
            padding: 16px 20px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: 0 10px 26px -16px rgba(10, 31, 82, 0.25);
        }
        .kpi::before {
            content: "";
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 5px;
            background: var(--c, var(--blue));
        }
        .kpi small {
            display: block;
            font: 800 10.5px 'JetBrains Mono', monospace;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 6px;
        }
        .kpi b {
            display: block;
            font-size: 23px;
            letter-spacing: -0.5px;
            font-variant-numeric: tabular-nums;
        }
        .kpi b i {
            font-style: normal;
            font-size: 14px;
            margin-left: 4px;
            opacity: 0.75;
        }
        .kpi .sub {
            margin-top: 4px;
            font-size: 11.5px;
            color: var(--ink-500);
        }

        /* Carte Calculateur de colonnes */
        .calc {
            margin: 0 0 16px;
            padding: 16px 20px;
            border-radius: 18px;
            border: 1.5px solid #c4b5fd;
            background: linear-gradient(135deg, #f5f3ff, #fdf2f8);
            box-shadow: 0 14px 32px -20px rgba(91, 33, 182, 0.35);
        }
        .calc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .calc-title {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            font-size: 14.5px;
            color: #4c1d95;
        }
        .calc-title span {
            font-size: 11.5px;
            color: #7c3aed;
            background: #fff;
            border: 1.5px solid #ddd6fe;
            border-radius: 999px;
            padding: 2px 10px;
        }
        .calc-add { position: relative; }
        .calc-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            border: 0;
            border-radius: 11px;
            cursor: pointer;
            color: #fff;
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #6d28d9, #db2777);
            box-shadow: 0 10px 20px -10px rgba(109, 40, 217, 0.75);
        }
        .calc-btn:hover { filter: brightness(1.07); }
        .calc-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 44px;
            z-index: 900;
            width: 320px;
            padding: 12px;
            background: #fff;
            border: 1.5px solid #ddd6fe;
            border-radius: 14px;
            box-shadow: 0 24px 50px -14px rgba(76, 29, 149, 0.45);
        }
        .calc-pop.show { display: block; }
        .calc-pop input[type=text] {
            width: 100%;
            height: 36px;
            padding: 0 10px;
            margin-bottom: 8px;
            border-radius: 8px;
            border: 1.5px solid #ddd6fe;
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
        }
        .calc-list {
            max-height: 250px;
            overflow: auto;
            border: 1.5px solid #ede9fe;
            border-radius: 8px;
            padding: 4px;
        }
        .calc-list label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 6px;
            font-size: 12.5px;
            cursor: pointer;
            color: #4c1d95;
        }
        .calc-list label:hover { background: #f5f3ff; }
        .calc-list label input { width: 16px; height: 16px; accent-color: #7c3aed; }
        .calc-list label.hide { display: none; }
        .calc-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 10px;
        }
        .cc {
            position: relative;
            padding: 12px 15px;
            border-radius: 13px;
            background: #fff;
            border: 2px solid var(--c, #7c3aed);
        }
        .cc small {
            display: block;
            padding-right: 22px;
            margin-bottom: 4px;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--c, #7c3aed);
        }
        .cc b {
            display: block;
            font-size: 20px;
            color: var(--ink-900);
            font-variant-numeric: tabular-nums;
        }
        .cc b i {
            font-style: normal;
            font-size: 13px;
            color: var(--ink-500);
            margin-left: 4px;
        }
        .cc .x {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 22px;
            height: 22px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: var(--ink-400);
            cursor: pointer;
            font-size: 12px;
        }
        .cc .x:hover { background: #ffe4e6; color: #be123c; }
        .cc.tot {
            background: linear-gradient(135deg, #4c1d95, #be185d);
            border-color: transparent;
        }
        .cc.tot small, .cc.tot b, .cc.tot b i { color: #fff; }
        .calc-empty { font-size: 12px; color: #6d28d9; }

        /* Barre de recherche sur le fichier actif */
        .search-bar {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            padding: 12px 16px;
            margin-bottom: 14px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 14px;
        }
        .s-input {
            flex: 1 1 240px;
            height: 38px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1.5px solid var(--line-strong);
            background: #f8faff;
            color: var(--ink-900);
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            outline: none;
        }
        .s-input:focus { border-color: var(--blue); background: #fff; }
        .s-select {
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1.5px solid var(--line-strong);
            background: #f8faff;
            color: var(--ink-700);
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            outline: none;
        }
        .s-check {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            color: var(--ink-700);
            cursor: pointer;
            user-select: none;
        }
        .s-check input { width: 16px; height: 16px; accent-color: var(--blue); }

        /* Bandeau de réinitialisation */
        .active-flt-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding: 10px 14px;
            margin-bottom: 12px;
            background: var(--blue-50);
            border: 1.5px solid var(--blue-100);
            border-radius: 12px;
            font-size: 12.5px;
            color: var(--navy);
        }

        /* Tableau de données */
        .tbl-card {
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 18px;
            overflow: auto;
            max-height: 75vh;
            box-shadow: 0 18px 40px -24px rgba(10, 31, 82, 0.35);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-variant-numeric: tabular-nums;
        }
        thead th {
            position: sticky;
            top: 0;
            z-index: 20;
            background: linear-gradient(180deg, #f8faff 0%, #eef3fc 100%);
            color: var(--navy);
            font-size: 11.5px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-align: left;
            padding: 12px 14px;
            white-space: nowrap;
            border-bottom: 2px solid var(--line-strong);
        }
        thead th.hl-green {
            background: linear-gradient(180deg, #ecfdf5 0%, #d1fae5 100%);
            color: var(--green);
            border-bottom-color: #6ee7b7;
        }
        .th-inner {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .th-sort {
            color: inherit;
            text-decoration: none;
        }
        .th-sort:hover { color: var(--blue); }
        .th-flt {
            display: inline-grid;
            place-items: center;
            width: 22px;
            height: 22px;
            border: 1px solid var(--line-strong);
            border-radius: 6px;
            background: #fff;
            color: var(--ink-500);
            cursor: pointer;
            font-size: 10px;
        }
        .th-flt:hover, .th-flt.on {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }

        tbody td {
            padding: 9px 14px;
            border-bottom: 1px solid #eef2f9;
            font-size: 12.5px;
            white-space: nowrap;
            color: var(--ink-900);
        }
        tbody tr:nth-child(even) td { background: #fbfcff; }
        tbody tr:hover td { background: #eef4ff !important; }
        td.num-row {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11.5px;
            color: var(--ink-400);
        }
        td.num-main {
            font-family: 'JetBrains Mono', monospace;
            color: var(--green);
            background: #f6fdf9;
        }

        /* Pagination propre */
        .pag-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 14px;
            padding: 12px 16px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 14px;
        }
        .pag-info {
            font-size: 12.5px;
            color: var(--ink-500);
        }
        .pag-info b {
            color: var(--navy);
            font-family: 'JetBrains Mono', monospace;
        }
        .pag-links {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }
        .pg-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 11px;
            border-radius: 9px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
            text-decoration: none;
            font: 800 12.5px 'JetBrains Mono', monospace;
            transition: 0.14s;
        }
        .pg-btn:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-50);
        }
        .pg-btn.active {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }
        .pg-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }
        .pg-dots {
            padding: 0 4px;
            color: var(--ink-400);
            font-family: 'JetBrains Mono', monospace;
        }

        /* Popover Filtre Colonne */
        .col-pop {
            display: none;
            position: fixed;
            z-index: 1400;
            width: 290px;
            padding: 12px;
            background: #fff;
            border: 1.5px solid var(--line-strong);
            border-radius: 14px;
            box-shadow: 0 24px 50px -14px rgba(9, 19, 43, 0.35);
        }
        .col-pop.show { display: block; }
        .col-pop-title {
            font-size: 12px;
            color: var(--navy);
            margin-bottom: 8px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .col-pop input[type=text] {
            width: 100%;
            height: 34px;
            padding: 0 10px;
            margin-bottom: 8px;
            border-radius: 8px;
            border: 1.5px solid var(--line-strong);
            font: 800 12px 'Plus Jakarta Sans', sans-serif;
        }
        .col-pop-vals {
            max-height: 210px;
            overflow: auto;
            border: 1.5px solid var(--line);
            border-radius: 8px;
            padding: 4px;
            margin-bottom: 8px;
        }
        .col-pop-vals label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            padding: 5px 7px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }
        .col-pop-vals label:hover { background: var(--blue-50); }
        .col-pop-vals .lbl-l {
            display: flex;
            align-items: center;
            gap: 7px;
            overflow: hidden;
        }
        .col-pop-vals .lbl-l span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .col-pop-vals small {
            color: var(--ink-400);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
        }
        .col-pop-foot {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }

        /* Modals */
        .modal-bg {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1600;
            background: rgba(9, 19, 43, 0.55);
            backdrop-filter: blur(3px);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .modal-bg.show { display: flex; }
        .modal-box {
            width: 100%;
            max-width: 480px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 20px;
            padding: 22px 24px;
            box-shadow: 0 30px 60px -15px rgba(9, 19, 43, 0.45);
        }
        .modal-box h3 {
            margin: 0 0 14px;
            font-size: 18px;
            color: var(--navy);
        }
        .fg { margin-bottom: 14px; }
        .fg label {
            display: block;
            font-size: 12px;
            color: var(--ink-700);
            margin-bottom: 6px;
        }
        .fg input, .fg select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1.5px solid var(--line-strong);
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
        }
        .modal-foot {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 16px;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 18px;
            color: var(--ink-500);
        }
    </style>
    @include('partials.favicon')
</head>

<body>
<div class="bg" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'ptt', 'tbMax' => 2200])

@php
    $selectedYear = (int) substr($selectedMois, 0, 4);
    $selectedMm = substr($selectedMois, 5, 2);

    $monthsMap = [];
    $yearsSet = [$selectedYear => true, (int) date('Y') => true];
    foreach ($monthsSummary as $ms) {
        $monthsMap[(string) $ms->mois] = $ms;
        $yItem = (int) substr((string) $ms->mois, 0, 4);
        if ($yItem > 2000) {
            $yearsSet[$yItem] = true;
        }
    }
    $availableYears = array_keys($yearsSet);
    rsort($availableYears);

    $row1Months = ['01', '02', '03', '04', '05'];
    $row2Months = ['06', '07', '08', '09', '10', '11', '12'];

    $storeUrl = \Illuminate\Support\Facades\Route::has('ptt.store')
        ? route('ptt.store')
        : url('/ptt');

    $sumUrl = $activeBatch
        ? (\Illuminate\Support\Facades\Route::has('ptt.sum')
            ? route('ptt.sum', $activeBatch->id)
            : (\Illuminate\Support\Facades\Route::has('ptt.sumColumns')
                ? route('ptt.sumColumns', $activeBatch->id)
                : url('/ptt/' . $activeBatch->id . '/sum')))
        : '';

    $valuesUrl = $activeBatch
        ? (\Illuminate\Support\Facades\Route::has('ptt.values')
            ? route('ptt.values', $activeBatch->id)
            : url('/ptt/' . $activeBatch->id . '/values'))
        : '';

    $setMontantUrl = $activeBatch
        ? (\Illuminate\Support\Facades\Route::has('ptt.montant')
            ? route('ptt.montant', $activeBatch->id)
            : (\Illuminate\Support\Facades\Route::has('ptt.setMontant')
                ? route('ptt.setMontant', $activeBatch->id)
                : url('/ptt/' . $activeBatch->id . '/montant')))
        : '';

    $hasActiveTableFilters = ($q !== '' || $col !== '' || $exact || !empty($flt) || !empty($sel));
@endphp

<div class="wrap">
    @if(session('success'))
        <div class="alert alert-ok">
            <span><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-err">
            <span><i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}</span>
        </div>
    @endif

    <!-- EN-TÊTE -->
    <div class="head">
        <div>
            <h1><span>PTT</span> · {{ $selectedMoisLabel }}</h1>
            <p>Consultation des exports PTT par période, filtres multi-colonnes et totaux dynamiques</p>
        </div>

        <div class="tools">
            <!-- SÉLECTEUR DE PÉRIODE COMPACT (M01..M12 + ANNÉE) -->
            <div class="period-wrap" id="periodWrap">
                <button type="button" class="period-btn" id="periodBtn" title="Changer le mois ou l'année">
                    <i class="fa-regular fa-calendar"></i>
                    <span>M{{ $selectedMm }}</span>
                    <i class="fa-solid fa-chevron-down chev"></i>
                </button>

                <div class="period-pop" id="periodPop">
                    <div class="period-row">
                        <div class="yr-pill" title="Changer d'année">
                            <span>Année {{ $selectedYear }}</span>
                            <select aria-label="Année" onchange="window.location.href=this.value">
                                @foreach($availableYears as $yrOpt)
                                    <option value="{{ route('ptt.index', ['mois' => $yrOpt . '-' . $selectedMm]) }}" {{ $yrOpt === $selectedYear ? 'selected' : '' }}>
                                        Année {{ $yrOpt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @foreach($row1Months as $mm)
                            @php
                                $ym = $selectedYear . '-' . $mm;
                                $info = $monthsMap[$ym] ?? null;
                            @endphp
                            <a href="{{ route('ptt.index', ['mois' => $ym]) }}"
                               class="m-pill {{ $mm === $selectedMm ? 'active' : '' }} {{ $info ? 'has-data' : '' }}"
                               title="{{ $info ? ($info->files_count . ' fichier(s) · ' . number_format((float)$info->month_total, 2, ',', ' ') . ' €') : 'Aucun export' }}">
                                M{{ $mm }}
                            </a>
                        @endforeach
                    </div>

                    <div class="period-row">
                        @foreach($row2Months as $mm)
                            @php
                                $ym = $selectedYear . '-' . $mm;
                                $info = $monthsMap[$ym] ?? null;
                            @endphp
                            <a href="{{ route('ptt.index', ['mois' => $ym]) }}"
                               class="m-pill {{ $mm === $selectedMm ? 'active' : '' }} {{ $info ? 'has-data' : '' }}"
                               title="{{ $info ? ($info->files_count . ' fichier(s) · ' . number_format((float)$info->month_total, 2, ',', ' ') . ' €') : 'Aucun export' }}">
                                M{{ $mm }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('ptt.synthese', ['year' => $selectedYear]) }}" class="btn-navy">
                <i class="fa-solid fa-table-columns"></i> Synthèse {{ $selectedYear }}
            </a>

            @if($canEdit)
                <button type="button" class="btn-green" id="openImportBtn">
                    <i class="fa-solid fa-file-arrow-up"></i> Importer un fichier PTT
                </button>
            @endif
        </div>
    </div>

    @if($batches->isEmpty())
        <div class="empty-state">
            <i class="fa-regular fa-folder-open" style="font-size:32px;color:var(--blue);margin-bottom:10px;"></i>
            <div style="font-size:16px;color:var(--navy);margin-bottom:6px;">Aucun fichier PTT importé pour {{ $selectedMoisLabel }}</div>
            <div style="font-size:13px;">Sélectionnez un autre mois via le bouton <b>M{{ $selectedMm }}</b> ou importez un nouveau fichier.</div>
        </div>
    @else
        <!-- ONGLETS DES FICHIERS DU MOIS -->
        <div class="files-bar">
            <div class="file-tabs">
                @foreach($batches as $b)
                    <a href="{{ route('ptt.index', ['mois' => $selectedMois, 'batch' => $b->id]) }}"
                       class="file-tab {{ $activeBatch && $activeBatch->id === $b->id ? 'active' : '' }}">
                        <i class="fa-regular fa-file-excel"></i>
                        <span>{{ $b->original_filename }}</span>
                        <span class="badge">{{ number_format((float) $b->total_montant, 2, ',', ' ') }} €</span>
                    </a>
                @endforeach
            </div>

            @if($activeBatch)
                @php
                    $downloadUrl = \Illuminate\Support\Facades\Route::has('ptt.download')
                        ? route('ptt.download', $activeBatch->id)
                        : url('/ptt/' . $activeBatch->id . '/download');
                    $destroyUrl = \Illuminate\Support\Facades\Route::has('ptt.destroy')
                        ? route('ptt.destroy', $activeBatch->id)
                        : url('/ptt/' . $activeBatch->id);
                @endphp
                <div class="file-actions">
                    <a href="{{ $downloadUrl }}" class="btn-white" style="height:36px;font-size:12px;">
                        <i class="fa-solid fa-download"></i> Télécharger
                    </a>

                    @if($canEdit)
                        <button type="button" class="btn-white" id="openMontantBtn" style="height:36px;font-size:12px;">
                            <i class="fa-solid fa-sliders"></i> Colonne montant ({{ $activeBatch->montant_column ?? 'Auto' }})
                        </button>

                        <form method="POST" action="{{ $destroyUrl }}" style="margin:0;" onsubmit="return confirm('Supprimer définitivement ce fichier PTT ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">
                                <i class="fa-solid fa-trash"></i> Supprimer
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- KPI -->
        <section class="kpis">
            <div class="kpi" style="--c:#047857">
                <small>Total {{ $selectedMoisLabel }}</small>
                <b>{{ number_format($monthTotalMontant, 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul de {{ $batches->count() }} fichier(s) sur la période</div>
            </div>

            <div class="kpi" style="--c:#1a47d6">
                <small>{{ ($q !== '' || $col !== '' || !empty($flt) || !empty($sel)) ? 'Total filtré (fichier actif)' : 'Total fichier actif' }}</small>
                <b>{{ number_format($filteredTotal, 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">{{ $activeBatch->original_filename }}</div>
            </div>

            <div class="kpi" style="--c:#7c3aed">
                <small>Total colonnes ajoutées</small>
                <b id="kpiExtraTotal">0,00<i>€</i></b>
                <div class="sub" id="kpiExtraSub">Aucune colonne supplémentaire sélectionnée</div>
            </div>
        </section>

        <!-- CALCULATEUR DE COLONNES -->
        <section class="calc" id="batchCalc"
                 data-batch="{{ $activeBatch->id }}"
                 data-sum="{{ $sumUrl }}"
                 data-qs="{{ http_build_query(['q' => $q, 'col' => $col, 'exact' => $exact ? 1 : 0, 'flt' => $flt, 'sel' => $sel]) }}">
            <div class="calc-head">
                <div class="calc-title">
                    <i class="fa-solid fa-calculator"></i> Calculer une colonne sur ce fichier
                    <span>s'adapte automatiquement aux filtres actifs</span>
                </div>
                <div class="calc-add">
                    <button type="button" class="calc-btn" id="calcOpen">
                        <i class="fa-solid fa-plus"></i> Choisir une colonne
                    </button>
                    <div class="calc-pop" id="calcPop">
                        <input type="text" id="calcSearch" placeholder="Rechercher une colonne…" autocomplete="off">
                        <div class="calc-list" id="calcList">
                            @foreach($headers as $h)
                                <label data-n="{{ mb_strtolower($h) }}">
                                    <input type="checkbox" value="{{ $h }}">
                                    <span>{{ $h }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="calc-cards" id="calcCards"></div>
            <div class="calc-empty" id="calcEmpty">
                Cliquez sur <b>« Choisir une colonne »</b> pour calculer la somme d'une ou plusieurs colonnes.
            </div>
        </section>

        <!-- RECHERCHE RAPIDE DANS CE FICHIER -->
        <form method="GET" action="{{ route('ptt.index') }}" class="search-bar">
            <input type="hidden" name="mois" value="{{ $selectedMois }}">
            <input type="hidden" name="batch" value="{{ $activeBatch->id }}">
            <input type="text" name="q" value="{{ $q }}" class="s-input" placeholder="Rechercher dans ce fichier (EPS, technicien, partenaire…)…">
            <select name="col" class="s-select">
                <option value="">Toutes les colonnes</option>
                @foreach($headers as $h)
                    <option value="{{ $h }}" {{ $col === $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
            <label class="s-check">
                <input type="checkbox" name="exact" value="1" {{ $exact ? 'checked' : '' }}>
                <span>Exact</span>
            </label>
            <button type="submit" class="btn-navy" style="height:38px;">
                <i class="fa-solid fa-magnifying-glass"></i> Filtrer
            </button>
        </form>

        @if($hasActiveTableFilters)
            <div class="active-flt-bar">
                <span><i class="fa-solid fa-filter" style="color:var(--blue);"></i> Des filtres ou un tri sont actuellement appliqués sur le tableau.</span>
                <a href="{{ route('ptt.index', ['mois' => $selectedMois, 'batch' => $activeBatch->id]) }}" class="btn-white" style="height:32px;padding:0 12px;font-size:12px;">
                    <i class="fa-solid fa-rotate-left"></i> Réinitialiser les filtres
                </a>
            </div>
        @endif

        <!-- TABLEAU DES DONNÉES -->
        <div class="tbl-card">
            <table>
                <thead>
                    <tr>
                        @foreach($headers as $h)
                            @php
                                $isMontantCol = ($activeBatch->montant_column === $h);
                                $hasColFilter = isset($flt[$h]) || isset($sel[$h]);
                            @endphp
                            <th class="{{ $isMontantCol ? 'hl-green' : '' }}">
                                <div class="th-inner">
                                    <span>{{ $h }}</span>
                                    <button type="button"
                                            class="th-flt {{ $hasColFilter ? 'on' : '' }}"
                                            data-col="{{ $h }}"
                                            title="Filtrer {{ $h }}">
                                        <i class="fa-solid fa-filter"></i>
                                    </button>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Rendu progressif : 150 premières lignes tout de suite, le reste par paquets au défilement.
                        $montantColName = (string) ($activeBatch->montant_column ?? '');
                        $firstChunk = 150;
                        $chunkSize = 250;
                        $lazy = count($rows) > $firstChunk;
                    @endphp
                    @forelse($rows as $r)
                        @if($lazy)
                            @if($loop->index === $firstChunk)
                                <template class="row-chunk">
                            @elseif($loop->index > $firstChunk && (($loop->index - $firstChunk) % $chunkSize) === 0)
                                </template><template class="row-chunk">
                            @endif
                        @endif
                        <tr>
                            @foreach($headers as $h)
                                <td @if($h === $montantColName) class="num-main" @endif>{{ $r->parsed[$h] ?? '' }}</td>
                            @endforeach
                        </tr>
                        @if($lazy && $loop->last)
                            </template>
                        @endif
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) }}" style="text-align:center;padding:30px;color:var(--ink-500);">
                                Aucune ligne ne correspond aux critères de recherche.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION PROPRE -->
        @if(method_exists($rows, 'hasPages') && $rows->hasPages())
            @php
                $curPage = $rows->currentPage();
                $lastPage = $rows->lastPage();
                $startPg = max(1, $curPage - 3);
                $endPg = min($lastPage, $curPage + 3);
            @endphp
            <div class="pag-bar">
                <div class="pag-info">
                    Affichage de <b>{{ number_format((int) $rows->firstItem(), 0, ',', ' ') }}</b> à <b>{{ number_format((int) $rows->lastItem(), 0, ',', ' ') }}</b>
                    sur <b>{{ number_format((int) $rows->total(), 0, ',', ' ') }}</b> lignes
                    · Page <b>{{ $curPage }}</b> / <b>{{ $lastPage }}</b>
                </div>

                <div class="pag-links">
                    <a href="{{ $rows->previousPageUrl() ?? '#' }}" class="pg-btn {{ $rows->onFirstPage() ? 'disabled' : '' }}">‹ Précédent</a>

                    @if($startPg > 1)
                        <a href="{{ $rows->url(1) }}" class="pg-btn">1</a>
                        @if($startPg > 2)
                            <span class="pg-dots">…</span>
                        @endif
                    @endif

                    @for($p = $startPg; $p <= $endPg; $p++)
                        <a href="{{ $rows->url($p) }}" class="pg-btn {{ $p === $curPage ? 'active' : '' }}">{{ $p }}</a>
                    @endfor

                    @if($endPg < $lastPage)
                        @if($endPg < $lastPage - 1)
                            <span class="pg-dots">…</span>
                        @endif
                        <a href="{{ $rows->url($lastPage) }}" class="pg-btn">{{ $lastPage }}</a>
                    @endif

                    <a href="{{ $rows->nextPageUrl() ?? '#' }}" class="pg-btn {{ !$rows->hasMorePages() ? 'disabled' : '' }}">Suivant ›</a>
                </div>
            </div>
        @endif
    @endif
</div>

<!-- POPOVER FILTRE COLONNE -->
@if($activeBatch)
<div class="col-pop" id="colPop" data-values="{{ $valuesUrl }}">
    <form method="GET" action="{{ route('ptt.index') }}" id="colPopForm">
        @foreach(request()->query() as $k => $v)
            @if(!in_array($k, ['flt', 'sel', 'page'], true) && !is_array($v))
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
        @endforeach
        <div id="colPopKeepFilters"></div>

        <div class="col-pop-title" id="colPopTitle">Filtrer</div>
        <input type="text" id="colPopText" placeholder="Contient…">
        <div class="col-pop-vals" id="colPopVals"></div>
        <div class="col-pop-foot">
            <button type="button" class="btn-white" id="colPopClear" style="height:32px;padding:0 10px;font-size:12px;">Effacer</button>
            <button type="submit" class="btn-navy" style="height:32px;padding:0 12px;font-size:12px;">Appliquer</button>
        </div>
    </form>
</div>
@endif

<!-- MODAL IMPORT -->
@if($canEdit)
<div class="modal-bg" id="importModal">
    <form method="POST" action="{{ $storeUrl }}" enctype="multipart/form-data" class="modal-box">
        @csrf
        <h3><i class="fa-solid fa-file-arrow-up" style="color:var(--green);"></i> Importer un export PTT</h3>

        <div class="fg">
            <label>Période (Mois)</label>
            <input type="month" name="mois" value="{{ $selectedMois }}" required>
        </div>

        <div class="fg">
            <label>Fichier PTT (CSV, TXT, XLSX, XLS)</label>
            <input type="file" name="file" accept=".csv,.txt,.xlsx,.xls" required style="padding-top:8px;">
        </div>

        <div class="fg">
            <label>Colonne montant (optionnel · détection automatique sinon)</label>
            <input type="text" name="montant_col" placeholder="Ex: MT SST, MONTANT…">
        </div>

        <div class="modal-foot">
            <button type="button" class="btn-white" id="closeImportBtn">Annuler</button>
            <button type="submit" class="btn-green"><i class="fa-solid fa-upload"></i> Importer</button>
        </div>
    </form>
</div>

@if($activeBatch)
<div class="modal-bg" id="montantModal">
    <form method="POST" action="{{ $setMontantUrl }}" class="modal-box">
        @csrf
        <h3><i class="fa-solid fa-sliders" style="color:var(--blue);"></i> Colonne montant initiale</h3>

        <div class="fg">
            <label>Choisir la colonne à utiliser comme montant principal</label>
            <select name="montant_col" required>
                @foreach($headers as $h)
                    <option value="{{ $h }}" {{ $activeBatch->montant_column === $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
        </div>

        <div class="modal-foot">
            <button type="button" class="btn-white" id="closeMontantBtn">Annuler</button>
            <button type="submit" class="btn-navy">Enregistrer</button>
        </div>
    </form>
</div>
@endif
@endif

<script>
// Sélecteur compact de Période (M01..M12 + Année)
(function () {
    var wrap = document.getElementById('periodWrap');
    var btn = document.getElementById('periodBtn');
    var pop = document.getElementById('periodPop');
    if (!wrap || !btn || !pop) return;

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        wrap.classList.toggle('open');
    });

    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) wrap.classList.remove('open');
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') wrap.classList.remove('open');
    });
})();

// Calculateur dynamique de colonnes sur le fichier actif
(function () {
    var root = document.getElementById('batchCalc');
    if (!root) return;

    var BATCH = root.getAttribute('data-batch');
    var SUM_URL = root.getAttribute('data-sum');
    var QS = root.getAttribute('data-qs');
    var KEY = 'ptt.batch.cols.' + BATCH;
    var MAX = 10;
    var COLORS = ['#7c3aed', '#0891b2', '#db2777', '#ea580c', '#4f46e5', '#0d9488', '#ca8a04', '#be123c', '#0369a1', '#15803d'];

    var pop = document.getElementById('calcPop');
    var openBtn = document.getElementById('calcOpen');
    var searchIn = document.getElementById('calcSearch');
    var listEl = document.getElementById('calcList');
    var cardsEl = document.getElementById('calcCards');
    var emptyEl = document.getElementById('calcEmpty');
    var kpiTotalEl = document.getElementById('kpiExtraTotal');
    var kpiSubEl = document.getElementById('kpiExtraSub');
    var boxes = listEl.querySelectorAll('input[type=checkbox]');

    var valid = {};
    boxes.forEach(function (b) { valid[b.value] = true; });

    var chosen = [];
    try { chosen = JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { chosen = []; }
    chosen = chosen.filter(function (c) { return valid[c]; }).slice(0, MAX);

    var totals = {};
    var ctl = null;
    var timer = null;

    function save() {
        try { localStorage.setItem(KEY, JSON.stringify(chosen)); } catch (e) {}
    }

    function esc(t) {
        return String(t).replace(/[&<>"]/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
        });
    }

    function fmt(n) {
        return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n ? Number(n) : 0);
    }

    function render() {
        var h = '', sum = 0, readyAll = chosen.length > 0;
        chosen.forEach(function (c, i) {
            var ok = Object.prototype.hasOwnProperty.call(totals, c);
            if (ok) sum += totals[c]; else readyAll = false;
            h += '<div class="cc" style="--c:' + COLORS[i % COLORS.length] + '">' +
                '<button type="button" class="x" data-c="' + esc(c) + '">✕</button>' +
                '<small>' + esc(c) + '</small>' +
                '<b>' + (ok ? fmt(totals[c]) + '<i>€</i>' : 'Calcul…') + '</b></div>';
        });
        if (chosen.length > 1) {
            h += '<div class="cc tot"><small>Somme des ' + chosen.length + ' colonnes</small>' +
                '<b>' + (readyAll ? fmt(sum) + '<i>€</i>' : 'Calcul…') + '</b></div>';
        }
        cardsEl.innerHTML = h;
        emptyEl.style.display = chosen.length ? 'none' : 'block';

        if (!chosen.length) {
            kpiTotalEl.innerHTML = '0,00<i>€</i>';
            kpiSubEl.textContent = 'Aucune colonne supplémentaire sélectionnée';
        } else {
            kpiTotalEl.innerHTML = (readyAll ? fmt(sum) : '…') + '<i>€</i>';
            kpiSubEl.textContent = chosen.length + ' colonne(s) calculée(s)';
        }

        boxes.forEach(function (b) { b.checked = chosen.indexOf(b.value) !== -1; });
    }

    function loadMissing() {
        var need = chosen.filter(function (c) { return !Object.prototype.hasOwnProperty.call(totals, c); });
        if (!need.length) return;
        if (ctl) ctl.abort();
        ctl = (typeof AbortController !== 'undefined') ? new AbortController() : null;

        var p = new URLSearchParams(QS);
        need.forEach(function (c) { p.append('cols[]', c); });

        fetch(SUM_URL + '?' + p.toString(), {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            signal: ctl ? ctl.signal : undefined
        })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                var byCol = d.by_col || {};
                need.forEach(function (c) { totals[c] = Number(byCol[c] || 0); });
                render();
            })
            .catch(function (e) {
                if (e && e.name === 'AbortError') return;
                need.forEach(function (c) { totals[c] = 0; });
                render();
            });
    }

    function refresh() {
        render();
        clearTimeout(timer);
        timer = setTimeout(loadMissing, 120);
    }

    openBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        pop.classList.toggle('show');
        if (pop.classList.contains('show')) setTimeout(function () { searchIn.focus(); }, 30);
    });

    document.addEventListener('click', function (e) {
        if (!pop.contains(e.target) && e.target !== openBtn) pop.classList.remove('show');
    });

    listEl.addEventListener('change', function (e) {
        var t = e.target;
        if (t.type !== 'checkbox') return;
        var idx = chosen.indexOf(t.value);
        if (t.checked && idx === -1) {
            if (chosen.length >= MAX) { t.checked = false; return; }
            chosen.push(t.value);
        } else if (!t.checked && idx !== -1) {
            chosen.splice(idx, 1);
        }
        save();
        refresh();
    });

    cardsEl.addEventListener('click', function (e) {
        var btn = e.target.closest('.x');
        if (!btn) return;
        var idx = chosen.indexOf(btn.getAttribute('data-c'));
        if (idx !== -1) {
            chosen.splice(idx, 1);
            save();
            render();
        }
    });

    searchIn.addEventListener('input', function () {
        var s = searchIn.value.trim().toLowerCase();
        listEl.querySelectorAll('label').forEach(function (lbl) {
            lbl.classList.toggle('hide', s !== '' && lbl.getAttribute('data-n').indexOf(s) === -1);
        });
    });

    refresh();
})();

// Filtres par colonne dans l'en-tête du tableau (sans affichage des prix)
(function () {
    var pop = document.getElementById('colPop');
    if (!pop) return;

    var VALUES_URL = pop.getAttribute('data-values');
    var titleEl = document.getElementById('colPopTitle');
    var textIn = document.getElementById('colPopText');
    var valsEl = document.getElementById('colPopVals');
    var keepEl = document.getElementById('colPopKeepFilters');
    var clearBtn = document.getElementById('colPopClear');
    var form = document.getElementById('colPopForm');

    var curFlt = @json($flt);
    var curSel = @json($sel);

    function rebuildHidden(excludeCol) {
        keepEl.innerHTML = '';
        Object.keys(curFlt).forEach(function (k) {
            if (k === excludeCol) return;
            var inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'flt[' + k + ']';
            inp.value = curFlt[k];
            keepEl.appendChild(inp);
        });
        Object.keys(curSel).forEach(function (k) {
            if (k === excludeCol) return;
            (curSel[k] || []).forEach(function (v) {
                var inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'sel[' + k + '][]';
                inp.value = v;
                keepEl.appendChild(inp);
            });
        });
    }

    function openColPop(btn, col) {
        titleEl.textContent = 'Filtrer · ' + col;
        textIn.name = 'flt[' + col + ']';
        textIn.value = curFlt[col] || '';
        rebuildHidden(col);

        var rect = btn.getBoundingClientRect();
        pop.style.top = Math.min(window.innerHeight - 340, rect.bottom + 6) + 'px';
        pop.style.left = Math.max(12, Math.min(window.innerWidth - 305, rect.left - 120)) + 'px';
        pop.classList.add('show');

        valsEl.innerHTML = '<div style="padding:10px;font-size:12px;color:var(--ink-400);">Chargement…</div>';
        fetch(VALUES_URL + '?col=' + encodeURIComponent(col), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(function (d) {
                var selected = curSel[col] || [];
                var html = '';
                (d.values || []).forEach(function (item) {
                    var raw = item.v === '' ? '__EMPTY__' : item.v;
                    var label = item.v === '' ? '(Vide)' : item.v;
                    var checked = selected.indexOf(raw) !== -1 ? 'checked' : '';
                    html += '<label><span class="lbl-l"><input type="checkbox" name="sel[' + col.replace(/"/g, '&quot;') + '][]" value="' + raw.replace(/"/g, '&quot;') + '" ' + checked + '><span>' + label.replace(/</g, '&lt;') + '</span></span><small>' + item.n + '</small></label>';
                });
                valsEl.innerHTML = html || '<div style="padding:10px;font-size:12px;color:var(--ink-400);">Aucune valeur' + (d.error ? ' (' + d.error + ')' : '') + '</div>';
            })
            .catch(function (e) {
                valsEl.innerHTML = '<div style="padding:10px;font-size:12px;color:#be123c;">Erreur de chargement (' + (e && e.message ? e.message : '?') + ')</div>';
            });
    }

    document.querySelectorAll('.th-flt').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            openColPop(btn, btn.getAttribute('data-col'));
        });
    });

    clearBtn.addEventListener('click', function () {
        textIn.value = '';
        valsEl.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = false; });
        form.submit();
    });

    document.addEventListener('click', function (e) {
        if (!pop.contains(e.target) && !e.target.closest('.th-flt')) pop.classList.remove('show');
    });
})();

// Chargement progressif des lignes du tableau (5000 lignes fluides)
(function () {
    var card = document.querySelector('.tbl-card');
    if (!card) return;
    var chunks = Array.prototype.slice.call(card.querySelectorAll('template.row-chunk'));
    var tbody = card.querySelector('tbody');
    if (!chunks.length || !tbody) return;
    var next = 0;
    function loadMore() {
        while (next < chunks.length && card.scrollHeight - card.scrollTop - card.clientHeight < 800) {
            var tpl = chunks[next++];
            tbody.appendChild(tpl.content);
            tpl.parentNode && tpl.parentNode.removeChild(tpl);
        }
    }
    card.addEventListener('scroll', loadMore, { passive: true });
    window.addEventListener('resize', loadMore);
    loadMore();
})();

// Modals Import & Colonne montant
(function () {
    function bindModal(openId, modalId, closeId) {
        var openBtn = document.getElementById(openId);
        var modal = document.getElementById(modalId);
        var closeBtn = document.getElementById(closeId);
        if (!openBtn || !modal) return;
        openBtn.addEventListener('click', function () { modal.classList.add('show'); });
        if (closeBtn) closeBtn.addEventListener('click', function () { modal.classList.remove('show'); });
        modal.addEventListener('click', function (e) { if (e.target === modal) modal.classList.remove('show'); });
    }
    bindModal('openImportBtn', 'importModal', 'closeImportBtn');
    bindModal('openMontantBtn', 'montantModal', 'closeMontantBtn');
})();
</script>
</body>
</html>