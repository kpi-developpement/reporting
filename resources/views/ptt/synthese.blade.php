<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTT · Synthèse {{ $year }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=JetBrains+Mono:wght@700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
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
        .head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin: 0 4px 18px;
        }
        .head h1 { margin: 0; font-size: 24px; letter-spacing: -0.5px; }
        .head h1 span { color: var(--blue); }
        .head p { margin: 4px 0 0; font-size: 13px; color: var(--ink-500); }
        .tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .yr-nav {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px;
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 13px;
        }
        .yr-btn {
            display: inline-grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1.5px solid var(--line);
            background: #f8faff;
            color: var(--navy);
            text-decoration: none;
            font: 800 16px 'JetBrains Mono', monospace;
            transition: 0.14s;
        }
        .yr-btn:hover { background: var(--blue); border-color: var(--blue); color: #fff; }
        .yr-select {
            height: 34px;
            padding: 0 12px;
            border: 0;
            background: transparent;
            color: var(--navy);
            font: 800 14px 'JetBrains Mono', monospace;
            cursor: pointer;
            outline: none;
        }
        .btn-navy, .btn-white, .btn-green {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            text-decoration: none;
            font: 800 13px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: 0.15s;
        }
        .btn-navy {
            border: 0;
            background: linear-gradient(135deg, var(--navy) 0%, #16337a 100%);
            color: #fff;
            box-shadow: 0 10px 20px -12px rgba(10, 31, 82, 0.7);
        }
        .btn-navy:hover { filter: brightness(1.08); }
        .btn-white {
            padding: 0 15px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
        }
        .btn-white:hover, .btn-white.on { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }
        .btn-green {
            border: 0;
            background: linear-gradient(135deg, #047857 0%, #059669 100%);
            color: #fff;
            box-shadow: 0 10px 20px -10px rgba(4, 120, 87, 0.7);
        }
        .btn-green:hover { filter: brightness(1.07); }

        .kpis {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px;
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
        .kpi b { display: block; font-size: 23px; letter-spacing: -0.5px; font-variant-numeric: tabular-nums; }
        .kpi b i { font-style: normal; font-size: 14px; margin-left: 4px; opacity: 0.75; }
        .kpi .sub { margin-top: 4px; font-size: 11.5px; color: var(--ink-500); }

        .yr-search-card {
            margin-bottom: 18px;
            padding: 16px 18px;
            background: var(--white);
            border: 1.5px solid #bfdbfe;
            border-radius: 16px;
            box-shadow: 0 12px 28px -18px rgba(26, 71, 214, 0.28);
        }
        .yr-search-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .yr-search-title { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 14px; color: var(--navy); }
        .yr-search-title span {
            font-size: 11px;
            padding: 2px 9px;
            border-radius: 999px;
            background: var(--blue-50);
            color: var(--blue);
            border: 1px solid var(--blue-100);
        }
        .yr-m-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .yr-mini-btn {
            height: 28px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1.5px solid var(--line-strong);
            background: #f8faff;
            color: var(--ink-700);
            font: 800 11.5px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: 0.13s;
        }
        .yr-mini-btn:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }

        .yr-m-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 11px;
            padding: 8px 10px;
            background: #f8faff;
            border: 1.5px solid var(--line);
            border-radius: 12px;
        }
        .yr-m-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 30px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-400);
            font: 800 12px 'JetBrains Mono', monospace;
            cursor: pointer;
            user-select: none;
            transition: 0.14s;
        }
        .yr-m-chip input { display: none; }
        .yr-m-chip.on { background: var(--navy); border-color: var(--navy); color: #fff; }
        .yr-m-chip.on.has-data { background: var(--blue); border-color: var(--blue); color: #fff; }
        .yr-m-chip:not(.on) { text-decoration: line-through; opacity: 0.65; }
        .yr-m-chip:hover { border-color: var(--blue); }

        .yr-search-form { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; }
        .s-input {
            flex: 1 1 250px;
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

        .yr-cols-wrap { position: relative; display: inline-flex; align-items: center; }
        .yr-cols-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 44px;
            z-index: 1200;
            width: 340px;
            max-width: calc(100vw - 32px);
            padding: 12px;
            background: #fff;
            border: 1.5px solid var(--line-strong);
            border-radius: 14px;
            box-shadow: 0 24px 50px -14px rgba(10, 31, 82, 0.35);
        }
        .yr-cols-pop.show { display: block; }
        .yr-cols-presets { display: flex; align-items: center; gap: 6px; margin-bottom: 8px; }
        .yr-cols-list {
            max-height: 250px;
            overflow: auto;
            border: 1.5px solid var(--line);
            border-radius: 8px;
            padding: 4px;
        }
        .yr-cols-list label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 12px;
            color: var(--ink-700);
            cursor: pointer;
        }
        .yr-cols-list label:hover { background: var(--blue-50); }
        .yr-cols-list label span.l-left { display: flex; align-items: center; gap: 7px; }
        .yr-cols-list label input { width: 15px; height: 15px; accent-color: var(--blue); }
        .yr-cols-list small {
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 5px;
            background: var(--green-soft);
            color: var(--green);
        }

        .yr-res-box { display: none; margin-top: 14px; padding-top: 14px; border-top: 1.5px solid var(--line); }
        .yr-res-box.show { display: block; }
        .yr-res-summary { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
        .yr-res-stats { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 12.5px; }
        .yr-badge-cnt { padding: 4px 10px; border-radius: 8px; background: var(--blue-50); color: var(--blue); font-family: 'JetBrains Mono', monospace; }
        .yr-badge-amt { padding: 4px 10px; border-radius: 8px; background: var(--green-soft); color: var(--green); font-family: 'JetBrains Mono', monospace; }
        .yr-months-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 10px; }
        .yr-m-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px 4px 10px;
            border-radius: 8px;
            background: #f8faff;
            border: 1px solid var(--line-strong);
            font-size: 11.5px;
            color: var(--ink-700);
        }
        .yr-m-tag b { color: var(--green); font-family: 'JetBrains Mono', monospace; }
        .yr-m-rm {
            display: inline-grid;
            place-items: center;
            width: 18px;
            height: 18px;
            border: 0;
            border-radius: 5px;
            background: #ffe4e6;
            color: #be123c;
            font-size: 10px;
            cursor: pointer;
        }
        .yr-m-rm:hover { background: #be123c; color: #fff; }
        .yr-tbl-wrap { max-height: 380px; overflow: auto; border: 1.5px solid var(--line); border-radius: 12px; }
        .pag-links { display: flex; align-items: center; gap: 5px; }
        .pg-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1.5px solid var(--line-strong);
            background: var(--white);
            color: var(--ink-700);
            font: 800 12px 'JetBrains Mono', monospace;
            cursor: pointer;
        }
        .pg-btn:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }
        .open-mini {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 8px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue);
            font-size: 11.5px;
            text-decoration: none;
            transition: 0.14s;
        }
        .open-mini:hover { background: var(--blue); color: #fff; }

        .yr-val-x {
            display: none;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            margin-left: 4px;
            border: 0;
            border-radius: 8px;
            background: #ffe4e6;
            color: #be123c;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
        }
        .yr-val-x:hover { background: #be123c; color: #fff; }
        .syn-note {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin: 0 0 12px;
            padding: 9px 14px;
            border-radius: 12px;
            background: var(--blue-50);
            border: 1.5px solid var(--blue-100);
            color: var(--navy);
            font-size: 12.5px;
        }
        .syn-note.show { display: flex; }
        .syn-note b { color: var(--blue); }
        tbody tr.m-off td { opacity: .35; }

        .tbl-card {
            background: var(--white);
            border: 1.5px solid var(--line-strong);
            border-radius: 18px;
            overflow: auto;
            box-shadow: 0 18px 40px -24px rgba(10, 31, 82, 0.35);
        }
        table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        thead th {
            background: linear-gradient(180deg, #f8faff 0%, #eef3fc 100%);
            color: var(--navy);
            font-size: 11.5px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-align: left;
            padding: 13px 16px;
            white-space: nowrap;
            border-bottom: 2px solid var(--line-strong);
        }
        thead th.hl-green {
            background: linear-gradient(180deg, #ecfdf5 0%, #d1fae5 100%);
            color: var(--green);
            border-bottom-color: #6ee7b7;
        }
        thead th.num-h { text-align: right; }
        tbody td {
            padding: 11px 16px;
            border-bottom: 1px solid #eef2f9;
            font-size: 13px;
            white-space: nowrap;
            color: var(--ink-900);
        }
        tbody tr:nth-child(even) td { background: #fbfcff; }
        tbody tr:hover td { background: #eef4ff !important; }
        tbody tr.empty-m td { opacity: 0.55; }
        .m-badge { display: inline-flex; align-items: center; gap: 10px; }
        .m-code {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 8px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue);
            font: 800 12px 'JetBrains Mono', monospace;
        }
        td.num-mono { font-family: 'JetBrains Mono', monospace; text-align: right; color: var(--ink-700); }
        td.num-main { font-family: 'JetBrains Mono', monospace; text-align: right; color: var(--green); background: #f6fdf9; }
        td.act-cell { text-align: right; }
        tfoot td { padding: 14px 16px; background: var(--navy); color: #fff; font-size: 13.5px; white-space: nowrap; }
        tfoot td.num-mono { color: #fde68a; text-align: right; }
    </style>
    @include('partials.favicon')
</head>

<body>
<div class="bg" aria-hidden="true"></div>

@include('partials.topbar', ['active' => 'ptt', 'tbMax' => 2200])

@php
    $yearSearchUrl = \Illuminate\Support\Facades\Route::has('ptt.synthese.search')
        ? route('ptt.synthese.search')
        : url('/ptt/synthese/search');

    $unifiedColsList = $unifiedYearCols ?? [];
    if (empty($unifiedColsList) && class_exists(\App\Http\Controllers\PttController::class)) {
        $rawYearHeaders = $yearHeaders ?? [];
        $rawLowerMap = [];
        foreach ($rawYearHeaders as $rh) {
            $clean = mb_strtolower(trim((string) $rh));
            $base = preg_replace('/_\d+$/', '', $clean);
            $rawLowerMap[$clean][] = $rh;
            if ($base !== $clean) {
                $rawLowerMap[$base][] = $rh;
            }
        }
        foreach (\App\Http\Controllers\PttController::COLUMN_ALIASES as $k => $def) {
            $matched = false;
            foreach ($def['aliases'] as $alias) {
                if (isset($rawLowerMap[mb_strtolower(trim($alias))])) {
                    $matched = true;
                    break;
                }
            }
            if ($matched) {
                $unifiedColsList[] = [
                    'key' => $k,
                    'label' => $def['label'],
                    'essential' => (bool) ($def['essential'] ?? false),
                ];
            }
        }
    }

    $activeMonthsCount = 0;
    foreach ($monthsData as $md) {
        if (($md['files_count'] ?? 0) > 0) {
            $activeMonthsCount++;
        }
    }

    $partnerCol = collect($unifiedColsList)->firstWhere('key', 'partenaire')['label'] ?? '';
@endphp

<div class="wrap">
    <div class="head">
        <div>
            <h1><span>Synthèse PTT</span> · Année {{ $year }}</h1>
            <p>Récapitulatif annuel M01 à M12, recherche globale et export CSV unifié</p>
        </div>

        <div class="tools">
            <div class="yr-nav">
                <a class="yr-btn" href="{{ route('ptt.synthese', ['year' => $year - 1]) }}" title="Année précédente">‹</a>
                <form method="GET" action="{{ route('ptt.synthese') }}" style="margin:0;">
                    <select name="year" class="yr-select" onchange="this.form.submit()">
                        @foreach($years as $yOpt)
                            <option value="{{ $yOpt }}" {{ $yOpt === $year ? 'selected' : '' }}>{{ $yOpt }}</option>
                        @endforeach
                    </select>
                </form>
                <a class="yr-btn" href="{{ route('ptt.synthese', ['year' => $year + 1]) }}" title="Année suivante">›</a>
            </div>

            <a href="{{ route('ptt.index', ['mois' => $year . '-01']) }}" class="btn-navy">
                <i class="fa-solid fa-arrow-left"></i> Détail mensuel
            </a>
        </div>
    </div>

    <section class="kpis">
        <div class="kpi" style="--c:#047857">
            <small id="kpiMontantLbl" data-orig="Cumul annuel {{ $year }}">Cumul annuel {{ $year }}</small>
            <b id="kpiMontant">{{ number_format((float) $yearTotal, 2, ',', ' ') }}<i>€</i></b>
            <div class="sub" id="kpiMontantSub" data-orig="Réparti sur {{ $activeMonthsCount }} mois actif(s)">Réparti sur {{ $activeMonthsCount }} mois actif(s)</div>
        </div>

        <div class="kpi" style="--c:#1a47d6">
            <small id="kpiFilesLbl" data-orig="Fichiers importés ({{ $year }})">Fichiers importés ({{ $year }})</small>
            <b id="kpiFiles">{{ number_format((int) $yearTotalFiles, 0, ',', ' ') }}</b>
            <div class="sub">Exports mensuels consolidés</div>
        </div>

        <div class="kpi" style="--c:#6d28d9">
            <small id="kpiRowsLbl" data-orig="Lignes enregistrées ({{ $year }})">Lignes enregistrées ({{ $year }})</small>
            <b id="kpiRows">{{ number_format((int) $yearTotalRows, 0, ',', ' ') }}</b>
            <div class="sub">Total des interventions / lignes</div>
        </div>
    </section>

    <section class="yr-search-card" id="yearSearchCard"
             data-year="{{ $year }}"
             data-url="{{ $yearSearchUrl }}"
             data-values-url="{{ route('ptt.synthese.values') }}"
             data-default-col="{{ collect($unifiedColsList)->pluck('label')->first(fn ($l) => stripos($l, 'typolog') !== false) ?? '' }}"
             data-partner-col="{{ $partnerCol }}">
        <div class="yr-search-head">
            <div class="yr-search-title">
                <i class="fa-solid fa-magnifying-glass-chart" style="color:var(--blue);"></i>
                <b>Recherche &amp; Export unifié {{ $year }}</b>
                <span id="yrMonthsCountBadge">12 / 12 mois sélectionnés</span>
            </div>

            <div class="yr-m-actions">
                <button type="button" class="yr-mini-btn" id="yrSelectAllMonths">
                    <i class="fa-solid fa-check-double"></i> Tous les mois
                </button>
                <button type="button" class="yr-mini-btn" id="yrClearAllMonths">
                    <i class="fa-solid fa-xmark"></i> Aucun
                </button>
            </div>
        </div>

        <div class="yr-m-bar" id="yrMonthsBar">
            @foreach($monthsData as $m)
                @php
                    $mm = $m['mm'];
                    $hasData = ($m['files_count'] ?? 0) > 0;
                @endphp
                <label class="yr-m-chip on {{ $hasData ? 'has-data' : '' }}"
                       data-mm="{{ $mm }}"
                       data-total="{{ (float) $m['total_montant'] }}"
                       data-files="{{ (int) ($m['files_count'] ?? 0) }}"
                       data-rows="{{ (int) ($m['rows_count'] ?? 0) }}"
                       data-label="{{ $m['label'] }}"
                       title="{{ $m['label'] }} {{ $year }}{{ $hasData ? (' · ' . $m['files_count'] . ' fichier(s) · ' . number_format((float)$m['total_montant'], 2, ',', ' ') . ' €') : ' · Aucun fichier' }}">
                    <input type="checkbox" value="{{ $mm }}" checked>
                    <i class="fa-solid fa-check" style="font-size:10px;"></i>
                    <span>M{{ $mm }}</span>
                </label>
            @endforeach
        </div>

        <form class="yr-search-form" id="yrSearchForm">
            <input type="text" id="yrQ" class="s-input" placeholder="Rechercher un EPS, technicien, partenaire, réf… sur {{ $year }}">
            <select id="yrCol" class="s-select">
                <option value="">Toutes les colonnes unifiées ({{ count($unifiedColsList) }})</option>
                @foreach($unifiedColsList as $uc)
                    <option value="{{ $uc['label'] }}">{{ $uc['label'] }}</option>
                @endforeach
            </select>

            <div class="yr-cols-wrap" id="yrValWrap">
                <button type="button" class="btn-white" id="yrValBtn" style="height:38px;padding:0 12px;font-size:12.5px;" title="Filtre 1 : filtrer par valeurs">
                    <i class="fa-solid fa-filter"></i> <span id="yrValBtnTxt">Typologie</span>
                </button>
                <button type="button" class="yr-val-x" id="yrValX" title="Retirer ce filtre">✕</button>
                <div class="yr-cols-pop" id="yrValPop" style="right:auto;left:0;width:380px;">
                    <input type="text" id="yrValSearch" class="s-input" placeholder="Contient…" style="width:100%;margin-bottom:8px;">
                    <div class="yr-cols-presets">
                        <button type="button" class="yr-mini-btn" id="yrValAll">Toutes</button>
                        <button type="button" class="yr-mini-btn" id="yrValNone">Aucune</button>
                        <span id="yrValSum" style="margin-left:auto;font-size:12px;font-weight:700;color:var(--navy, #0a1f52);"></span>
                    </div>
                    <div class="yr-cols-list" id="yrValList" style="max-height:280px;"></div>
                    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;">
                        <button type="button" class="yr-mini-btn" id="yrValClear">Effacer</button>
                        <button type="button" class="btn-navy" id="yrValApply" style="height:34px;">Appliquer</button>
                    </div>
                </div>
            </div>

            @if($partnerCol !== '')
                <div class="yr-cols-wrap" id="yrVal2Wrap">
                    <button type="button" class="btn-white" id="yrVal2Btn" style="height:38px;padding:0 12px;font-size:12.5px;" title="Filtre 2 : filtrer simultanément par partenaire">
                        <i class="fa-solid fa-filter"></i> <span id="yrVal2BtnTxt">{{ $partnerCol }}</span>
                    </button>
                    <button type="button" class="yr-val-x" id="yrVal2X" title="Retirer ce filtre">✕</button>
                </div>
            @endif

            <button type="submit" class="btn-navy" style="height:38px;">
                <i class="fa-solid fa-magnifying-glass"></i> Rechercher {{ $year }}
            </button>

            @if(!empty($unifiedColsList))
                <div class="yr-cols-wrap" id="yrColsWrap">
                    <button type="button" class="btn-white" id="yrColsBtn" style="height:38px;padding:0 12px;font-size:12.5px;" title="Choisir les colonnes incluses dans le fichier CSV">
                        <i class="fa-solid fa-table-columns"></i>
                        <span id="yrColsBtnTxt">Colonnes ({{ count($unifiedColsList) }}/{{ count($unifiedColsList) }})</span>
                    </button>

                    <div class="yr-cols-pop" id="yrColsPop">
                        <input type="text" id="yrColsSearch" class="s-input" placeholder="Rechercher une colonne…" autocomplete="off" style="width:100%;flex:none;height:34px;margin-bottom:8px;">
                        <div class="yr-cols-presets">
                            <button type="button" class="yr-mini-btn" id="yrColsAll">Toutes</button>
                            <button type="button" class="yr-mini-btn" id="yrColsEssential">Essentielles</button>
                            <button type="button" class="yr-mini-btn" id="yrColsNone">Aucune</button>
                        </div>
                        <div class="yr-cols-list" id="yrColsList">
                            @foreach($unifiedColsList as $uc)
                                <label>
                                    <span class="l-left">
                                        <input type="checkbox" value="{{ $uc['key'] }}" data-essential="{{ $uc['essential'] ? '1' : '0' }}" checked>
                                        <span>{{ $uc['label'] }}</span>
                                    </span>
                                    @if($uc['essential'])
                                        <small>Essentiel</small>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <button type="button" class="btn-green" id="yrExportBtn" style="height:38px;" title="Exporter en CSV propre">
                <i class="fa-solid fa-file-csv"></i> Exporter CSV
            </button>
            <button type="button" class="btn-white" id="yrClearBtn" style="height:38px;display:none;">
                <i class="fa-solid fa-xmark"></i> Fermer
            </button>
        </form>

        <div class="yr-res-box" id="yrResBox">
            <div class="yr-res-summary">
                <div class="yr-res-stats" id="yrResStats"></div>
                <div class="pag-links" id="yrResPag"></div>
            </div>
            <div class="yr-months-pills" id="yrResMonths"></div>
            <div class="yr-tbl-wrap" id="yrResTableWrap"></div>
        </div>
    </section>

    <div class="syn-note" id="synFilterNote"></div>

    <div class="tbl-card">
        <table>
            <thead>
                <tr>
                    <th>Mois</th>
                    <th class="num-h">Fichiers</th>
                    <th class="num-h">Lignes</th>
                    <th class="num-h hl-green" id="synAmtTh">Montant Total (€)</th>
                    <th class="num-h" id="synActionTh">Détail</th>
                </tr>
            </thead>
            <tbody id="synBody">
                @foreach($monthsData as $m)
                    <tr data-mois="{{ $m['mois'] }}" data-mm="{{ $m['mm'] }}" class="{{ $m['files_count'] === 0 ? 'empty-m' : '' }}">
                        <td>
                            <div class="m-badge">
                                <span class="m-code">M{{ $m['mm'] }}</span>
                                <span>{{ $m['label'] }}</span>
                            </div>
                        </td>
                        <td class="num-mono c-files">{{ $m['files_count'] }}</td>
                        <td class="num-mono c-rows">{{ number_format((int) $m['rows_count'], 0, ',', ' ') }}</td>
                        <td class="num-main c-total">{{ number_format((float) $m['total_montant'], 2, ',', ' ') }} €</td>
                        <td class="act-cell">
                            <a href="{{ route('ptt.index', ['mois' => $m['mois']]) }}" class="open-mini">
                                <i class="fa-regular fa-eye"></i> Ouvrir M{{ $m['mm'] }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td id="synFootLabel">TOTAL ANNÉE {{ $year }}</td>
                    <td class="num-mono" id="synFootFiles">{{ $yearTotalFiles }}</td>
                    <td class="num-mono" id="synFootRows">{{ number_format((int) $yearTotalRows, 0, ',', ' ') }}</td>
                    <td class="num-mono" id="synFootTotal">{{ number_format((float) $yearTotal, 2, ',', ' ') }} €</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script>
(function () {
    var card = document.getElementById('yearSearchCard');
    if (!card) return;

    var YEAR = card.getAttribute('data-year');
    var URL = card.getAttribute('data-url');
    var VALUES_URL = card.getAttribute('data-values-url');
    var DEFAULT_COL = card.getAttribute('data-default-col') || '';
    var PARTNER_COL = card.getAttribute('data-partner-col') || '';

    var form = document.getElementById('yrSearchForm');
    var qIn = document.getElementById('yrQ');
    var colSel = document.getElementById('yrCol');
    var exportBtn = document.getElementById('yrExportBtn');
    var clearBtn = document.getElementById('yrClearBtn');
    var monthsBar = document.getElementById('yrMonthsBar');
    var countBadge = document.getElementById('yrMonthsCountBadge');
    var selAllBtn = document.getElementById('yrSelectAllMonths');
    var clrAllBtn = document.getElementById('yrClearAllMonths');
    var resBox = document.getElementById('yrResBox');
    var statsEl = document.getElementById('yrResStats');
    var pagEl = document.getElementById('yrResPag');
    var monthsEl = document.getElementById('yrResMonths');
    var tblWrap = document.getElementById('yrResTableWrap');

    // Sélecteur de colonnes pour l'export CSV
    var colsWrap = document.getElementById('yrColsWrap');
    var colsBtn = document.getElementById('yrColsBtn');
    var colsBtnTxt = document.getElementById('yrColsBtnTxt');
    var colsPop = document.getElementById('yrColsPop');
    var colsList = document.getElementById('yrColsList');

    if (colsBtn && colsPop) {
        colsBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            colsPop.classList.toggle('show');
            var cs = document.getElementById('yrColsSearch');
            if (cs && colsPop.classList.contains('show')) setTimeout(function () { cs.focus(); }, 30);
        });
        document.addEventListener('click', function (e) {
            if (colsWrap && !colsWrap.contains(e.target)) colsPop.classList.remove('show');
        });
    }

    function updateColsCounter() {
        if (!colsList || !colsBtnTxt) return;
        var all = colsList.querySelectorAll('input[type=checkbox]');
        var checked = colsList.querySelectorAll('input[type=checkbox]:checked');
        colsBtnTxt.textContent = 'Colonnes (' + checked.length + '/' + all.length + ')';
    }

    if (colsList) {
        colsList.addEventListener('change', updateColsCounter);
        var colsSearch = document.getElementById('yrColsSearch');
        function visibleColBoxes() {
            return Array.prototype.filter.call(colsList.querySelectorAll('input[type=checkbox]'), function (cb) {
                return cb.closest('label').style.display !== 'none';
            });
        }
        if (colsSearch) {
            colsSearch.addEventListener('input', function () {
                var t = colsSearch.value.trim().toLowerCase();
                colsList.querySelectorAll('label').forEach(function (l) {
                    l.style.display = (!t || l.textContent.toLowerCase().indexOf(t) !== -1) ? '' : 'none';
                });
            });
        }
        document.getElementById('yrColsAll').addEventListener('click', function () {
            visibleColBoxes().forEach(function (cb) { cb.checked = true; });
            updateColsCounter();
        });
        document.getElementById('yrColsEssential').addEventListener('click', function () {
            colsList.querySelectorAll('input[type=checkbox]').forEach(function (cb) {
                cb.checked = cb.getAttribute('data-essential') === '1';
            });
            updateColsCounter();
        });
        document.getElementById('yrColsNone').addEventListener('click', function () {
            visibleColBoxes().forEach(function (cb) { cb.checked = false; });
            updateColsCounter();
        });
    }

    // État des 2 filtres simultanés
    var activeFilters = {};
    var popCol = '';
    var valOwner = null;
    var kpiOverride = null;
    var kpiLoading = false;
    var tableOv = null;
    var statsReq = 0;

    function btn1Col() { return colSel.value || DEFAULT_COL || ''; }
    function btn2Col() {
        var b1 = btn1Col();
        if (!PARTNER_COL) return '';
        return b1 === PARTNER_COL ? (DEFAULT_COL || '') : PARTNER_COL;
    }
    function activeFilterEntries() {
        var list = [];
        var c1 = btn1Col();
        var c2 = btn2Col();
        if (c1 && activeFilters[c1] && activeFilters[c1].length) list.push({ col: c1, vals: activeFilters[c1] });
        if (c2 && c2 !== c1 && activeFilters[c2] && activeFilters[c2].length) list.push({ col: c2, vals: activeFilters[c2] });
        return list;
    }
    function hasAnyFilter() { return activeFilterEntries().length > 0; }
    function formatValsList(vals) {
        return vals.map(function (x) { return x === '__EMPTY__' ? '(Vide)' : x; }).join(', ');
    }
    function esc(t) {
        return String(t == null ? '' : t).replace(/[&<>"]/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
        });
    }
    function fmt(n) {
        return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(n || 0));
    }
    function fmtInt(n) { return Number(n || 0).toLocaleString('fr-FR'); }

    function getSelectedMonths() {
        var list = [];
        monthsBar.querySelectorAll('input[type=checkbox]').forEach(function (cb) {
            if (cb.checked) list.push(cb.value);
        });
        list.sort();
        return list;
    }

    function syncMonthChips() {
        var cnt = 0;
        monthsBar.querySelectorAll('.yr-m-chip').forEach(function (chip) {
            var cb = chip.querySelector('input[type=checkbox]');
            var icon = chip.querySelector('i');
            chip.classList.toggle('on', cb.checked);
            if (icon) icon.className = cb.checked ? 'fa-solid fa-check' : 'fa-solid fa-minus';
            if (cb.checked) cnt++;
        });
        countBadge.textContent = cnt + ' / 12 mois sélectionnés';
        updateKpis(cnt);
        renderTable();
        if (valPop && valPop.classList.contains('show')) renderValList();
    }

    function updateKpis(cnt) {
        var el = {
            m: document.getElementById('kpiMontant'), ml: document.getElementById('kpiMontantLbl'), ms: document.getElementById('kpiMontantSub'),
            f: document.getElementById('kpiFiles'), fl: document.getElementById('kpiFilesLbl'),
            r: document.getElementById('kpiRows'), rl: document.getElementById('kpiRowsLbl')
        };
        if (!el.m) return;
        if (!el.m.hasAttribute('data-orig-html')) {
            el.m.setAttribute('data-orig-html', el.m.innerHTML);
            el.f.setAttribute('data-orig-html', el.f.innerHTML);
            el.r.setAttribute('data-orig-html', el.r.innerHTML);
        }

        if (cnt === 12 && !kpiOverride && !kpiLoading) {
            el.m.innerHTML = el.m.getAttribute('data-orig-html');
            el.f.innerHTML = el.f.getAttribute('data-orig-html');
            el.r.innerHTML = el.r.getAttribute('data-orig-html');
            el.ml.textContent = el.ml.getAttribute('data-orig');
            el.ms.textContent = el.ms.getAttribute('data-orig');
            el.fl.textContent = el.fl.getAttribute('data-orig');
            el.rl.textContent = el.rl.getAttribute('data-orig');
            return;
        }

        var tot = 0, files = 0, rows = 0, active = 0, first = '', last = '', selMm = [];
        monthsBar.querySelectorAll('.yr-m-chip').forEach(function (chip) {
            var cb = chip.querySelector('input[type=checkbox]');
            if (!cb.checked) return;
            selMm.push(chip.getAttribute('data-mm'));
            var f = Number(chip.getAttribute('data-files') || 0);
            tot += Number(chip.getAttribute('data-total') || 0);
            files += f;
            rows += Number(chip.getAttribute('data-rows') || 0);
            if (f > 0) active++;
            if (!first) first = chip.getAttribute('data-label');
            last = chip.getAttribute('data-label');
        });
        var contiguous = selMm.length > 0 && selMm.every(function (m, i) { return i === 0 || Number(m) === Number(selMm[i - 1]) + 1; });
        var span = cnt === 0 ? 'Aucun mois'
            : (cnt === 12 ? 'Année ' + YEAR
            : (contiguous ? (first === last ? first : first + ' → ' + last)
            : selMm.map(function (m) { return 'M' + m; }).join(', ')));

        el.f.textContent = files.toLocaleString('fr-FR');
        el.fl.textContent = cnt === 12 ? el.fl.getAttribute('data-orig') : 'Fichiers (période)';

        if (kpiLoading) {
            var entries = activeFilterEntries();
            el.m.innerHTML = 'Calcul…';
            el.r.textContent = '…';
            el.ml.textContent = 'Montant · ' + entries.map(function (e) { return e.col; }).join(' + ');
            el.ms.textContent = entries.map(function (e) { return formatValsList(e.vals); }).join(' × ') + ' — ' + span;
            el.rl.textContent = entries.length > 1 ? 'Lignes (2 filtres)' : 'Lignes (filtre)';
            return;
        }

        if (kpiOverride) {
            el.m.innerHTML = fmt(kpiOverride.tot) + '<i>€</i>';
            el.r.textContent = Number(kpiOverride.rows || 0).toLocaleString('fr-FR');
            el.ml.textContent = 'Montant · ' + kpiOverride.colsLabel;
            el.ms.textContent = kpiOverride.names + ' — ' + span;
            el.rl.textContent = activeFilterEntries().length > 1 ? 'Lignes (2 filtres)' : 'Lignes (filtre)';
            return;
        }

        el.m.innerHTML = fmt(tot) + '<i>€</i>';
        el.r.textContent = rows.toLocaleString('fr-FR');
        el.ml.textContent = 'Cumul période ' + YEAR;
        el.ms.textContent = span + ' · ' + active + ' mois actif(s)';
        el.rl.textContent = 'Lignes (période)';
    }

    function renderTable() {
        var body = document.getElementById('synBody');
        if (!body) return;
        var sel = {};
        getSelectedMonths().forEach(function (mm) { sel[mm] = true; });
        var cnt = Object.keys(sel).length;
        var entries = activeFilterEntries();
        var filtered = entries.length > 0;

        var thA = document.getElementById('synAmtTh');
        var fLbl = document.getElementById('synFootLabel'), fF = document.getElementById('synFootFiles'),
            fR = document.getElementById('synFootRows'), fT = document.getElementById('synFootTotal');
        [thA, fLbl, fF, fR, fT].forEach(function (n) { if (n && !n.hasAttribute('data-orig')) n.setAttribute('data-orig', n.textContent); });

        var totF = 0, totR = 0, totM = 0;
        body.querySelectorAll('tr[data-mm]').forEach(function (tr) {
            var mm = tr.getAttribute('data-mm');
            var cF = tr.querySelector('.c-files'), cR = tr.querySelector('.c-rows'), cT = tr.querySelector('.c-total');
            [cF, cR, cT].forEach(function (n) { if (n && !n.hasAttribute('data-orig')) n.setAttribute('data-orig', n.textContent); });
            var chip = monthsBar.querySelector('.yr-m-chip[data-mm="' + mm + '"]');
            var f = chip ? Number(chip.getAttribute('data-files') || 0) : 0;
            var r = chip ? Number(chip.getAttribute('data-rows') || 0) : 0;
            var t = chip ? Number(chip.getAttribute('data-total') || 0) : 0;
            var on = !!sel[mm];
            tr.classList.toggle('m-off', !on);

            if (filtered) {
                if (!on) {
                    cF.textContent = f; cR.textContent = '—'; cT.textContent = '—';
                } else if (tableOv === null) {
                    cF.textContent = f; cR.textContent = '…'; cT.textContent = '…';
                } else {
                    var o = tableOv[mm] || { count: 0, total: 0 };
                    cF.textContent = f;
                    cR.textContent = fmtInt(o.count);
                    cT.textContent = fmt(o.total) + ' €';
                    totF += f; totR += Number(o.count || 0); totM += Number(o.total || 0);
                }
            } else {
                cF.textContent = cF.getAttribute('data-orig');
                cR.textContent = cR.getAttribute('data-orig');
                cT.textContent = cT.getAttribute('data-orig');
                if (on) { totF += f; totR += r; totM += t; }
            }
        });

        if (thA) thA.textContent = filtered ? (entries.length > 1 ? 'Montant (2 filtres) (€)' : 'Montant filtré (€)') : thA.getAttribute('data-orig');

        if (!filtered && cnt === 12) {
            [fLbl, fF, fR, fT].forEach(function (n) { if (n) n.textContent = n.getAttribute('data-orig'); });
        } else {
            if (fLbl) fLbl.textContent = (filtered ? (entries.length > 1 ? 'TOTAL 2 FILTRES' : 'TOTAL FILTRÉ') : 'TOTAL SÉLECTION') + ' · ' + (cnt === 12 ? YEAR : cnt + ' mois');
            if (fF) fF.textContent = String(totF);
            if (fR) fR.textContent = (filtered && tableOv === null) ? '…' : fmtInt(totR);
            if (fT) fT.textContent = (filtered && tableOv === null) ? '…' : fmt(totM) + ' €';
        }

        var note = document.getElementById('synFilterNote');
        if (note) {
            if (filtered) {
                var desc = entries.map(function (e) {
                    return '<b>' + esc(e.col) + '</b> : ' + esc(formatValsList(e.vals));
                }).join(' &nbsp;+&nbsp; ');
                var labelPrefix = entries.length > 1 ? '2 filtres actifs · ' : 'Filtre actif · ';
                var btnLabel = entries.length > 1 ? 'Retirer les filtres' : 'Retirer le filtre';
                note.innerHTML = '<span><i class="fa-solid fa-filter"></i> ' + labelPrefix + desc +
                    ' — les montants ci-dessous concernent cette sélection.</span>' +
                    '<button type="button" class="yr-mini-btn" id="synNoteClear">' + btnLabel + '</button>';
                note.classList.add('show');
            } else {
                note.innerHTML = '';
                note.classList.remove('show');
            }
        }
    }

    // Cache en mémoire des valeurs par mois (simples et croisées)
    var valCache = {};
    var inflight = {};
    function rawOf(it) { return it.v === '' ? '__EMPTY__' : it.v; }

    function otherActiveFilter(forCol) {
        var entries = activeFilterEntries();
        for (var i = 0; i < entries.length; i++) {
            if (entries[i].col !== forCol) return entries[i];
        }
        return null;
    }

    function cacheKeyFor(col, other) {
        if (!other) return col + '||';
        var sorted = other.vals.slice().sort();
        return col + '||' + other.col + ':' + sorted.join(',');
    }

    function ensureVals(col, done, fail, explicitOther) {
        if (!col) return;
        var other = explicitOther !== undefined ? explicitOther : otherActiveFilter(col);
        var key = cacheKeyFor(col, other);
        if (valCache[key]) { if (done) done(valCache[key]); return; }
        if (inflight[key]) {
            if (done) inflight[key].push({ done: done, fail: fail });
            return;
        }
        inflight[key] = done ? [{ done: done, fail: fail }] : [];

        var p = new URLSearchParams();
        p.set('year', YEAR);
        p.set('col', col);
        p.set('by_month', '1');
        if (other) {
            p.set('fcol', other.col);
            other.vals.forEach(function (v) { p.append('fvals[]', v); });
        }
        fetch(VALUES_URL + '?' + p.toString(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(function (d) {
                valCache[key] = d.values || [];
                var cbs = inflight[key] || [];
                delete inflight[key];
                cbs.forEach(function (cb) { if (cb.done) cb.done(valCache[key]); });
            })
            .catch(function (e) {
                var cbs = inflight[key] || [];
                delete inflight[key];
                cbs.forEach(function (cb) { if (cb.fail) cb.fail(e); });
            });
    }

    function sumItem(it, months) {
        var n = 0, t = 0;
        months.forEach(function (mm) {
            var x = it.m && it.m[mm];
            if (x) { n += Number(x.n || 0); t += Number(x.tot || 0); }
        });
        return { n: n, tot: t };
    }

    function aggregateFromVals(vals, chosenVals, entries) {
        var months = getSelectedMonths();
        var items = vals.filter(function (it) { return chosenVals.indexOf(rawOf(it)) !== -1; });
        var tot = 0, rows = 0;
        tableOv = {};
        months.forEach(function (mm) {
            var c = 0, t = 0;
            items.forEach(function (it) {
                var x = it.m && it.m[mm];
                if (x) { c += Number(x.n || 0); t += Number(x.tot || 0); }
            });
            tableOv[mm] = { count: c, total: t };
            rows += c;
            tot += t;
        });
        kpiOverride = {
            tot: tot,
            rows: rows,
            colsLabel: entries.map(function (e) { return e.col; }).join(' + '),
            names: entries.map(function (e) { return formatValsList(e.vals); }).join(' × ')
        };
    }

    // Calcule instantanément (0 ms) depuis valCache pour 1 OU 2 filtres simultanés !
    function computeSel() {
        var entries = activeFilterEntries();
        if (!entries.length) {
            kpiOverride = null;
            tableOv = null;
            return true;
        }

        if (entries.length === 1) {
            var e1 = entries[0];
            var vals1 = valCache[e1.col + '||'];
            if (!vals1) return false;
            aggregateFromVals(vals1, e1.vals, entries);
            return true;
        }

        // 2 filtres simultanés : on lit directement les données croisées déjà en cache !
        var f1 = entries[0], f2 = entries[1];
        var k21 = cacheKeyFor(f2.col, f1);
        if (valCache[k21]) {
            aggregateFromVals(valCache[k21], f2.vals, entries);
            return true;
        }
        var k12 = cacheKeyFor(f1.col, f2);
        if (valCache[k12]) {
            aggregateFromVals(valCache[k12], f1.vals, entries);
            return true;
        }
        return false;
    }

    function prefetchOtherFilter() {
        var entries = activeFilterEntries();
        if (entries.length !== 1) return;
        var active = entries[0];
        var otherCol = (active.col === btn1Col()) ? btn2Col() : btn1Col();
        if (otherCol && otherCol !== active.col) {
            ensureVals(otherCol, null, null, active);
        }
    }

    function loadSelStats() {
        if (computeSel()) {
            kpiLoading = false;
            syncMonthChips();
            prefetchOtherFilter();
            return;
        }

        var entries = activeFilterEntries();
        var reqId = ++statsReq;
        kpiLoading = true;
        tableOv = null;
        syncMonthChips();

        if (entries.length === 1) {
            ensureVals(entries[0].col, function () {
                if (reqId !== statsReq) return;
                kpiLoading = false;
                if (computeSel()) syncMonthChips();
                prefetchOtherFilter();
            }, function () {
                if (reqId !== statsReq) return;
                kpiLoading = false;
                syncMonthChips();
            }, null);
            return;
        }

        // Cas où aucun des 2 croisements n'était encore en cache
        var f1 = entries[0], f2 = entries[1];
        ensureVals(f2.col, function () {
            if (reqId !== statsReq) return;
            kpiLoading = false;
            if (computeSel()) syncMonthChips();
        }, function () {
            if (reqId !== statsReq) return;
            kpiLoading = false;
            syncMonthChips();
        }, f1);
    }

    function buildParams(page, isExport) {
        var p = new URLSearchParams();
        p.set('year', YEAR);
        var months = getSelectedMonths();
        if (months.length === 0) {
            p.append('months[]', 'none');
        } else {
            months.forEach(function (mm) { p.append('months[]', mm); });
        }
        var q = qIn.value.trim();
        if (q) p.set('q', q);
        if (colSel.value) p.set('col', colSel.value);

        var entries = activeFilterEntries();
        if (entries[0]) {
            p.set('vcol', entries[0].col);
            entries[0].vals.forEach(function (x) { p.append('vals[]', x); });
        }
        if (entries[1]) {
            p.set('vcol2', entries[1].col);
            entries[1].vals.forEach(function (x) { p.append('vals2[]', x); });
        }

        if (isExport) {
            p.set('export', '1');
            if (colsList) {
                colsList.querySelectorAll('input[type=checkbox]:checked').forEach(function (cb) {
                    p.append('cols[]', cb.value);
                });
            }
        } else {
            p.set('page', String(page || 1));
        }
        return p;
    }

    function runYearSearch(page) {
        var q = qIn.value.trim();
        var months = getSelectedMonths();

        if (months.length === 0) {
            resBox.classList.add('show');
            clearBtn.style.display = 'inline-flex';
            statsEl.innerHTML = '<span style="color:#be123c;">Aucun mois sélectionné. Cochez au moins un mois (M01..M12).</span>';
            pagEl.innerHTML = '';
            monthsEl.innerHTML = '';
            tblWrap.innerHTML = '';
            return;
        }

        if (!q && months.length === 12 && !hasAnyFilter()) {
            resBox.classList.remove('show');
            clearBtn.style.display = 'none';
            return;
        }

        resBox.classList.add('show');
        clearBtn.style.display = 'inline-flex';
        statsEl.innerHTML = '<span>Chargement des ' + months.length + ' mois sélectionnés de ' + esc(YEAR) + '…</span>';
        pagEl.innerHTML = '';
        monthsEl.innerHTML = '';
        tblWrap.innerHTML = '';

        var p = buildParams(page || 1, false);

        if (window.__yrCtl) { try { window.__yrCtl.abort(); } catch (e) {} }
        var ctl = (typeof AbortController !== 'undefined') ? new AbortController() : null;
        window.__yrCtl = ctl;

        fetch(URL + '?' + p.toString(), {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            signal: ctl ? ctl.signal : undefined
        })
            .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(function (d) {
                var cnt = Number(d.count || 0);
                var tot = Number(d.total_montant || 0);
                statsEl.innerHTML =
                    '<span class="yr-badge-cnt">' + cnt.toLocaleString('fr-FR') + ' résultat(s) (' + months.length + ' mois)</span>' +
                    '<span class="yr-badge-amt">Total : ' + fmt(tot) + ' €</span>';

                var mHtml = '';
                (d.by_month || []).forEach(function (m) {
                    mHtml += '<span class="yr-m-tag">' + esc(m.label) + ' (' + m.count + ') : <b>' + fmt(m.total) + ' €</b>' +
                        '<button type="button" class="yr-m-rm" data-rm-mm="' + esc(m.mm) + '" title="Exclure ' + esc(m.label) + '">✕</button></span>';
                });
                monthsEl.innerHTML = mHtml;

                var cur = Number(d.page || 1);
                var last = Number(d.last_page || 1);
                if (last > 1) {
                    var pHtml = '';
                    if (cur > 1) pHtml += '<button type="button" class="pg-btn" data-p="' + (cur - 1) + '">‹</button>';
                    pHtml += '<span style="font-size:12px;color:var(--ink-500);padding:0 6px;">Page ' + cur + ' / ' + last + '</span>';
                    if (cur < last) pHtml += '<button type="button" class="pg-btn" data-p="' + (cur + 1) + '">›</button>';
                    pagEl.innerHTML = pHtml;
                }

                var rows = d.rows || [];
                var headers = d.headers || [];
                if (!rows.length) {
                    tblWrap.innerHTML = '<div style="padding:18px;text-align:center;color:var(--ink-500);font-size:12.5px;">Aucun résultat trouvé sur les mois sélectionnés de ' + esc(YEAR) + '.</div>';
                    return;
                }

                var t = '<table><thead><tr><th>Mois</th><th>Fichier</th><th class="hl-green">Montant (€)</th><th>Action</th>';
                headers.forEach(function (h) { t += '<th>' + esc(h) + '</th>'; });
                t += '</tr></thead><tbody>';

                rows.forEach(function (r) {
                    t += '<tr>' +
                        '<td>' + esc(r.mois_label) + '</td>' +
                        '<td>' + esc(r.filename) + '</td>' +
                        '<td class="num-main">' + fmt(r.montant) + ' €</td>' +
                        '<td><a class="open-mini" href="' + esc(r.open_url) + '"><i class="fa-regular fa-eye"></i> Ouvrir</a></td>';
                    var rowData = r.data || {};
                    headers.forEach(function (h) {
                        t += '<td>' + esc(rowData[h] != null ? rowData[h] : '') + '</td>';
                    });
                    t += '</tr>';
                });
                t += '</tbody></table>';
                tblWrap.innerHTML = t;
            })
            .catch(function (e) {
                if (e && e.name === 'AbortError') return;
                statsEl.innerHTML = '<span style="color:#be123c;">Erreur lors de la recherche annuelle' + (e && e.message ? ' (' + esc(e.message) + ')' : '') + '.</span>';
            });
    }

    monthsBar.addEventListener('change', function () {
        if (hasAnyFilter()) loadSelStats(); else syncMonthChips();
        if (resBox.classList.contains('show')) runYearSearch(1);
    });

    selAllBtn.addEventListener('click', function () {
        monthsBar.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = true; });
        if (hasAnyFilter()) loadSelStats(); else syncMonthChips();
        if (resBox.classList.contains('show')) runYearSearch(1);
    });

    clrAllBtn.addEventListener('click', function () {
        monthsBar.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = false; });
        if (hasAnyFilter()) loadSelStats(); else syncMonthChips();
        if (resBox.classList.contains('show')) runYearSearch(1);
    });

    monthsEl.addEventListener('click', function (e) {
        var btn = e.target.closest('button[data-rm-mm]');
        if (!btn) return;
        var mm = btn.getAttribute('data-rm-mm');
        var cb = monthsBar.querySelector('input[value="' + mm + '"]');
        if (cb) {
            cb.checked = false;
            if (hasAnyFilter()) loadSelStats(); else syncMonthChips();
            runYearSearch(1);
        }
    });

    exportBtn.addEventListener('click', function () {
        var months = getSelectedMonths();
        if (months.length === 0) {
            alert('Veuillez sélectionner au moins un mois (M01..M12) avant d\'exporter.');
            return;
        }
        window.location.href = URL + '?' + buildParams(1, true).toString();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        runYearSearch(1);
    });

    pagEl.addEventListener('click', function (e) {
        var btn = e.target.closest('button[data-p]');
        if (!btn) return;
        runYearSearch(Number(btn.getAttribute('data-p')));
    });

    clearBtn.addEventListener('click', function () {
        qIn.value = '';
        activeFilters = {};
        kpiOverride = null;
        kpiLoading = false;
        tableOv = null;
        statsReq++;
        updateValBtn();
        monthsBar.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = true; });
        syncMonthChips();
        resBox.classList.remove('show');
        clearBtn.style.display = 'none';
    });

    // ===== Filtres par valeurs (2 filtres simultanés) =====
    var valWrap = document.getElementById('yrValWrap');
    var valBtn = document.getElementById('yrValBtn');
    var valBtnTxt = document.getElementById('yrValBtnTxt');
    var valPop = document.getElementById('yrValPop');
    var valList = document.getElementById('yrValList');
    var valSearch = document.getElementById('yrValSearch');
    var valSum = document.getElementById('yrValSum');

    function pruneOrphanFilters() {
        var c1 = btn1Col();
        var c2 = btn2Col();
        Object.keys(activeFilters).forEach(function (k) {
            if (k !== c1 && k !== c2) delete activeFilters[k];
        });
    }

    function clearSingleFilter(col) {
        if (!col) return;
        delete activeFilters[col];
        statsReq++;
        if (popCol === col) {
            if (valList) valList.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = false; });
            if (valSum) valSum.textContent = '';
            if (valPop) valPop.classList.remove('show');
        }
        updateValBtn();
        if (hasAnyFilter()) {
            loadSelStats();
        } else {
            kpiOverride = null;
            kpiLoading = false;
            tableOv = null;
            syncMonthChips();
        }
        if (resBox.classList.contains('show')) runYearSearch(1);
    }

    function clearAllValFilters() {
        activeFilters = {};
        kpiOverride = null;
        kpiLoading = false;
        tableOv = null;
        statsReq++;
        if (valList) valList.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = false; });
        if (valSum) valSum.textContent = '';
        updateValBtn();
        syncMonthChips();
        if (valPop) valPop.classList.remove('show');
        if (resBox.classList.contains('show')) runYearSearch(1);
    }

    function updateValBtn() {
        var c1 = btn1Col();
        var v1 = (c1 && activeFilters[c1]) ? activeFilters[c1] : [];
        if (valWrap) valWrap.style.display = c1 ? '' : 'none';
        if (valBtnTxt) valBtnTxt.textContent = v1.length ? c1 + ' (' + v1.length + ')' : (c1 || 'Valeurs');
        if (valBtn) valBtn.classList.toggle('on', v1.length > 0);
        var x = document.getElementById('yrValX');
        if (x) x.style.display = v1.length > 0 ? 'inline-flex' : 'none';

        var c2 = btn2Col();
        var w2 = document.getElementById('yrVal2Wrap');
        if (w2) {
            w2.style.display = (c2 && c2 !== c1) ? '' : 'none';
            var v2 = (c2 && activeFilters[c2]) ? activeFilters[c2] : [];
            var t2 = document.getElementById('yrVal2BtnTxt');
            if (t2) t2.textContent = v2.length ? c2 + ' (' + v2.length + ')' : c2;
            var b2 = document.getElementById('yrVal2Btn');
            if (b2) b2.classList.toggle('on', v2.length > 0);
            var x2 = document.getElementById('yrVal2X');
            if (x2) x2.style.display = v2.length > 0 ? 'inline-flex' : 'none';
        }
    }

    function refreshValSum() {
        var n = 0, tot = 0, cnt = 0;
        valList.querySelectorAll('input[type=checkbox]:checked').forEach(function (cb) {
            n++; tot += Number(cb.getAttribute('data-tot') || 0); cnt += Number(cb.getAttribute('data-n') || 0);
        });
        valSum.textContent = n ? (n + ' sél. · ' + cnt.toLocaleString('fr-FR') + ' lignes · ' + fmt(tot) + ' €') : '';
    }

    function renderValList() {
        var col = popCol;
        if (!col) return;
        var other = otherActiveFilter(col);
        var key = cacheKeyFor(col, other);
        var vals = valCache[key];
        if (!vals) return;

        var months = getSelectedMonths();
        var keep = {};
        if (valList.querySelector('input[type=checkbox]')) {
            valList.querySelectorAll('input[type=checkbox]:checked').forEach(function (cb) { keep[cb.value] = true; });
        } else if (activeFilters[col]) {
            activeFilters[col].forEach(function (v) { keep[v] = true; });
        }

        var rows = vals.map(function (it) { var s = sumItem(it, months); return { it: it, n: s.n, tot: s.tot }; })
            .filter(function (x) { return x.n > 0 || keep[rawOf(x.it)]; })
            .sort(function (a, b) { return b.tot - a.tot; });

        var html = '';
        if (other) {
            html += '<div style="padding:5px 8px;margin-bottom:4px;border-radius:6px;background:var(--blue-50);color:var(--blue);font-size:11px;">' +
                '<i class="fa-solid fa-filter"></i> Croisé avec <b>' + esc(other.col) + '</b> : ' + esc(formatValsList(other.vals)) + '</div>';
        }
        rows.forEach(function (x) {
            var raw = rawOf(x.it);
            var label = x.it.v === '' ? '(Vide)' : x.it.v;
            html += '<label class="yr-val-row" data-l="' + esc(label.toLowerCase()) + '" style="display:flex;align-items:center;gap:8px;padding:6px 8px;font-size:12.5px;cursor:pointer;">' +
                '<input type="checkbox" value="' + esc(raw) + '" data-n="' + x.n + '" data-tot="' + x.tot + '" ' + (keep[raw] ? 'checked' : '') + '>' +
                '<span style="flex:1;font-weight:600;">' + esc(label) + '</span>' +
                '<small style="color:var(--ink-500);">' + Number(x.n).toLocaleString('fr-FR') + '</small>' +
                '<b style="min-width:92px;text-align:right;">' + fmt(x.tot) + ' €</b></label>';
        });
        valList.innerHTML = html || '<div style="padding:10px;font-size:12px;color:var(--ink-500);">Aucune valeur sur les mois sélectionnés</div>';
        if (valSearch && valSearch.value) valSearch.dispatchEvent(new Event('input'));
        refreshValSum();
    }

    function loadValues() {
        var col = popCol;
        if (!col) return;
        var other = otherActiveFilter(col);
        var key = cacheKeyFor(col, other);
        if (valCache[key]) { renderValList(); return; }
        valList.innerHTML = '<div style="padding:10px;font-size:12px;">Chargement…</div>';
        ensureVals(col, function () {
            if (popCol === col) renderValList();
        }, function (e) {
            if (popCol === col) valList.innerHTML = '<div style="padding:10px;font-size:12px;color:#be123c;">Erreur (' + esc(e && e.message ? e.message : '?') + ')</div>';
        }, other);
    }

    if (valBtn && valPop) {
        colSel.addEventListener('change', function () {
            pruneOrphanFilters();
            updateValBtn();
            valPop.classList.remove('show');
            if (hasAnyFilter()) {
                loadSelStats();
            } else {
                kpiOverride = null;
                kpiLoading = false;
                tableOv = null;
                syncMonthChips();
            }
            if (resBox.classList.contains('show')) runYearSearch(1);
        });

        valOwner = valWrap;
        function openValPop(owner, col) {
            if (!col) return;
            if (valPop.classList.contains('show') && valOwner === owner && popCol === col) {
                valPop.classList.remove('show');
                return;
            }
            valOwner = owner;
            popCol = col;
            owner.appendChild(valPop);
            valList.innerHTML = '';
            if (valSearch) valSearch.value = '';
            valPop.classList.add('show');
            loadValues();
        }

        valBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            openValPop(valWrap, btn1Col());
        });

        var val2Btn = document.getElementById('yrVal2Btn');
        var val2Wrap = document.getElementById('yrVal2Wrap');
        if (val2Btn && val2Wrap) {
            val2Btn.addEventListener('click', function (e) {
                e.stopPropagation();
                openValPop(val2Wrap, btn2Col());
            });
            var x2Btn = document.getElementById('yrVal2X');
            if (x2Btn) x2Btn.addEventListener('click', function (e) { e.stopPropagation(); clearSingleFilter(btn2Col()); });
        }

        document.addEventListener('click', function (e) {
            if (valOwner && !valOwner.contains(e.target)) valPop.classList.remove('show');
        });

        valList.addEventListener('change', refreshValSum);

        var searchTimer = null;
        valSearch.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                var t = valSearch.value.trim().toLowerCase();
                valList.querySelectorAll('.yr-val-row').forEach(function (r) {
                    r.style.display = (!t || r.getAttribute('data-l').indexOf(t) !== -1) ? 'flex' : 'none';
                });
            }, 60);
        });

        document.getElementById('yrValAll').addEventListener('click', function () {
            valList.querySelectorAll('.yr-val-row').forEach(function (r) {
                if (r.style.display !== 'none') r.querySelector('input').checked = true;
            });
            refreshValSum();
        });

        document.getElementById('yrValNone').addEventListener('click', function () {
            valList.querySelectorAll('input[type=checkbox]').forEach(function (cb) { cb.checked = false; });
            refreshValSum();
        });

        document.getElementById('yrValClear').addEventListener('click', function () {
            clearSingleFilter(popCol);
        });

        var xBtn = document.getElementById('yrValX');
        if (xBtn) xBtn.addEventListener('click', function (e) { e.stopPropagation(); clearSingleFilter(btn1Col()); });

        var noteEl = document.getElementById('synFilterNote');
        if (noteEl) noteEl.addEventListener('click', function (e) { if (e.target.closest('#synNoteClear')) clearAllValFilters(); });

        document.getElementById('yrValApply').addEventListener('click', function () {
            var chosen = [];
            valList.querySelectorAll('input[type=checkbox]:checked').forEach(function (cb) { chosen.push(cb.value); });
            if (popCol) {
                if (chosen.length) {
                    activeFilters[popCol] = chosen;
                } else {
                    delete activeFilters[popCol];
                }
            }
            statsReq++;
            kpiOverride = null;
            tableOv = null;
            updateValBtn();
            valPop.classList.remove('show');
            if (hasAnyFilter()) {
                loadSelStats();
            } else {
                kpiLoading = false;
                syncMonthChips();
            }
            if (resBox.classList.contains('show')) runYearSearch(1);
        });
    }

    updateValBtn();
    syncMonthChips();
    updateColsCounter();

    // Préchargement silencieux en arrière-plan pour ouverture instantanée des 2 filtres
    setTimeout(function () {
        if (DEFAULT_COL) ensureVals(DEFAULT_COL, null, null, null);
        if (PARTNER_COL) ensureVals(PARTNER_COL, null, null, null);
    }, 350);
})();
</script>
</body>
</html>