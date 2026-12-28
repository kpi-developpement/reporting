<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi mensuel · {{ ($societe ?? 'kyntus') === 'tesseo' ? 'Tisseo' : 'Kyntus' }}</title>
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
            --amber-soft: #fef6e6;
            --rose: #be123c;
            --slate-soft: #e9eff7;
        }

        /* Thème dédié TISSEO pour ne jamais confondre avec KYNTUS */
        body.soc-tesseo {
            --navy: #064e3b;
            --blue: #0d9488;
            --blue-50: #e6fbf6;
            --blue-100: #99f6e4;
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
                radial-gradient(1000px 550px at 5% -5%, rgba(26, 71, 214, 0.14), transparent 60%),
                radial-gradient(900px 550px at 98% 100%, rgba(13, 148, 136, 0.12), transparent 60%),
                linear-gradient(rgba(26, 71, 214, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(26, 71, 214, 0.04) 1px, transparent 1px);
            background-size: auto, auto, 44px 44px, 44px 44px;
        }

        body.soc-tesseo .bg {
            background:
                radial-gradient(1000px 550px at 5% -5%, rgba(13, 148, 136, 0.16), transparent 60%),
                radial-gradient(900px 550px at 98% 100%, rgba(6, 95, 70, 0.12), transparent 60%),
                linear-gradient(rgba(13, 148, 136, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(13, 148, 136, 0.045) 1px, transparent 1px);
            background-size: auto, auto, 44px 44px, 44px 44px;
        }

        .wrap {
            position: relative;
            z-index: 2;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 16px 95px;
        }

        /* En-tête */
        .head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin: 0 4px 20px;
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--blue-50);
            border: 1.5px solid var(--blue-100);
            color: var(--blue);
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .head h1 {
            margin: 12px 0 4px;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--ink-900);
        }

        .head h1 span { color: var(--blue); }
        .head p { margin: 0; font-size: 13.5px; font-weight: 800; color: var(--ink-500); }

        /* Outils & Boutons de filtre */
        .tools { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }

        .seg {
            display: inline-flex;
            align-items: center;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 13px;
            padding: 4px;
            gap: 3px;
            box-shadow: 0 6px 18px -10px rgba(10, 31, 82, 0.25);
        }

        .seg a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            color: var(--ink-700);
            text-decoration: none;
            transition: 0.18s;
        }

        .seg a:hover { background: var(--blue-50); color: var(--blue); }

        .seg a.on {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: #fff;
            box-shadow: 0 6px 14px -6px rgba(26, 71, 214, 0.65);
        }

        .seg.b2b a.on {
            background: linear-gradient(135deg, #065f46, #0d9488);
            box-shadow: 0 6px 14px -6px rgba(13, 148, 136, 0.75);
        }

        .seg .sp { width: 1px; align-self: stretch; background: var(--line-strong); margin: 4px 3px; }

        .seg a.btn-switch {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 9px;
            text-decoration: none;
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            background: #f1f5fc;
            color: var(--ink-700);
            transition: 0.18s;
        }
        .seg a.btn-switch:hover { background: var(--blue-50); color: var(--blue); }

        .seg a.btn-synth {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 9px;
            text-decoration: none;
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #065f46, #047857);
            color: #fff;
            box-shadow: 0 6px 14px -6px rgba(4, 120, 87, 0.75);
            transition: 0.18s;
        }
        .seg a.btn-synth:hover { filter: brightness(1.08); transform: translateY(-1px); background: linear-gradient(135deg, #065f46, #047857); color: #fff; }

        select.yr {
            padding: 10px 34px 10px 14px;
            border-radius: 13px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            font: 800 13.5px 'Plus Jakarta Sans', sans-serif;
            color: var(--ink-900);
            cursor: pointer;
            box-shadow: 0 6px 18px -10px rgba(10, 31, 82, 0.25);
        }

        /* Cartes KPI */
        .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }

        .kpi {
            position: relative;
            overflow: hidden;
            padding: 18px 20px;
            background: var(--white);
            border: 1.5px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 10px 26px -16px rgba(10, 31, 82, 0.25);
        }

        .kpi::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--c, var(--blue));
        }

        .kpi small {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 8px;
        }

        .kpi b {
            display: block;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--ink-900);
            font-variant-numeric: tabular-nums;
        }

        .kpi i { font-style: normal; font-size: 13px; color: var(--ink-500); font-weight: 800; margin-left: 4px; }
        .kpi .sub { margin-top: 5px; font-size: 12px; font-weight: 800; color: var(--ink-500); }

        /* Alertes & Légende */
        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 14px;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 800;
        }

        .alert.ok { background: var(--green-soft); border: 1.5px solid #6ee7b7; color: var(--green); }
        .alert.ko { background: #fff1f2; border: 1.5px solid #fda4af; color: var(--rose); }

        .legend {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: center;
            margin: 0 4px 12px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--ink-700);
        }

        .legend span { display: inline-flex; align-items: center; gap: 7px; }
        .legend i { display: inline-block; width: 22px; height: 15px; border-radius: 5px; border: 1.5px solid var(--line-strong); }
        .legend .l-in { background: #fff; }
        .legend .l-auto { background: #e8eef7; }
        .legend .l-dirty { background: #fef6e6; border-color: #f59e0b; }

        /* Tableau */
        .card {
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: 0 16px 40px -20px rgba(10, 31, 82, 0.3);
            overflow: hidden;
            max-height: none;
        }

        table, table.b2b {
            width: 100%;
            min-width: 0;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead th, thead tr.g1 th, thead tr.g2 th {
            position: static;
            background: #f1f5fc;
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 11px !important;
            font-weight: 900 !important;
            text-shadow: 0 0 0.6px currentColor;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-align: left;
            padding: 10px 6px;
            white-space: normal;
            line-height: 1.25;
            vertical-align: bottom;
            border-bottom: 1.5px solid var(--line-strong);
        }

        thead tr.g1 th {
            height: auto;
            text-align: center;
            font-size: 11.5px !important;
            font-weight: 900 !important;
            letter-spacing: 1px;
            border-bottom: 1.5px solid var(--line);
        }

        .gA { background: #e3edff !important; color: #1a47d6 !important; }
        body.soc-tesseo .gA { background: #ccfbf1 !important; color: #0f766e !important; }
        .gB { background: #dcfce7 !important; color: var(--green) !important; }
        .gC { background: #fef3c7 !important; color: var(--amber) !important; }
        .gD { background: #e6ecf5 !important; color: var(--ink-900) !important; }
        .gE { background: #ede9fe !important; color: #5b21b6 !important; }
        .gsep { border-left: 1.5px solid var(--line-strong); }
        th.r, td.r { text-align: right; }

        td {
            padding: 5px 4px;
            border-bottom: 1px solid var(--line);
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
            background: var(--white);
            color: var(--ink-900);
        }

        tbody tr:hover td { background: #f4f8ff; }
        body.soc-tesseo tbody tr:hover td { background: #f0fdfa; }
        tbody tr:focus-within td { background: #ebf3ff; }
        body.soc-tesseo tbody tr:focus-within td { background: #e6fbf6; }
        tbody tr:focus-within td.mois { box-shadow: inset 4px 0 0 var(--blue); }
        tr.qs td { border-top: 2px solid var(--line-strong); }

        td.mois {
            position: static;
            min-width: 0;
            display: table-cell;
            font-weight: 800;
            color: var(--ink-900);
            padding-left: 10px;
            font-size: 12.5px;
            border-right: 1.5px solid var(--line);
            overflow: hidden;
            text-overflow: ellipsis;
        }

        thead th.mois { padding-left: 10px; }
        tr.has td.mois { box-shadow: inset 4px 0 0 var(--blue); }

        td.mois .q {
            display: inline-block;
            margin-left: 6px;
            padding: 2px 6px;
            border-radius: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: rgba(10, 31, 82, 0.1);
            color: var(--ink-700);
        }

        tr.q-1 td.mois { background: #e8f0ff; }
        tr.q-2 td.mois { background: #e3f9ee; }
        tr.q-3 td.mois { background: #fef5e0; }
        tr.q-4 td.mois { background: #efeafd; }

        td.num { text-align: right; font-variant-numeric: tabular-nums; font-size: 12.5px; font-weight: 800; }
        td.att { color: var(--blue); font-weight: 800; }
        td.val, td.auto { background: #e9eff8 !important; color: var(--ink-900); font-weight: 800; }
        td.auto { text-align: center; }
        .dash { color: var(--ink-400); font-weight: 800; }

        th.fae-th { text-align: center !important; }
        td.fae-cell {
            text-align: center !important;
            background: #f6f4ff !important;
            color: #4c1d95;
            font-size: 13.5px;
            font-weight: 900;
            letter-spacing: 0.3px;
            text-shadow: 0 0 0.45px currentColor;
        }
        td.fae-cell.neg { color: var(--rose) !important; }
        tfoot td.fae-total {
            text-align: center !important;
            background: #ede9fe !important;
            color: #4c1d95 !important;
            font-size: 14px !important;
            font-weight: 900 !important;
            letter-spacing: 0.3px;
            text-shadow: 0 0 0.5px currentColor;
        }

        input.f, select.f {
            width: 100%;
            min-width: 0;
            height: 33px;
            padding: 0 7px;
            border-radius: 8px;
            border: 1.5px solid var(--line-strong);
            background: #fff;
            box-shadow: inset 0 1px 2px rgba(10, 31, 82, 0.06);
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            color: var(--ink-900);
            transition: 0.15s;
        }

        input.f.m { min-width: 0; padding: 0 7px; text-align: right; font-variant-numeric: tabular-nums; }
        input.f::placeholder { color: #9eb0cf; font-weight: 700; }
        input.f:hover, select.f:hover { border-color: var(--blue); }
        input.f:focus, select.f:focus {
            outline: none;
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 3px var(--blue-100);
        }

        input.f.m.txt { text-align: left; background: #fffbe6; border-color: #facc15; }
        input.f.dirty, select.f.dirty { background: #fef6e6; border-color: #f59e0b; }

        input.f[readonly], select.f[disabled] {
            background: #f1f5fb;
            cursor: default;
            color: var(--ink-700);
            opacity: 1;
            -webkit-appearance: none;
            appearance: none;
        }

        input.f[readonly]:hover, select.f[disabled]:hover { border-color: var(--line-strong); }

        select.f { cursor: pointer; font-weight: 800; }
        select.f[data-v="En cours"] { color: var(--blue); background: var(--blue-50); border-color: var(--blue-100); }
        select.f[data-v="Clos"] { color: var(--green); background: var(--green-soft); border-color: #6ee7b7; }
        select.f[data-v="En attente"] { color: var(--amber); background: var(--amber-soft); border-color: #fcd34d; }
        select.f[data-v="OUI"] { color: var(--green); background: var(--green-soft); border-color: #6ee7b7; }
        select.f[data-v="NON"] { color: var(--rose); background: #fff1f2; border-color: #fda4af; }
        select.f[data-v="ND"] { color: var(--ink-700); background: var(--slate-soft); }
        select.f[disabled] { text-align: left; }

        input.f[data-v="OUI"] { color: var(--green); background: var(--green-soft); border-color: #6ee7b7; }
        input.f[data-v="NON"] { color: var(--rose); background: #fff1f2; border-color: #fda4af; }
        input.f[data-v="ND"] { color: var(--ink-700); background: var(--slate-soft); }
        input.f[data-v="EN ATTENTE"] { color: var(--amber); background: var(--amber-soft); border-color: #fcd34d; }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            width: 100%;
            padding: 4px 6px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            background: transparent;
            color: var(--ink-400);
        }
        .badge[data-v="Clos"] { color: var(--green); background: var(--green-soft); border: 1px solid #6ee7b7; }
        .badge[data-v="En cours"] { color: var(--blue); background: var(--blue-50); border: 1px solid var(--blue-100); }

        tfoot td, tfoot td.mois {
            position: static;
            background: #e3ebf8;
            color: var(--ink-900);
            font-weight: 900;
            text-shadow: 0 0 0.4px currentColor;
            font-size: 13px;
            border-top: 2px solid var(--line-strong);
            border-bottom: 0;
            padding: 11px 6px;
        }

        .savebar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 40;
            display: flex;
            justify-content: center;
            pointer-events: none;
        }

        .savebar-in {
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 0 0 16px;
            padding: 11px 14px 11px 22px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            border: 1.5px solid var(--line-strong);
            border-radius: 16px;
            box-shadow: 0 20px 44px -14px rgba(10, 31, 82, 0.45);
        }

        .state { display: flex; align-items: center; gap: 9px; font-size: 13.5px; font-weight: 800; color: var(--ink-700); }
        .dot { width: 10px; height: 10px; border-radius: 50%; background: var(--green); }
        .savebar.changed .dot { background: #f59e0b; animation: pulse 1.2s infinite; }
        .savebar.changed .state { color: var(--amber); }

        @keyframes pulse { 50% { opacity: 0.35; } }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 11px;
            border: 0;
            cursor: pointer;
            color: #fff;
            font: 800 13.5px 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            box-shadow: 0 10px 20px -8px rgba(26, 71, 214, 0.65);
            transition: 0.2s;
        }

        .btn:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .btn:disabled { opacity: 0.45; cursor: not-allowed; transform: none; filter: none; }

        .note { margin: 14px 4px 0; font-size: 12.5px; font-weight: 800; color: var(--ink-500); line-height: 1.6; }

        .yr-col { display: flex; flex-direction: column; gap: 8px; align-items: stretch; }
        .btn-search {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 9px 14px; border-radius: 13px; border: 1.5px solid var(--line-strong);
            background: linear-gradient(135deg, #065f46, #0d9488); color: #fff; cursor: pointer;
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            box-shadow: 0 8px 18px -10px rgba(13, 148, 136, 0.8); transition: 0.18s;
        }
        .btn-search:hover { filter: brightness(1.08); transform: translateY(-1px); }

        .sx-back { position: fixed; inset: 0; z-index: 90; display: none; align-items: flex-start; justify-content: center;
            padding: 8vh 16px 16px; background: rgba(9, 19, 43, 0.5); backdrop-filter: blur(3px); }
        .sx-back.open { display: flex; }
        .sx { width: 100%; max-width: 720px; max-height: 80vh; display: flex; flex-direction: column; overflow: hidden;
            background: var(--white); border: 1.5px solid var(--line-strong); border-radius: 18px;
            box-shadow: 0 30px 70px -20px rgba(10, 31, 82, 0.6); }
        .sx-head { display: flex; align-items: center; gap: 10px; padding: 16px 18px 12px; }
        .sx-head h3 { margin: 0; font-size: 17px; font-weight: 800; flex: 1; }
        .sx-soc { padding: 4px 12px; border-radius: 999px; font: 800 11px 'JetBrains Mono', monospace; letter-spacing: 1px;
            text-transform: uppercase; background: #ebf2ff; color: #1a47d6; border: 1.5px solid #d6e4ff; }
        .sx-soc.tesseo { background: #e6fbf6; color: #0d9488; border-color: #99e6d8; }
        .sx-x { border: 0; background: var(--slate-soft); width: 32px; height: 32px; border-radius: 10px; cursor: pointer; color: var(--ink-700); font-size: 15px; }
        .sx-inp { display: flex; align-items: center; gap: 10px; margin: 0 18px 12px; padding: 0 14px; height: 48px;
            border: 1.5px solid var(--line-strong); border-radius: 13px; background: #fff; }
        .sx-inp:focus-within { border-color: var(--blue); box-shadow: 0 0 0 3px var(--blue-100); }
        .sx-inp input { flex: 1; border: 0; outline: 0; background: transparent; font: 800 15px 'Plus Jakarta Sans', sans-serif; color: var(--ink-900); }
        .sx-inp i { color: var(--ink-400); }
        .sx-body { overflow: auto; padding: 0 18px 18px; }
        .sx-info { padding: 22px 6px; text-align: center; color: var(--ink-500); font-size: 13.5px; }
        .sx-sum { margin: 2px 2px 10px; font-size: 12.5px; color: var(--ink-500); }
        .sx-res { display: block; text-decoration: none; color: inherit; margin-bottom: 9px; padding: 12px 14px;
            border: 1.5px solid var(--line); border-radius: 13px; background: #fff; transition: 0.15s; }
        .sx-res:hover { border-color: var(--blue); background: var(--blue-50); transform: translateX(2px); }
        .sx-top { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 7px; }
        .sx-tag { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; background: var(--blue-50); color: var(--blue); border: 1px solid var(--blue-100); }
        .sx-tag.b2b { background: #e6fbf6; color: #0d9488; border-color: #99e6d8; }
        .sx-when { font-size: 13.5px; font-weight: 800; color: var(--ink-900); }
        .sx-go { margin-left: auto; font-size: 12px; color: var(--blue); }
        .sx-m { display: flex; gap: 8px; align-items: baseline; font-size: 12.5px; color: var(--ink-500); }
        .sx-m b { color: var(--ink-900); font-family: 'JetBrains Mono', monospace; font-size: 12.5px; }
        .sx-m mark { background: #fde68a; color: inherit; border-radius: 3px; padding: 0 2px; }

        input.f.dup { background: #fff1f2 !important; border-color: #e11d48 !important; color: #be123c; }
        .dup-banner {
            display: none;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 10px;
            margin: 0 0 14px;
            padding: 10px 14px;
            border-radius: 12px;
            background: #fff1f2;
            border: 1.5px solid #fda4af;
            color: var(--rose);
            font-size: 13px;
            font-weight: 800;
        }
        .dup-banner.show { display: flex; }
        .dup-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #fff;
            border: 1.5px solid #fda4af;
            color: var(--ink-900);
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.15s;
        }
        .dup-chip:hover { background: var(--rose); border-color: var(--rose); color: #fff; }
        .dup-chip:hover b { color: #fff; }
        .dup-chip b { font-family: 'JetBrains Mono', monospace; color: var(--rose); }

        .dup-grp { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .dup-accept {
            border: 1.5px solid #6ee7b7;
            background: var(--green-soft);
            color: var(--green);
            border-radius: 999px;
            padding: 5px 12px;
            cursor: pointer;
            font: 800 12px 'Plus Jakarta Sans', sans-serif;
            transition: 0.15s;
        }
        .dup-accept:hover { background: var(--green); border-color: var(--green); color: #fff; }
        .dup-ok {
            display: none;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin: 0 0 14px;
            font-size: 12.5px;
            color: var(--ink-500);
        }
        .dup-ok.show { display: flex; }
        .dup-ok-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--green-soft);
            border: 1.5px solid #6ee7b7;
            color: var(--green);
        }
        .dup-ok-chip b { font-family: 'JetBrains Mono', monospace; }
        .dup-ok-chip button { border: 0; background: none; color: var(--rose); cursor: pointer; font-weight: 800; padding: 0 2px; }

        tr.hit td { background: #fff8d6 !important; }
        tr.hit td.mois { box-shadow: inset 4px 0 0 #f59e0b; }
        input.f.found, select.f.found { background: #fde68a !important; border-color: #f59e0b !important; }
        td.found { background: #fde68a !important; box-shadow: inset 0 0 0 2px #f59e0b; }

        /* MODALE SUIVI DES ÉTAPES */
        td.mois.et-click { cursor: pointer; }
        td.mois.et-click:hover { background: var(--blue-50); }

        .et-tag {
            display: inline-flex; align-items: center; gap: 4px;
            margin-left: 6px; padding: 2px 8px; border-radius: 999px;
            font-size: 10.5px; font-weight: 800; white-space: nowrap; vertical-align: middle;
            background: var(--slate-soft); color: var(--ink-500);
        }
        .et-tag.k { color: var(--blue); background: var(--blue-50); border: 1px solid #93c5fd; }
        .et-tag.b { color: var(--amber); background: var(--amber-soft); border: 1px solid #fcd34d; }
        .et-tag.c { color: var(--green); background: var(--green-soft); border: 1px solid #6ee7b7; }
        .et-tag.w { color: #fff; background: var(--rose); border: 1px solid var(--rose); }

        .et-back {
            position: fixed; inset: 0; z-index: 70;
            display: none; align-items: flex-start; justify-content: center;
            padding: 6vh 16px 24px;
            background: rgba(9, 19, 43, .55);
            backdrop-filter: blur(6px);
        }
        .et-back.show { display: flex; }

        .et-box {
            width: 100%; max-width: 820px; max-height: 88vh; overflow: auto;
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(255,255,255,.7);
            box-shadow: 0 30px 80px -24px rgba(9, 19, 43, .55), 0 6px 20px -8px rgba(9,19,43,.25);
            padding: 22px 24px 24px;
            animation: etIn .22s ease-out;
        }
        @keyframes etIn { from { transform: translateY(10px) scale(.98); opacity: 0; } to { transform: none; opacity: 1; } }

        .et-box h3 {
            margin: 0 0 18px; display: flex; align-items: center; gap: 12px;
            font-size: 17px; font-weight: 800; letter-spacing: -.2px; color: var(--ink-900);
        }
        .et-box h3 > i {
            display: inline-flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 11px;
            background: var(--blue-50); color: var(--blue); font-size: 15px;
        }
        .et-box h3 .x {
            margin-left: auto; border: 0; background: var(--slate-soft);
            width: 34px; height: 34px; border-radius: 50%;
            cursor: pointer; color: var(--ink-500); font-size: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            transition: .15s;
        }
        .et-box h3 .x:hover { background: #dfe6f0; color: var(--ink-900); }

        .et-sit {
            display: flex; align-items: center; gap: 12px;
            margin: 0 0 18px; padding: 14px 16px;
            border-radius: 14px;
            background: var(--slate-soft);
            border: 1.5px solid transparent;
            color: var(--ink-700); font-size: 13.5px;
        }
        .et-sit .et-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--blue); flex: 0 0 auto; }
        .et-sit b { color: var(--ink-900); }
        .et-sit .et-meta { margin-left: auto; display: flex; gap: 14px; font-size: 12px; color: var(--ink-500); }
        .et-sit.warn { background: #fff1f2; border-color: #fecdd3; color: var(--rose); }
        .et-sit.warn .et-dot { background: var(--rose); }
        .et-sit.ok { background: var(--green-soft); border-color: #a7f3d0; color: var(--green); }
        .et-sit.ok .et-dot { background: var(--green); }

        .et-label {
            display: block; margin: 18px 0 8px;
            font-size: 10.5px; letter-spacing: .08em; text-transform: uppercase;
            color: var(--ink-400); font-weight: 800;
        }

        .et-flow {
            display: flex; flex-wrap: nowrap; overflow-x: auto;
            padding: 2px 0 10px; gap: 6px;
            scrollbar-width: thin;
        }
        .et-step {
            flex: 1 0 150px; max-width: 200px; min-height: 56px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 3px; padding: 8px 16px;
            text-align: center;
            font: 800 12px 'Plus Jakarta Sans', sans-serif;
            color: #fff;
            clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 50%, calc(100% - 14px) 100%, 0 100%, 14px 50%);
        }
        .et-step:first-child { clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 50%, calc(100% - 14px) 100%, 0 100%); }
        .et-step small { font-size: 10px; opacity: .9; font-weight: 700; }
        .et-step.now { box-shadow: inset 0 0 0 2px rgba(255,255,255,.6); }
        .et-step.late { animation: etPulse 1.6s ease-in-out infinite; }
        @keyframes etPulse { 50% { filter: brightness(1.15); } }

        .et-choix { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 4px; }
        .et-choix button {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 14px; border-radius: 10px;
            background: #fff; cursor: pointer;
            font: 800 12.5px 'Plus Jakarta Sans', sans-serif;
            border: 1.5px solid var(--line-strong);
            color: var(--ink-700);
            transition: .15s;
        }
        .et-choix button:hover { transform: translateY(-1px); box-shadow: 0 6px 14px -8px rgba(10,31,82,.35); }
        .et-choix button:active { transform: none; }

        .et-box input[type=date] {
            width: 100%; font: 800 13.5px 'Plus Jakarta Sans', sans-serif;
            padding: 10px 12px;
            border: 1.5px solid var(--line-strong); border-radius: 11px;
            background: #fff; color: var(--ink-900);
            transition: .15s;
        }
        .et-box input[type=date]:focus {
            outline: none; border-color: var(--blue);
            box-shadow: 0 0 0 3px var(--blue-100);
        }

        .et-hist { margin-top: 18px; border-top: 1.5px solid var(--line); padding-top: 12px; }
        .et-hist .it {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 10px; border-radius: 10px;
            font-size: 12.5px; color: var(--ink-700);
            transition: background .15s;
        }
        .et-hist .it:hover { background: #f6f9ff; }
        .et-hist .it .bullet { width: 8px; height: 8px; border-radius: 50%; background: var(--blue); flex: 0 0 auto; }
        .et-hist .it b { color: var(--ink-900); min-width: 120px; }
        .et-hist .it span { color: var(--ink-400); }
        .et-hist .it .by { margin-left: auto; color: var(--ink-400); font-size: 11.5px; }
        .et-hist .it .del {
            border: 0; background: none; color: var(--rose); cursor: pointer;
            padding: 4px 6px; border-radius: 6px; opacity: .55;
            transition: .15s;
        }
        .et-hist .it .del:hover { opacity: 1; background: #fff1f2; }

        .et-banner {
            margin: 0 0 14px; padding: 12px 16px;
            border-radius: 14px;
            background: #fff1f2; border: 1.5px solid #fecdd3;
            color: var(--rose); font-size: 13px; display: none;
        }
        .et-banner.show { display: block; }
        .et-banner .t { display: flex; align-items: center; gap: 8px; font-weight: 800; }
        .et-banner .l { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px; }
        .et-banner a {
            text-decoration: none; background: #fff;
            border: 1px solid #fecdd3; border-radius: 999px;
            padding: 4px 12px; color: var(--ink-900); font-size: 12px;
        }
        .et-banner a:hover { border-color: var(--rose); }
        .et-banner a b { color: var(--rose); }

        .et-mini { display: flex; margin-top: 4px; height: 7px; }
        .et-mini i {
            flex: 1; height: 7px; margin-right: -1px; background: #c9d4e8;
            clip-path: polygon(0 0, calc(100% - 4px) 0, 100% 50%, calc(100% - 4px) 100%, 0 100%, 4px 50%);
        }

        @media(max-width: 1500px) { td.mois .q { display: none; } }
        @media(max-width: 1000px) { .kpis { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width: 520px) {
            .kpis { grid-template-columns: 1fr; }
            .head h1 { font-size: 24px; }
            .et-box { padding: 18px 16px; border-radius: 18px; }
            .et-box h3 { font-size: 15px; }
            .et-step { flex-basis: 130px; min-height: 50px; font-size: 11px; }
        }
    </style>
    @include('partials.favicon')
</head>
<body class="{{ ($societe ?? 'kyntus') === 'tesseo' ? 'soc-tesseo' : 'soc-kyntus' }}">
@php
    $clean = fn ($v) => str_replace([' ', "\xc2\xa0", "\xe2\x80\xaf", '€'], '', (string) $v);
    $isNum = fn ($v) => $v !== null && $v !== '' && is_numeric(str_replace(',', '.', $clean($v)));
    $toNum = fn ($v) => $isNum($v) ? (float) str_replace(',', '.', $clean($v)) : 0.0;
    $nf = static function ($v) use ($isNum, $toNum) {
        if ($v === null or $v === '') {
            return '—';
        }
        return $isNum($v) ? number_format($toNum($v), 2, ',', ' ') : (string) $v;
    };
    $raw = static function ($v) use ($isNum, $toNum) {
        if ($v === null or $v === '') {
            return '';
        }
        return $isNum($v) ? number_format($toNum($v), 2, ',', ' ') : (string) $v;
    };
    $u   = auth()->user();
    $okK = (($u->role ?? '') === 'admin' || ($u->can_kyntus ?? false));
    $okT = (($u->role ?? '') === 'admin' || ($u->can_tesseo ?? false));

    $moisNoms   = [1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre'];
    $savedType  = $saved->get($activeType);
    $b2bTypes   = array_values(array_intersect($types, $b2bTypes));
    $stdTypes   = array_values(array_diff($types, $b2bTypes));
    $faeByMonth = $faeByMonth ?? [];

    $synthCurrent = [];
    foreach ($types as $tItem) {
        $isTB2b = in_array($tItem, $b2bTypes, true);
        $sMap   = $saved->get($tItem);
        $mVal   = [];
        $mAtt   = [];
        $sumVal = 0.0;
        $sumAtt = 0.0;
        for ($mm = 1; $mm <= 12; $mm++) {
            $rowItem = $sMap ? $sMap->get($mm) : null;
            $vAtt = $toNum($rowItem->mt_attachement ?? null);
            $vVal = $isTB2b
                ? ($toNum($rowItem->delta_lie ?? null) + $toNum($rowItem->delta_wsf ?? null))
                : ($toNum($rowItem->montant_facture ?? null) + $toNum($rowItem->delta_vf ?? null));
            $vAtt = round($vAtt, 2);
            $vVal = round($vVal, 2);
            $mAtt[] = $vAtt;
            $mVal[] = $vVal;
            $sumAtt += $vAtt;
            $sumVal += $vVal;
        }
        $synthCurrent[$tItem] = [
            'isB2b'    => $isTB2b,
            'valide'   => $mVal,
            'att'      => $mAtt,
            'totalVal' => round($sumVal, 2),
            'totalAtt' => round($sumAtt, 2),
            'url'      => route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $tItem]),
        ];
    }

    $synthPayload = [
        'societe' => $societe,
        'annee'   => (int) $annee,
        'types'   => array_values((array) $types),
        'data'    => $synthCurrent,
    ];

    $tot = ['att' => 0, 'mf' => 0, 'dv' => 0, 'lie' => 0, 'wsf' => 0, 'fae' => 0];
    foreach ($moisNoms as $m => $nom) {
        $r = $savedType ? $savedType->get($m) : null;
        $mfRow = $r->montant_facture ?? null;
        $dvRow = $r->delta_vf ?? null;
        $tot['att'] += $toNum($r->mt_attachement ?? null);
        $tot['mf']  += $toNum($mfRow);
        $tot['dv']  += $toNum($dvRow);
        $tot['lie'] += $toNum($r->delta_lie ?? null);
        $tot['wsf'] += $toNum($r->delta_wsf ?? null);
        if (!$isB2b) {
            $isRowClos = ($mfRow !== null && $dvRow !== null)
                or (strcasecmp(trim((string) $mfRow), 'clos') === 0)
                or (strcasecmp(trim((string) $dvRow), 'clos') === 0);
            if (!$isRowClos && isset($faeByMonth[$m]) && $faeByMonth[$m] !== null) {
                $tot['fae'] += (float) $faeByMonth[$m];
            }
        }
    }
    $totVal = $isB2b ? ($tot['lie'] + $tot['wsf']) : ($tot['mf'] + $tot['dv']);
    $taux = $tot['att'] > 0 ? round($totVal / $tot['att'] * 100, 1) : null;
    $socLabel = $societe === 'tesseo' ? 'Tisseo' : 'Kyntus';
    $hl  = (int) request('hl');
    $hq  = (string) request('hq', '');
    $hc  = (string) request('hc', '');
    $ro  = $canEdit ? '' : 'readonly';
    $dis = $canEdit ? '' : 'disabled';
@endphp

<script type="application/json" id="suiviSynthData">@json($synthPayload)</script>

<div class="bg" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'suivi', 'tbMax' => 2200])

<div class="wrap">
    <div class="head">
        <div>
            <span class="kicker">
                <i class="fa-solid {{ $societe === 'tesseo' ? 'fa-city' : 'fa-building' }}"></i>
                Suivi mensuel · {{ $socLabel }}
            </span>
            <h1>{{ $socLabel }} <span>· {{ $activeType }}</span> · {{ $annee }}</h1>
            <p>Espace strictement dédié à {{ $socLabel }} — attachement, facturation et validation mois par mois.</p>
        </div>

        <div class="tools">
            <div class="seg">
                @if($okK && $okT)
                    <a class="btn-switch" href="{{ route('suivi.index') }}" title="Retour au choix de l'entreprise">
                        <i class="fa-solid fa-arrow-left"></i> Changer d'entreprise
                    </a>
                    <span class="sp"></span>
                @endif
                <a class="btn-synth" href="{{ route('suivi.synthese', ['societe' => $societe, 'annee' => $annee, 'type' => $activeType]) }}" title="Ouvrir la Synthèse VF {{ $socLabel }}">
                    <i class="fa-solid fa-coins"></i> Synthèse VF
                </a>
            </div>

            <div class="seg">
                @foreach($stdTypes as $t)
                    <a class="{{ $activeType === $t ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $t]) }}">{{ $t }}</a>
                @endforeach
            </div>

            @if(count($b2bTypes) > 0)
            <div class="seg b2b">
                @foreach($b2bTypes as $t)
                    <a class="{{ $activeType === $t ? 'on' : '' }}" href="{{ route('suivi.index', ['societe' => $societe, 'annee' => $annee, 'type' => $t]) }}"><i class="fa-solid fa-briefcase"></i> {{ $t }}</a>
                @endforeach
            </div>
            @endif

            <div class="yr-col">
                @if(\Illuminate\Support\Facades\Route::has('suivi.search'))
                    <button type="button" class="btn-search" id="openSearch"><i class="fa-solid fa-magnifying-glass"></i> Rechercher</button>
                @endif
                <select class="yr" onchange="location.href=this.value">
                    @foreach($years as $y)
                        <option value="{{ route('suivi.index', ['societe' => $societe, 'annee' => $y, 'type' => $activeType]) }}" {{ (int) $y === (int) $annee ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <section class="kpis">
        <div class="kpi" style="--c:{{ $societe === 'tesseo' ? '#0d9488' : '#1a47d6' }}">
            <small>MT Attachement</small>
            <b id="k-att">{{ number_format($tot['att'], 2, ',', ' ') }}<i>€</i></b>
            <div class="sub">Saisie manuelle</div>
        </div>
        @if($isB2b)
            <div class="kpi" style="--c:#0d9488">
                <small>DELTA LIE</small>
                <b id="k-lie">{{ number_format($tot['lie'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul {{ $annee }}</div>
            </div>
            <div class="kpi" style="--c:#b45309">
                <small>DELTA WSF</small>
                <b id="k-wsf">{{ number_format($tot['wsf'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul {{ $annee }}</div>
            </div>
        @else
            <div class="kpi" style="--c:#0d9488">
                <small>Montant facturé</small>
                <b id="k-mf">{{ number_format($tot['mf'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Cumul {{ $annee }}</div>
            </div>
            <div class="kpi" style="--c:#b45309">
                <small>DELTA VF</small>
                <b id="k-dv">{{ number_format($tot['dv'], 2, ',', ' ') }}<i>€</i></b>
                <div class="sub">Écart de validation</div>
            </div>
        @endif
        <div class="kpi" style="--c:#047857">
            <small>MT validé VF</small>
            <b id="k-val">{{ number_format($totVal, 2, ',', ' ') }}<i>€</i></b>
            <div class="sub" id="k-taux">{{ $taux !== null ? $taux . ' % de l\'attachement' : 'Pas d\'attachement' }}</div>
        </div>
    </section>

    @if(\Illuminate\Support\Facades\Route::has('suivi.doublons'))
        <div class="dup-banner" id="dupBanner"></div>
        <div class="dup-ok" id="dupOk"></div>
    @endif

    @if(session('success'))
        <div class="alert ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert ko">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>@foreach($errors->all() as $e){{ $e }}<br>@endforeach</span>
        </div>
    @endif

    @if($canEdit)
        <div class="legend">
            <span><i class="l-in"></i> Case à remplir</span>
            <span><i class="l-auto"></i> Calcul automatique (ne pas remplir)</span>
            <span><i class="l-dirty"></i> Modifié, pas encore enregistré</span>
            <span><i class="fa-solid fa-keyboard"></i> Entrée = ligne suivante</span>
        </div>
    @endif

    @php
        $etapeData = \Illuminate\Support\Facades\Schema::hasTable('suivi_etapes')
            ? [
                'panel'  => \App\Http\Controllers\SuiviEtapeController::panel($societe, $activeType, (int) $annee),
                'alerts' => \App\Http\Controllers\SuiviEtapeController::alerts($societe),
            ]
            : null;
    @endphp

    <div class="et-banner" id="etBanner"></div>

    <form method="POST" action="{{ $canEdit ? route('suivi.save') : '#' }}" autocomplete="off" id="suiviForm" data-b2b="{{ $isB2b ? 1 : 0 }}">
        @csrf
        <datalist id="dl-delta"><option value="OUI"><option value="NON"><option value="ND"><option value="EN ATTENTE"></datalist>
        <input type="hidden" name="societe" value="{{ $societe }}">
        <input type="hidden" name="type" value="{{ $activeType }}">
        <input type="hidden" name="annee" value="{{ $annee }}">

        <div class="card">
            <table class="{{ $isB2b ? 'b2b' : '' }}">
                @if($isB2b)
                <colgroup>
                    <col style="width:8%"><col style="width:8%"><col style="width:7.5%"><col style="width:8%"><col style="width:8%"><col style="width:8%"><col style="width:5.5%">
                    <col style="width:7.5%"><col style="width:8.5%"><col style="width:7.5%"><col style="width:8.5%"><col style="width:7.5%"><col style="width:7.5%">
                </colgroup>
                @else
                <colgroup>
                    <col style="width:7.5%"><col style="width:8.5%"><col style="width:8.5%"><col style="width:8.5%"><col style="width:8.5%"><col style="width:8.5%"><col style="width:6%"><col style="width:4.5%">
                    <col style="width:5.5%"><col style="width:5.5%"><col style="width:8%"><col style="width:5.5%"><col style="width:7.5%"><col style="width:7.5%">
                </colgroup>
                @endif
                <thead>
                @if($isB2b)
                    <tr class="g1">
                        <th class="mois gD" rowspan="2" style="top:0;vertical-align:bottom">Mois</th>
                        <th class="gA gsep" colspan="5">Facturation</th>
                        <th class="gB gsep" colspan="1">Validation</th>
                        <th class="gE gsep" colspan="4">Delta facturé</th>
                        <th class="gD gsep" colspan="2">Commandes</th>
                    </tr>
                    <tr class="g2">
                        <th class="r gsep">MT Attachement</th>
                        <th class="r">Montant facturé</th>
                        <th class="r">DELTA LIE</th>
                        <th class="r">DELTA WSF</th>
                        <th class="r">MT validé VF</th>
                        <th class="gsep">État</th>
                        <th class="gsep">MT DELTA facturé LIE ?</th>
                        <th>Réf. facture DELTA LIE</th>
                        <th>MT DELTA facturé WSF ?</th>
                        <th>Réf. facture DELTA WSF</th>
                        <th class="gsep">N° commande LIE</th>
                        <th>N° commande WSF</th>
                    </tr>
                @else
                    <tr class="g1">
                        <th class="mois gD" rowspan="2" style="top:0;vertical-align:bottom">Mois</th>
                        <th class="gA gsep" colspan="4">Facturation</th>
                        <th class="gE gsep">FAE</th>
                        <th class="gB gsep" colspan="3">Validation</th>
                        <th class="gC gsep" colspan="2">Facture 90 %</th>
                        <th class="gD gsep" colspan="3">Delta &amp; commande</th>
                    </tr>
                    <tr class="g2">
                        <th class="r gsep">MT Attachement</th>
                        <th class="r">Montant facturé</th>
                        <th class="r">DELTA VF</th>
                        <th class="r">MT validé VF</th>
                        <th class="gsep fae-th">FAE</th>
                        <th class="gsep">État</th>
                        <th>CQ</th>
                        <th>% validation</th>
                        <th class="gsep">MT 90 % compta</th>
                        <th>Réf. facture 90 %</th>
                        <th class="gsep">MT delta facturé</th>
                        <th>Réf. facture delta</th>
                        <th>N° commande</th>
                    </tr>
                @endif
                </thead>

                <tbody>
                @foreach($moisNoms as $m => $nom)
                    @php
                        $r   = $savedType ? $savedType->get($m) : null;
                        $a   = $r->mt_attachement ?? null;
                        $mf  = $r->montant_facture ?? null;
                        $dv  = $r->delta_vf ?? null;
                        $lie = $r->delta_lie ?? null;
                        $wsf = $r->delta_wsf ?? null;
                        if ($isB2b) {
                            $hasB2bNum = ($isNum($lie) or $isNum($wsf));
                            $mv = $hasB2bNum ? round($toNum($lie) + $toNum($wsf), 2) : null;
                            if ($lie !== null && $wsf !== null) {
                                $etatAuto = 'Clos';
                            } elseif ($lie !== null or $wsf !== null) {
                                $etatAuto = 'En cours';
                            } else {
                                $etatAuto = '';
                            }
                        } else {
                            $hasStdNum = ($isNum($mf) or $isNum($dv));
                            $mv = $hasStdNum ? round($toNum($mf) + $toNum($dv), 2) : null;
                            $etatAuto = ($mf !== null && $dv !== null) ? 'Clos' : ($mf !== null ? 'En cours' : '');
                        }
                        $m90 = old("rows.$m.mt90_compta", $r->mt90_compta ?? '');
                        $mdl = old("rows.$m.mt_delta_facture", $r->mt_delta_facture ?? '');
                        $mdw = old("rows.$m.mt_delta_wsf_facture", $r->mt_delta_wsf_facture ?? '');
                    @endphp

                    <tr class="q-{{ (int) ceil($m / 3) }} {{ $m > 1 && $m % 3 === 1 ? 'qs' : '' }} {{ $a !== null ? 'has' : '' }} {{ $hl === $m ? 'hit' : '' }}" data-row="{{ $m }}">
                        <td class="mois{{ $etapeData ? ' et-click' : '' }}" @if($etapeData) data-etm="{{ $m }}" title="Cliquer pour suivre les étapes de ce mois" @endif>{{ $nom }} <span class="q">T{{ (int) ceil($m / 3) }}</span>@if($etapeData)<span class="et-tag" data-ett="{{ $m }}"></span><div class="et-mini" data-etf="{{ $m }}"></div>@endif</td>

                        <td class="gsep">
                            <input class="f m js-att" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][mt_attachement]" value="{{ old("rows.$m.mt_attachement", $raw($a)) }}" {{ $ro }}>
                        </td>
                        <td>
                            <input class="f m js-mf" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][montant_facture]" value="{{ old("rows.$m.montant_facture", $raw($mf)) }}" {{ $ro }}>
                        </td>

                        @if($isB2b)
                            <td><input class="f m js-lie" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][delta_lie]" value="{{ old("rows.$m.delta_lie", $raw($lie)) }}" {{ $ro }}></td>
                            <td><input class="f m js-wsf" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][delta_wsf]" value="{{ old("rows.$m.delta_wsf", $raw($wsf)) }}" {{ $ro }}></td>
                            <td class="num val js-val">{!! $mv !== null ? $nf($mv) : '<span class="dash">—</span>' !!}</td>
                            <td class="gsep auto"><span class="badge etat-auto" data-v="{{ $etatAuto }}">{{ $etatAuto !== '' ? $etatAuto : '—' }}</span></td>

                            <td class="gsep"><input class="f js-yn" list="dl-delta" type="text" maxlength="50" placeholder="OUI / NON…" name="rows[{{ $m }}][mt_delta_facture]" value="{{ $mdl }}" data-v="{{ strtoupper(trim((string) $mdl)) }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta]" value="{{ old("rows.$m.ref_facture_delta", $r->ref_facture_delta ?? '') }}" {{ $ro }}></td>
                            <td><input class="f js-yn" list="dl-delta" type="text" maxlength="50" placeholder="OUI / NON…" name="rows[{{ $m }}][mt_delta_wsf_facture]" value="{{ $mdw }}" data-v="{{ strtoupper(trim((string) $mdw)) }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta_wsf]" value="{{ old("rows.$m.ref_facture_delta_wsf", $r->ref_facture_delta_wsf ?? '') }}" {{ $ro }}></td>

                            <td class="gsep"><input class="f" type="text" name="rows[{{ $m }}][numero_commande]" value="{{ old("rows.$m.numero_commande", $r->numero_commande ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][numero_commande_wsf]" value="{{ old("rows.$m.numero_commande_wsf", $r->numero_commande_wsf ?? '') }}" {{ $ro }}></td>
                        @else
                            @php
                                $rawFae = $faeByMonth[$m] ?? null;
                                $isRowClos = ($etatAuto === 'Clos')
                                    or (strcasecmp(trim((string) $mf), 'clos') === 0)
                                    or (strcasecmp(trim((string) $dv), 'clos') === 0);
                                $fae = $isRowClos ? 0.0 : $rawFae;
                            @endphp
                            <td><input class="f m js-dv" type="text" maxlength="100" placeholder="0,00 ou texte" name="rows[{{ $m }}][delta_vf]" value="{{ old("rows.$m.delta_vf", $raw($dv)) }}" {{ $ro }}></td>
                            <td class="num val js-val">{!! $mv !== null ? $nf($mv) : '<span class="dash">—</span>' !!}</td>
                            <td class="num val gsep fae-cell {{ ($fae !== null && $fae < 0) ? 'neg' : '' }}" data-base-fae="{{ $rawFae !== null ? $rawFae : '' }}">{!! $fae !== null ? $nf($fae) : '<span class="dash">—</span>' !!}</td>
                            <td class="gsep auto"><span class="badge etat-auto" data-v="{{ $etatAuto }}">{{ $etatAuto !== '' ? $etatAuto : '—' }}</span></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][cq]" value="{{ old("rows.$m.cq", $r->cq ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][pct_validation]" value="{{ old("rows.$m.pct_validation", $r->pct_validation ?? '') }}" {{ $ro }}></td>
                            <td class="gsep">
                                <select class="f" name="rows[{{ $m }}][mt90_compta]" data-v="{{ $m90 }}" {{ $dis }}>
                                    <option value=""></option>
                                    @foreach($ouinon as $o)<option value="{{ $o }}" {{ $m90 === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                                </select>
                            </td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_90]" value="{{ old("rows.$m.ref_facture_90", $r->ref_facture_90 ?? '') }}" {{ $ro }}></td>
                            <td class="gsep">
                                <select class="f" name="rows[{{ $m }}][mt_delta_facture]" data-v="{{ $mdl }}" {{ $dis }}>
                                    <option value=""></option>
                                    @foreach($ouinon as $o)<option value="{{ $o }}" {{ $mdl === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
                                </select>
                            </td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][ref_facture_delta]" value="{{ old("rows.$m.ref_facture_delta", $r->ref_facture_delta ?? '') }}" {{ $ro }}></td>
                            <td><input class="f" type="text" name="rows[{{ $m }}][numero_commande]" value="{{ old("rows.$m.numero_commande", $r->numero_commande ?? '') }}" {{ $ro }}></td>
                        @endif
                    </tr>
                @endforeach
                </tbody>

                <tfoot>
                <tr>
                    <td class="mois">Total {{ $annee }}</td>
                    <td class="num gsep" id="t-att">{{ number_format($tot['att'], 2, ',', ' ') }}</td>
                    <td class="num" id="t-mf">{{ number_format($tot['mf'], 2, ',', ' ') }}</td>
                    @if($isB2b)
                        <td class="num" id="t-lie">{{ number_format($tot['lie'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-wsf">{{ number_format($tot['wsf'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-val">{{ number_format($totVal, 2, ',', ' ') }}</td>
                        <td colspan="7"></td>
                    @else
                        <td class="num" id="t-dv">{{ number_format($tot['dv'], 2, ',', ' ') }}</td>
                        <td class="num" id="t-val">{{ number_format($totVal, 2, ',', ' ') }}</td>
                        <td class="num gsep fae-total" id="t-fae">{{ number_format($tot['fae'], 2, ',', ' ') }}</td>
                        <td colspan="8"></td>
                    @endif
                </tr>
                </tfoot>
            </table>
        </div>

        @if(!$canEdit)
            <p class="note"><i class="fa-solid fa-lock"></i> Lecture seule : seul l'administrateur peut modifier le suivi.</p>
        @endif

        <p class="note">
            « MT Attachement » est saisi manuellement pour chaque mois.
            @if($isB2b) MT validé VF = DELTA LIE + DELTA WSF. @else MT validé VF = Montant facturé + DELTA VF. Si la ligne est « Clos », FAE = 0,00. @endif
            Exemple de montant : 3272156,63 (les espaces sont acceptés). Vous pouvez aussi écrire du texte dans ces cases (ex. TRAITEMENT KYN).
        </p>

        @if($canEdit)
            <div class="savebar" id="savebar">
                <div class="savebar-in">
                    <span class="state"><span class="dot"></span><span id="stateTxt">Aucune modification</span></span>
                    <button type="submit" class="btn" id="btnSave" disabled>
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer {{ $activeType }} {{ $annee }}
                    </button>
                </div>
            </div>
        @endif
    </form>
</div>

@if(\Illuminate\Support\Facades\Route::has('suivi.search'))
<div class="sx-back" id="sxBack" aria-hidden="true">
    <div class="sx" role="dialog" aria-label="Rechercher dans le suivi">
        <div class="sx-head">
            <h3><i class="fa-solid fa-magnifying-glass"></i> Rechercher dans le suivi</h3>
            <span class="sx-soc {{ $societe }}">{{ $socLabel }}</span>
            <button type="button" class="sx-x" id="sxClose" aria-label="Fermer"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="sx-inp">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="sxInput" placeholder="Montant (162 302,57), N° facture, N° commande, texte…" autocomplete="off">
        </div>
        <div class="sx-body" id="sxBody">
            <div class="sx-info">Tapez au moins 2 caractères (montant, N° facture, N° commande, CQ, état ou texte). La recherche couvre tout {{ $socLabel }}, toutes années.</div>
        </div>
    </div>
</div>
@endif

@if($etapeData)
<div class="et-back" id="etBack" aria-hidden="true">
    <div class="et-box" role="dialog" aria-label="Suivi des étapes">
        <h3>
            <i class="fa-solid fa-route"></i>
            <span id="etTitle"></span>
            <button type="button" class="x" id="etClose" aria-label="Fermer"><i class="fa-solid fa-xmark"></i></button>
        </h3>
        <div class="et-sit" id="etSit"></div>

        <label class="et-label">Parcours de la facture</label>
        <div class="et-flow" id="etFlow"></div>

        <label class="et-label" id="etChoixLabel">Où est la facture ? (ajouter une étape)</label>
        <div class="et-choix" id="etChoix"></div>

        <label class="et-label" for="etDate">Date du changement</label>
        <input type="date" id="etDate">

        <div class="et-hist" id="etHist"></div>
    </div>
</div>
@php
    $etapeConfig = [
        'store'   => route('suivi.etape.store'),
        'destroy' => route('suivi.etape.destroy', ['id' => 0]),
        'societe' => $societe,
        'type'    => $activeType,
        'annee'   => (int) $annee,
        'etapes'  => \App\Http\Controllers\SuiviEtapeController::ETAPES,
        'seuil'   => \App\Http\Controllers\SuiviEtapeController::SEUIL,
        'mois'    => array_values($moisNoms),
        'panel'   => $etapeData['panel'],
        'alerts'  => $etapeData['alerts'],
        'canEdit' => (bool) $canEdit,
        'base'    => route('suivi.index'),
    ];
@endphp
<script>
(function () {
    var C = @json($etapeConfig);
    var banner = document.getElementById('etBanner'), back = document.getElementById('etBack');
    var flow = document.getElementById('etFlow'), dt = document.getElementById('etDate');
    var choix = document.getElementById('etChoix'), choixLabel = document.getElementById('etChoixLabel');
    var sit = document.getElementById('etSit'), hist = document.getElementById('etHist'), title = document.getElementById('etTitle');
    var tokenEl = document.querySelector('#suiviForm input[name=_token]');
    var token = tokenEl ? tokenEl.value : '';
    var cur = null;

    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
    function today() { var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; }; return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate()); }

    function renderBanner() {
        if (!C.alerts.length) { banner.className = 'et-banner'; banner.innerHTML = ''; return; }
        var h = '<div class="t"><i class="fa-solid fa-triangle-exclamation"></i> ' + C.alerts.length + ' facture' + (C.alerts.length > 1 ? 's' : '') + ' sans changement d’étape depuis ' + C.seuil + ' jours ou plus</div><div class="l">';
        C.alerts.forEach(function (a) {
            var url = C.base + '?societe=' + encodeURIComponent(C.societe) + '&annee=' + a.annee + '&type=' + encodeURIComponent(a.type);
            h += '<a href="' + url + '">' + esc(a.type) + ' · ' + esc(a.nom) + ' ' + a.annee + ' — ' + esc(a.etape) + ' <b>' + a.days + ' j</b></a>';
        });
        banner.innerHTML = h + '</div>';
        banner.className = 'et-banner show';
    }

    function parcours(s) {
        function cle(x) { return String(x.date).split('/').reverse().join('-'); }
        var h = ((s && s.history) || []).slice().sort(function (a, b) { return cle(a).localeCompare(cle(b)) || a.id - b.id; });
        var list = [{ etape: 'En cours', date: '' }].concat(h);
        return list.map(function (x, i) {
            var k = i < list.length - 1 || x.etape === 'Clos' ? 'done' : (s && s.alert ? 'late' : 'now');
            return { etape: x.etape, date: x.date, k: k };
        });
    }

    var palette = ['#1d4ed8', '#b45309', '#7e22ce', '#0e7490', '#be185d', '#4d7c0f', '#4338ca', '#78350f'];
    function couleur(etape) {
        if (etape === 'Clos') return '#047857';
        var i = C.etapes.filter(function (e) { return e !== 'Clos' && e !== 'En cours'; }).indexOf(etape);
        return i < 0 ? '#475569' : palette[i % palette.length];
    }

    function renderMini(m) {
        var box = document.querySelector('[data-etf="' + m + '"]');
        if (!box) return;
        box.innerHTML = parcours(C.panel[m]).map(function (x) { return '<i style="background:' + couleur(x.etape) + '" title="' + esc(x.etape) + '"></i>'; }).join('');
    }

    function renderTags() {
        for (var m = 1; m <= 12; m++) {
            var t = document.querySelector('[data-ett="' + m + '"]'), s = C.panel[m];
            if (!t) continue;
            renderMini(m);
            t.style.color = t.style.borderColor = ''; t.style.background = '';
            if (!s || !s.etape) { t.className = 'et-tag'; t.textContent = '+ étape'; continue; }
            if (s.etape === 'Clos') { t.className = 'et-tag c'; t.textContent = 'Clos ✓'; }
            else if (s.alert) { t.className = 'et-tag w'; t.textContent = '⚠ ' + s.etape.replace('Chez ', '') + ' · ' + s.days + ' j'; }
            else { t.className = 'et-tag'; t.style.color = '#fff'; t.style.background = t.style.borderColor = couleur(s.etape); t.textContent = s.etape.replace('Chez ', '') + ' · ' + s.days + ' j'; }
        }
    }

    function renderModal() {
        var s = C.panel[cur] || { etape: '', history: [] };
        title.textContent = C.mois[cur - 1] + ' ' + C.annee + ' · ' + C.type;

        flow.innerHTML = parcours(s).map(function (x) {
            var cls = 'et-step ' + (x.k === 'now' ? 'now' : (x.k === 'late' ? 'late' : ''));
            return '<div class="' + cls + '" style="background:' + couleur(x.etape) + '">'
                 + '<span>' + (x.k === 'done' ? '✓ ' : x.k === 'late' ? '⚠ ' : '') + esc(x.etape) + '</span>'
                 + (x.date ? '<small>' + esc(x.date) + '</small>' : '')
                 + '</div>';
        }).join('');

        if (C.canEdit) {
            choix.innerHTML = C.etapes.map(function (e, i) {
                return '<button type="button" data-step="' + i + '" style="border-color:' + couleur(e) + ';color:' + couleur(e) + '">+ ' + esc(e) + '</button>';
            }).join('');
        } else {
            choix.innerHTML = '';
        }
        choixLabel.style.display = C.canEdit ? '' : 'none';
        dt.disabled = !C.canEdit;

        requestAnimationFrame(function () { flow.scrollLeft = flow.scrollWidth; });
        dt.value = today(); dt.max = today();

        var sitHtml = '';
        if (!s.etape) {
            sit.className = 'et-sit';
            sitHtml = '<span class="et-dot"></span><span>Aucune étape enregistrée pour ce mois.</span>';
        } else if (s.etape === 'Clos') {
            sit.className = 'et-sit ok';
            sitHtml = '<span class="et-dot"></span><span><b>Clos</b> — dossier finalisé</span>'
                    + '<span class="et-meta"><span>📅 ' + esc(s.date) + '</span><span>⏱ ' + s.days + ' j</span></span>';
        } else if (s.alert) {
            sit.className = 'et-sit warn';
            sitHtml = '<span class="et-dot"></span><span><b>' + esc(s.etape) + '</b> — sans changement depuis le ' + esc(s.date) + '</span>'
                    + '<span class="et-meta"><span>⏱ ' + s.days + ' j</span><span>seuil ' + C.seuil + ' j</span></span>';
        } else {
            sit.className = 'et-sit';
            sitHtml = '<span class="et-dot"></span><span><b>' + esc(s.etape) + '</b> depuis le ' + esc(s.date) + '</span>'
                    + '<span class="et-meta"><span>⏱ ' + s.days + ' j</span></span>';
        }
        sit.innerHTML = sitHtml;

        var h = '';
        if (s.history.length) {
            h = '<label class="et-label" style="margin-top:0">Historique</label>';
            s.history.forEach(function (x) {
                h += '<div class="it">'
                   + '<span class="bullet" style="background:' + couleur(x.etape) + '"></span>'
                   + '<b>' + esc(x.etape) + '</b>'
                   + '<span>' + esc(x.date) + '</span>'
                   + '<span class="by">' + esc(x.by || '') + '</span>'
                   + (C.canEdit ? '<button type="button" class="del" data-del="' + x.id + '" title="Supprimer cette ligne"><i class="fa-solid fa-trash"></i></button>' : '')
                   + '</div>';
            });
        }
        hist.innerHTML = h;
    }

    function openM(m) { cur = m; renderModal(); back.classList.add('show'); }
    function closeM() { back.classList.remove('show'); cur = null; }

    function send(url, method, payload) {
        var opt = { method: method, headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } };
        if (payload) opt.body = JSON.stringify(payload);
        return fetch(url, opt).then(function (r) {
            if (!r.ok) return r.json().catch(function () { return {}; }).then(function (j) { throw new Error(j.message || ('Erreur ' + r.status)); });
            return r.json();
        }).then(function (j) { C.panel[j.mois] = j.month; C.alerts = j.alerts; renderTags(); renderBanner(); if (cur) renderModal(); });
    }

    document.addEventListener('click', function (e) {
        var c = e.target.closest('td.mois[data-etm]');
        if (c) { openM(parseInt(c.getAttribute('data-etm'), 10)); return; }
        if (e.target === back || e.target.closest('#etClose')) { closeM(); return; }
        var x = e.target.closest('[data-del]');
        if (x && confirm('Supprimer cette ligne de l’historique ?')) {
            send(C.destroy.replace(/\/0$/, '/' + x.getAttribute('data-del')), 'DELETE').catch(function (err) { alert(err.message); });
        }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && cur) closeM(); });

    choix.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-step]');
        if (!btn || !cur || !C.canEdit) return;
        var etape = C.etapes[parseInt(btn.getAttribute('data-step'), 10)];
        var date = dt.value || today();
        if (!confirm('Ajouter « ' + etape + ' » à la date du ' + date.split('-').reverse().join('/') + ' ?')) return;
        send(C.store, 'POST', { societe: C.societe, type: C.type, annee: C.annee, mois: cur, etape: etape, date: date })
            .catch(function (err) { alert(err.message); renderModal(); });
    });

    renderTags(); renderBanner();
})();
</script>
@endif

@php
    $searchUrl = \Illuminate\Support\Facades\Route::has('suivi.search') ? route('suivi.search') : null;
@endphp
<script>
(function () {
    var URL_SEARCH = @json($searchUrl);
    var SOC = @json($societe);
    var openBtn = document.getElementById('openSearch');
    var back = document.getElementById('sxBack');
    if (!openBtn) return;
    if (!back) return;
    if (!URL_SEARCH) return;

    var inp = document.getElementById('sxInput'), body = document.getElementById('sxBody'), timer = null, seq = 0;

    function open() { back.classList.add('open'); back.setAttribute('aria-hidden', 'false'); setTimeout(function () { inp.focus(); inp.select(); }, 30); }
    function close() { back.classList.remove('open'); back.setAttribute('aria-hidden', 'true'); }
    openBtn.addEventListener('click', open);
    document.getElementById('sxClose').addEventListener('click', close);
    back.addEventListener('mousedown', function (e) { if (e.target === back) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });

    function el(tag, cls, txt) { var n = document.createElement(tag); if (cls) n.className = cls; if (txt !== undefined) n.textContent = txt; return n; }
    function info(t) { body.innerHTML = ''; body.appendChild(el('div', 'sx-info', t)); }

    function markText(parent, text, q) {
        var lowText = text.toLowerCase();
        var lowQ = q.toLowerCase();
        var i = lowText.indexOf(lowQ);
        if (i >= 0) {
            parent.appendChild(document.createTextNode(text.slice(0, i)));
            parent.appendChild(el('mark', '', text.slice(i, i + q.length)));
            parent.appendChild(document.createTextNode(text.slice(i + q.length)));
            return;
        }
        var normQ = lowQ.replace(/[\s\u00a0\u202f€]/g, '').replace(/\./g, ',');
        var map = [], normText = '';
        for (var k = 0; k < lowText.length; k++) {
            var ch = lowText[k];
            if (/[\s\u00a0\u202f€]/.test(ch)) continue;
            map.push(k);
            normText += (ch === '.' ? ',' : ch);
        }
        var ni = normText.indexOf(normQ);
        if (ni >= 0 && normQ.length > 0) {
            var start = map[ni];
            var end = map[ni + normQ.length - 1] + 1;
            parent.appendChild(document.createTextNode(text.slice(0, start)));
            parent.appendChild(el('mark', '', text.slice(start, end)));
            parent.appendChild(document.createTextNode(text.slice(end)));
            return;
        }
        parent.textContent = text;
    }

    function render(data, q) {
        body.innerHTML = '';
        if (!data.ok) { info(data.message ? data.message : 'Erreur de recherche.'); return; }
        if (!data.count) { info('Aucun résultat pour « ' + q + ' » chez cette société.'); return; }
        body.appendChild(el('div', 'sx-sum', data.count + ' résultat' + (data.count > 1 ? 's' : '') + (data.count >= 100 ? ' (100 premiers)' : '')));
        data.results.forEach(function (r) {
            var a = el('a', 'sx-res'); a.href = r.url;
            var top = el('div', 'sx-top');
            top.appendChild(el('span', 'sx-tag' + (/^B2B/i.test(r.type) ? ' b2b' : ''), r.type));
            top.appendChild(el('span', 'sx-when', r.moisNom + ' ' + r.annee));
            top.appendChild(el('span', 'sx-go', 'Ouvrir →'));
            a.appendChild(top);
            r.matches.forEach(function (m) {
                var row = el('div', 'sx-m');
                row.appendChild(el('span', '', m.label + ' :'));
                var b = el('b'); markText(b, m.value, q); row.appendChild(b);
                a.appendChild(row);
            });
            body.appendChild(a);
        });
    }

    function run() {
        var q = inp.value.trim();
        if (q.length < 2) { info('Tapez au moins 2 caractères.'); return; }
        var my = ++seq;
        info('Recherche…');
        fetch(URL_SEARCH + '?societe=' + encodeURIComponent(SOC) + '&q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (my === seq) render(d, q); })
            .catch(function () { if (my === seq) info('Erreur réseau.'); });
    }
    inp.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(run, 300); });
    inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); run(); } });
})();

(function () {
    var tr = document.querySelector('tr.hit');
    if (!tr) return;
    var q = @json($hq).trim().toLowerCase();
    var col = @json($hc).trim();
    var norm = function (s) { return String(s ? s : '').toLowerCase().replace(/[\s\u00a0\u202f€]/g, '').replace(/\./g, ','); };
    var nq = norm(q);
    var focused = false;

    if (col) {
        var exactInp = tr.querySelector('[name$="[' + col + ']"]');
        if (exactInp) {
            exactInp.classList.add('found');
            setTimeout(function () { exactInp.focus(); }, 250);
            focused = true;
        }
    }

    if (q) {
        tr.querySelectorAll('input.f, select.f').forEach(function (el) {
            var v = el.value ? el.value : '';
            var isMatch = (v.toLowerCase().indexOf(q) > -1)
                ? true
                : (nq.length >= 2 && norm(v).indexOf(nq) > -1);
            if (isMatch) {
                el.classList.add('found');
                if (!focused && el.tagName === 'INPUT') {
                    focused = true;
                    setTimeout(function () { el.focus(); }, 250);
                }
            }
        });
        tr.querySelectorAll('td.js-val, td.fae-cell').forEach(function (td) {
            var v = td.textContent ? td.textContent : '';
            var isMatch = (v.toLowerCase().indexOf(q) > -1)
                ? true
                : (nq.length >= 2 && norm(v).indexOf(nq) > -1);
            if (isMatch) {
                td.classList.add('found');
            }
        });
    }
    setTimeout(function () { tr.scrollIntoView({ block: 'center', behavior: 'smooth' }); }, 150);
})();
</script>

<script>
(function () {
    var form = document.getElementById('suiviForm');
    var B2B = form && form.dataset.b2b === '1';

    var fmt = function (n) {
        return n.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace(/[\u202f\u00a0]/g, ' ');
    };
    var clean = function (s) { return String(s ? s : '').replace(/[\s\u00a0\u202f€]/g, '').replace(',', '.'); };
    var isNum = function (s) { return /^-?\d+(\.\d+)?$/.test(clean(s)); };
    var num = function (s) { return isNum(s) ? parseFloat(clean(s)) : 0; };
    var markTxt = function (i) { i.classList.toggle('txt', i.value.trim() !== '' && !isNum(i.value)); };
    var has = function (i) { return i && i.value.trim() !== ''; };
    var set = function (id, v, suf) { var e = document.getElementById(id); if (e) e.innerHTML = fmt(v) + (suf ? suf : ''); };

    function recalc() {
        var sa = 0, sm = 0, sd = 0, sl = 0, sw = 0, sfae = 0;

        document.querySelectorAll('tbody tr[data-row]').forEach(function (tr) {
            var iAtt = tr.querySelector('.js-att'), iMf = tr.querySelector('.js-mf');
            var iDv = tr.querySelector('.js-dv'), iLie = tr.querySelector('.js-lie'), iWsf = tr.querySelector('.js-wsf');
            var cell = tr.querySelector('.js-val'), badge = tr.querySelector('.etat-auto');
            var etat = '', val = null;

            if (B2B) {
                if (isNum(iLie.value) ? true : isNum(iWsf.value)) { val = num(iLie.value) + num(iWsf.value); }
                etat = (has(iLie) && has(iWsf)) ? 'Clos' : ((has(iLie) ? true : has(iWsf)) ? 'En cours' : '');
                sl += num(iLie.value); sw += num(iWsf.value);
            } else {
                if (isNum(iMf.value) ? true : isNum(iDv.value)) { val = num(iMf.value) + num(iDv.value); }
                etat = (has(iMf) && has(iDv)) ? 'Clos' : (has(iMf) ? 'En cours' : '');
                sd += num(iDv.value);

                var faeCell = tr.querySelector('.fae-cell');
                if (faeCell) {
                    var isClos = (etat === 'Clos')
                        ? true
                        : (iMf.value.trim().toLowerCase() === 'clos'
                            ? true
                            : (iDv.value.trim().toLowerCase() === 'clos'));
                    var baseAttr = faeCell.getAttribute('data-base-fae');

                    if (isClos) {
                        faeCell.textContent = fmt(0);
                        faeCell.classList.remove('neg');
                    } else if (baseAttr !== null && baseAttr !== '') {
                        var baseVal = parseFloat(baseAttr);
                        faeCell.textContent = fmt(baseVal);
                        faeCell.classList.toggle('neg', baseVal < 0);
                        sfae += baseVal;
                    } else {
                        faeCell.innerHTML = '<span class="dash">—</span>';
                        faeCell.classList.remove('neg');
                    }
                }
            }

            cell.innerHTML = val === null ? '<span class="dash">—</span>' : fmt(val);
            if (badge) { badge.dataset.v = etat; badge.textContent = etat ? etat : '—'; }
            sa += num(iAtt.value); sm += num(iMf.value);
        });

        var sv = B2B ? sl + sw : sm + sd;
        set('t-att', sa); set('t-mf', sm); set('t-dv', sd); set('t-lie', sl); set('t-wsf', sw); set('t-val', sv);
        if (!B2B) set('t-fae', sfae);
        set('k-att', sa, '<i>€</i>'); set('k-mf', sm, '<i>€</i>'); set('k-dv', sd, '<i>€</i>');
        set('k-lie', sl, '<i>€</i>'); set('k-wsf', sw, '<i>€</i>'); set('k-val', sv, '<i>€</i>');

        var t = document.getElementById('k-taux');
        if (t) t.textContent = sa > 0 ? (Math.round(sv / sa * 1000) / 10) + " % de l'attachement" : "Pas d'attachement";
    }

    var bar = document.getElementById('savebar'), btn = document.getElementById('btnSave'), txt = document.getElementById('stateTxt');
    function markChanged(el) {
        el.classList.add('dirty');
        if (bar && btn && txt) { bar.classList.add('changed'); btn.disabled = false; txt.textContent = 'Modifications non enregistrées'; }
    }

    document.querySelectorAll('input.f.m').forEach(function (i) {
        markTxt(i);
        i.addEventListener('focus', function () { if (isNum(i.value)) i.value = i.value.replace(/[\s\u00a0\u202f]/g, ''); });
        i.addEventListener('blur', function () { if (isNum(i.value)) i.value = fmt(num(i.value)); markTxt(i); recalc(); });
    });

    document.querySelectorAll('input.f:not([readonly]), select.f:not([disabled])').forEach(function (el) {
        el.addEventListener('input', function () {
            if (el.classList.contains('js-yn')) el.dataset.v = el.value.trim().toUpperCase();
            markChanged(el);
            if (el.classList.contains('m')) recalc();
        });
        el.addEventListener('change', function () {
            if (el.tagName === 'SELECT') el.dataset.v = el.value;
            if (el.classList.contains('js-yn')) el.dataset.v = el.value.trim().toUpperCase();
            markChanged(el);
        });
    });

    if (form) {
        form.addEventListener('submit', function () {
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enregistrement...'; }
        });
    }
    window.addEventListener('beforeunload', function (e) {
        if (bar && bar.classList.contains('changed') && !(btn && btn.disabled && btn.textContent.indexOf('Enregistrement') > -1)) {
            e.preventDefault(); e.returnValue = '';
        }
    });

    document.querySelectorAll('tbody input.f').forEach(function (el) {
        el.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            var td = el.closest('td'), tr = td.parentElement, idx = Array.prototype.indexOf.call(tr.children, td);
            var next = tr.nextElementSibling;
            var target = next && next.children[idx] && next.children[idx].querySelector('input.f:not([readonly])');
            if (target) { target.focus(); target.select(); }
        });
    });

    recalc();
})();
</script>

@if(\Illuminate\Support\Facades\Route::has('suivi.doublons'))
@php
    $doublonsUrl    = route('suivi.doublons');
    $doublonsAccept = \Illuminate\Support\Facades\Route::has('suivi.doublons.accept') ? route('suivi.doublons.accept') : null;
    $doublonsRevoke = \Illuminate\Support\Facades\Route::has('suivi.doublons.revoke') ? route('suivi.doublons.revoke') : null;
    $anneeInt = (int) $annee;
@endphp
<script>
(function () {
    var URL_DUP = @json($doublonsUrl);
    var URL_ACC = @json($doublonsAccept);
    var URL_REV = @json($doublonsRevoke);
    var CAN_EDIT = @json((bool) $canEdit);
    var SOC = @json($societe), TYPE = @json($activeType), ANNEE = @json($anneeInt);
    var TYPE_UP = String(TYPE).toUpperCase();
    var MOIS = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    var form = document.getElementById('suiviForm');
    var B2B = form && form.dataset.b2b === '1';
    var inputs = [].slice.call(document.querySelectorAll('input.f[name*="[ref_facture_"]'));
    var banner = document.getElementById('dupBanner');
    var okBox = document.getElementById('dupOk');
    var tokenEl = document.querySelector('#suiviForm input[name=_token]');
    var token = tokenEl ? tokenEl.value : '';
    var IDX = {};
    var ACC = {};
    var LAST = {};
    var canAct = !!(CAN_EDIT && URL_ACC && URL_REV);

    var FIELD_LABELS = {
        ref_facture_90: 'Réf. facture 90 %',
        ref_facture_delta: B2B ? 'Réf. facture DELTA LIE' : 'Réf. facture delta',
        ref_facture_delta_wsf: 'Réf. facture DELTA WSF'
    };

    var last4 = function (v) {
        var s = String(v ? v : '').trim();
        if (!s) return '';
        var d = s.replace(/\D+/g, '');
        if (d.length >= 4) return d.slice(-4);
        var a = s.replace(/[^A-Za-z0-9]+/g, '').toUpperCase();
        return a.length >= 2 ? a : '';
    };

    var el = function (t, c, x) {
        var n = document.createElement(t);
        if (c) n.className = c;
        if (x !== undefined) n.textContent = x;
        return n;
    };

    function monthOf(inp) { var m = /^rows\[(\d+)\]/.exec(inp.name); return m ? parseInt(m[1], 10) : 0; }
    function colOf(inp) { var m = /\[([^\]]+)\]$/.exec(inp.name); return m ? m[1] : ''; }
    function fieldLabelOf(inp) { var k = colOf(inp); return FIELD_LABELS[k] ? FIELD_LABELS[k] : ''; }
    function hasAcc(code) { return Object.prototype.hasOwnProperty.call(ACC, code); }

    function setAccepted(obj) {
        ACC = {};
        if (!obj || Array.isArray(obj)) return;
        Object.keys(obj).forEach(function (c) {
            ACC[String(c).toUpperCase()] = obj[c];
        });
    }

    function covered(code, keys) {
        if (!hasAcc(code)) return false;
        var ok = ACC[code];
        if (ok === null || ok === undefined) return true;
        return keys.every(function (k) { return ok.indexOf(k) > -1; });
    }

    function call(method, url, payload) {
        return fetch(url, {
            method: method,
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        }).then(function (r) {
            if (!r.ok) throw new Error('Erreur ' + r.status);
            return r.json();
        }).then(function (d) {
            if (d && d.ok) { setAccepted(d.accepted); check(); }
        }).catch(function (err) { window.alert(err.message ? err.message : 'Erreur réseau.'); });
    }

    function accept(code) {
        var g = LAST[code];
        if (!g) return;
        if (!window.confirm('Accepter le doublon *' + code + ' ?\n\nIl ne sera plus signalé tant qu’il reste tel quel. Si une nouvelle référence avec les mêmes 4 derniers chiffres apparaît, l’alerte reviendra.')) return;
        call('POST', URL_ACC, { societe: SOC, code: code, keys: g.keys });
    }

    function revoke(code) {
        if (!window.confirm('Annuler l’acceptation du doublon *' + code + ' ? L’alerte réapparaîtra.')) return;
        call('DELETE', URL_REV, { societe: SOC, code: code });
    }

    function collectGroups(liveCodes) {
        var allCodes = {};
        Object.keys(IDX).forEach(function (c) { allCodes[c.toUpperCase()] = true; });
        Object.keys(liveCodes).forEach(function (c) { allCodes[c] = true; });

        var groups = [];

        Object.keys(allCodes).forEach(function (code) {
            var locs = [];
            var idxList = IDX[code] ? IDX[code] : (IDX[code.toLowerCase()] ? IDX[code.toLowerCase()] : []);

            idxList.forEach(function (l) {
                if (!(String(l.type).toUpperCase() === TYPE_UP && parseInt(l.annee, 10) === ANNEE)) {
                    locs.push({
                        key: String(l.type).toUpperCase() + '|' + l.annee + '|' + l.mois + '|' + l.col,
                        label: l.type + ' · ' + l.moisNom + ' ' + l.annee + ' (' + l.label + ')',
                        url: l.url,
                        el: null,
                        isCurrentPage: false
                    });
                }
            });

            inputs.forEach(function (inp) {
                if (last4(inp.value) === code) {
                    var m = monthOf(inp);
                    locs.push({
                        key: TYPE_UP + '|' + ANNEE + '|' + m + '|' + colOf(inp),
                        label: TYPE + ' · ' + MOIS[m] + ' ' + ANNEE + ' (' + fieldLabelOf(inp) + ')',
                        url: '#',
                        el: inp,
                        isCurrentPage: true
                    });
                }
            });

            if (locs.length < 2) return;

            var otherPageLocs = locs.filter(function (l) { return !l.isCurrentPage; });
            var samePageLocs  = locs.filter(function (l) { return l.isCurrentPage; });
            var targets = (samePageLocs.length === 1 && otherPageLocs.length >= 1) ? otherPageLocs : locs;

            groups.push({
                code: code,
                targets: targets,
                keys: locs.map(function (l) { return l.key; })
            });
        });

        return groups;
    }

    function renderBanner(groups) {
        if (!banner) return;
        banner.innerHTML = '';

        if (!groups.length) {
            banner.classList.remove('show');
            return;
        }

        banner.appendChild(el('span', '', '⚠ Doublon :'));

        groups.forEach(function (g) {
            var box = el('span', 'dup-grp');

            g.targets.forEach(function (t) {
                var a = el('a', 'dup-chip');
                a.href = t.url ? t.url : '#';
                a.appendChild(el('b', '', '*' + g.code));
                a.appendChild(document.createTextNode(' → ' + t.label + ' ↗'));
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (t.el) {
                        t.el.scrollIntoView({ block: 'center', behavior: 'smooth' });
                        t.el.focus();
                        t.el.select();
                    } else if (t.url) {
                        window.location.href = t.url;
                    }
                });
                box.appendChild(a);
            });

            if (hasAcc(g.code)) {
                box.appendChild(el('span', '', '(nouvelle occurrence)'));
            }

            if (canAct) {
                var ok = el('button', 'dup-accept', '✓ Accepter *' + g.code);
                ok.type = 'button';
                ok.title = 'Ce doublon est voulu : ne plus le signaler';
                ok.addEventListener('click', function () { accept(g.code); });
                box.appendChild(ok);
            }

            banner.appendChild(box);
        });

        banner.classList.add('show');
    }

    function renderOk(groups) {
        if (!okBox) return;
        okBox.innerHTML = '';

        if (!groups.length) {
            okBox.classList.remove('show');
            return;
        }

        okBox.appendChild(el('span', '', '✓ Doublons acceptés :'));

        groups.forEach(function (g) {
            var chip = el('span', 'dup-ok-chip');
            chip.title = g.targets.map(function (t) { return t.label; }).join(' | ');
            chip.appendChild(el('b', '', '*' + g.code));

            if (canAct) {
                var x = el('button', '', '✕');
                x.type = 'button';
                x.title = 'Annuler l’acceptation (l’alerte reviendra)';
                x.addEventListener('click', function () { revoke(g.code); });
                chip.appendChild(x);
            }

            okBox.appendChild(chip);
        });

        okBox.classList.add('show');
    }

    function check() {
        var live = {};
        var liveCodes = {};
        inputs.forEach(function (i) {
            var n = last4(i.value);
            if (n) {
                if (!live[n]) live[n] = [];
                live[n].push(i);
                liveCodes[n] = true;
            }
        });

        var groups = collectGroups(liveCodes);
        var accOk = {};
        LAST = {};
        groups.forEach(function (g) {
            LAST[g.code] = g;
            if (covered(g.code, g.keys)) accOk[g.code] = true;
        });

        var count = 0;
        inputs.forEach(function (i) {
            var n = last4(i.value), msgs = [];
            if (n && !accOk[n]) {
                var list = IDX[n] ? IDX[n] : [];
                list.forEach(function (l) {
                    if (!(String(l.type).toUpperCase() === TYPE_UP && parseInt(l.annee, 10) === ANNEE)) {
                        msgs.push(l.type + ' · ' + l.moisNom + ' ' + l.annee + ' (' + l.label + ')');
                    }
                });
                (live[n] ? live[n] : []).forEach(function (o) {
                    if (o !== i) {
                        msgs.push(MOIS[monthOf(o)] + ' (' + fieldLabelOf(o) + ')');
                    }
                });
            }
            var d = msgs.length > 0;
            i.classList.toggle('dup', d);
            i.title = d ? '⚠ Doublon (*' + n + ') : ' + msgs.join(' | ') : '';
            if (d) count++;
        });

        renderBanner(groups.filter(function (g) { return !accOk[g.code]; }));
        renderOk(groups.filter(function (g) { return accOk[g.code]; }));

        return count;
    }

    inputs.forEach(function (i) { i.addEventListener('input', check); });

    if (form) {
        form.addEventListener('submit', function (e) {
            var n = check();
            if (n > 0 && !window.confirm('⚠ ' + n + ' référence(s) de facture ont les mêmes 4 derniers chiffres (cases en rouge).\n\nEnregistrer quand même ?')) {
                e.preventDefault(); e.stopImmediatePropagation();
            }
        }, true);
    }

    fetch(URL_DUP + '?societe=' + encodeURIComponent(SOC), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d && d.ok) {
                IDX = d.index ? d.index : {};
                setAccepted(d.accepted);
                check();
            }
        })
        .catch(function () {});
})();
</script>
@endif
</body>
</html>