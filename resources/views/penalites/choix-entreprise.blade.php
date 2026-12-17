<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir une entreprise · Pénalités</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@600;700;800&display=swap');

        :root {
            --bg: #eef2fa;
            --ink-900: #09132b;
            --ink-700: #1e2f52;
            --ink-500: #52658a;
            --ink-400: #7f91b2;
            --line: #dfe7f5;
            --blue: #1a47d6;
            --purple: #6d28d9;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink-900);
            font-family: 'Plus Jakarta Sans', -apple-system, 'Segoe UI', sans-serif;
            display: grid;
            place-items: center;
            padding: 28px 20px;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ================= ANIMATED AMBIENT CANVAS ================= */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(1100px 620px at 50% -12%, rgba(255, 255, 255, .9), transparent 70%),
                linear-gradient(180deg, #f4f7fd 0%, #e9effb 100%);
        }
        .bg-grid {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(26, 71, 214, .13) 1.2px, transparent 1.2px);
            background-size: 30px 30px;
            mask-image: radial-gradient(ellipse 75% 75% at 50% 45%, #000 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 75% 75% at 50% 45%, #000 30%, transparent 100%);
            opacity: .8;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(85px);
            will-change: transform, opacity;
            transition: opacity .6s var(--ease), transform .8s var(--ease);
        }
        .orb-blue {
            width: 620px; height: 620px;
            top: -160px; left: -120px;
            background: radial-gradient(circle, rgba(37, 99, 235, .48), rgba(37, 99, 235, 0) 70%);
            opacity: .45;
            animation: drift1 18s ease-in-out infinite alternate;
        }
        .orb-purple {
            width: 600px; height: 600px;
            bottom: -170px; right: -120px;
            background: radial-gradient(circle, rgba(124, 58, 237, .46), rgba(124, 58, 237, 0) 70%);
            opacity: .42;
            animation: drift2 21s ease-in-out infinite alternate;
        }
        .orb-teal {
            width: 440px; height: 440px;
            top: 42%; left: 50%;
            transform: translate(-50%, -50%);
            background: radial-gradient(circle, rgba(13, 148, 136, .26), rgba(13, 148, 136, 0) 70%);
            opacity: .38;
            animation: drift3 24s ease-in-out infinite alternate;
        }

        /* Ambient mood shift on card hover */
        body[data-hover="kyntus"] .orb-blue   { opacity: .78; }
        body[data-hover="kyntus"] .orb-purple { opacity: .20; }
        body[data-hover="tisseo"] .orb-purple { opacity: .78; }
        body[data-hover="tisseo"] .orb-blue   { opacity: .20; }

        @keyframes drift1 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(110px, 80px, 0) scale(1.14); }
        }
        @keyframes drift2 {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-100px, -75px, 0) scale(1.12); }
        }
        @keyframes drift3 {
            0%   { transform: translate3d(-50%, -50%, 0) scale(1); }
            100% { transform: translate3d(-44%, -58%, 0) scale(1.18); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.5); opacity: .5; }
        }

        /* ================= MAIN WRAPPER ================= */
        .wrap {
            position: relative;
            z-index: 2;
            width: min(860px, 100%);
        }

        /* ================= HEADER ================= */
        .head {
            text-align: center;
            margin-bottom: 34px;
            animation: fadeUp .55s var(--ease) both;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            margin-bottom: 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(12px);
            border: 1.5px solid rgba(255, 255, 255, .95);
            box-shadow: 0 8px 22px -12px rgba(10, 31, 82, .22);
            font: 800 11px 'JetBrains Mono', monospace;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--blue);
        }
        .eyebrow .dot {
            width: 7px; height: 7px; border-radius: 50%; background: #10b981;
            animation: pulseDot 2s ease-in-out infinite;
        }

        .ico-wrap {
            position: relative;
            width: 74px; height: 74px;
            margin: 0 auto 18px;
            display: grid; place-items: center;
        }
        .ico-ring {
            position: absolute;
            inset: -6px;
            border-radius: 26px;
            background: conic-gradient(from 0deg, rgba(26, 71, 214, .45), rgba(109, 40, 217, .45), rgba(13, 148, 136, .35), rgba(26, 71, 214, .45));
            filter: blur(8px);
            opacity: .5;
            animation: spinSlow 10s linear infinite;
        }
        .head .ico {
            position: relative;
            width: 68px; height: 68px;
            border-radius: 22px;
            background: linear-gradient(135deg, #ffffff, #edf3ff);
            border: 1.5px solid rgba(255, 255, 255, .98);
            color: var(--blue);
            display: grid; place-items: center;
            font-size: 27px;
            box-shadow: 0 18px 34px -18px rgba(26, 71, 214, .55);
            transition: transform .35s var(--ease);
        }
        .ico-wrap:hover .ico { transform: scale(1.08) rotate(-5deg); }

        h1 {
            margin: 0;
            font-size: 33px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: var(--ink-900);
        }
        h1 span {
            background: linear-gradient(135deg, #1a47d6 0%, #6d28d9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .head p {
            color: var(--ink-500);
            font-size: 14.5px;
            font-weight: 600;
            margin: 10px auto 0;
            max-width: 480px;
            line-height: 1.55;
        }

        /* ================= INTERACTIVE CARDS ================= */
        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            perspective: 1100px;
        }

        .card {
            --c: #1a47d6;
            --c2: #2563eb;
            --mx: 50%;
            --my: 50%;
            --rx: 0deg;
            --ry: 0deg;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: rgba(255, 255, 255, .86);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1.5px solid rgba(255, 255, 255, .96);
            border-radius: 26px;
            padding: 30px 28px 26px;
            text-align: center;
            box-shadow:
                0 20px 44px -26px rgba(10, 31, 82, .32),
                inset 0 1px 0 rgba(255, 255, 255, .95);
            transform: rotateX(var(--rx)) rotateY(var(--ry)) translateY(0);
            transform-style: preserve-3d;
            transition: transform .32s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease), background .35s var(--ease);
            animation: fadeUp .6s var(--ease) both;
        }
        .card.kyntus { --c: #1a47d6; --c2: #0a1f52; animation-delay: .08s; }
        .card.tisseo { --c: #7c3aed; --c2: #4c1d95; animation-delay: .16s; }

        /* Top gradient hairline */
        .card::before {
            content: "";
            position: absolute;
            top: 0; left: 24px; right: 24px; height: 3.5px;
            border-radius: 0 0 8px 8px;
            background: linear-gradient(90deg, transparent, var(--c), transparent);
            opacity: .6;
            transition: left .35s var(--ease), right .35s var(--ease), opacity .35s var(--ease);
        }
        /* Mouse-tracking spotlight */
        .card::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(360px circle at var(--mx) var(--my), color-mix(in srgb, var(--c) 15%, transparent), transparent 62%);
            opacity: 0;
            transition: opacity .35s var(--ease);
        }

        .card:hover {
            background: rgba(255, 255, 255, .96);
            border-color: color-mix(in srgb, var(--c) 45%, white);
            box-shadow:
                0 32px 62px -24px color-mix(in srgb, var(--c) 42%, rgba(10, 31, 82, .35)),
                inset 0 1px 0 rgba(255, 255, 255, 1);
        }
        .card:hover::before { left: 0; right: 0; opacity: 1; }
        .card:hover::after  { opacity: 1; }

        .card-top-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0 auto 20px;
            padding: 4px 11px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--c) 9%, white);
            color: var(--c);
            font: 800 10.5px 'JetBrains Mono', monospace;
            letter-spacing: .6px;
            text-transform: uppercase;
            transition: transform .25s var(--ease), background .25s var(--ease);
        }
        .card:hover .card-top-badge { transform: translateY(-2px); background: color-mix(in srgb, var(--c) 14%, white); }

        .logo {
            position: relative;
            width: 68px; height: 68px;
            border-radius: 20px;
            margin: 0 auto 18px;
            display: grid; place-items: center;
            font-size: 26px;
            background: color-mix(in srgb, var(--c) 12%, white);
            color: var(--c);
            box-shadow: 0 12px 26px -16px color-mix(in srgb, var(--c) 65%, transparent);
            transition: transform .38s var(--ease), background .32s var(--ease), color .32s var(--ease), box-shadow .32s var(--ease);
        }
        .card:hover .logo {
            transform: scale(1.12) translateY(-4px) rotate(-6deg);
            background: linear-gradient(135deg, var(--c), var(--c2));
            color: #fff;
            box-shadow: 0 18px 34px -12px color-mix(in srgb, var(--c) 75%, transparent);
        }

        .card h2 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.45px;
            color: var(--ink-900);
            transition: color .25s var(--ease);
        }
        .card:hover h2 { color: var(--c); }

        .card p {
            color: var(--ink-500);
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.55;
            margin: 0 auto 18px;
            max-width: 300px;
            min-height: 42px;
        }

        .tags {
            display: flex;
            justify-content: center;
            gap: 7px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 9px;
            background: #f4f7fd;
            border: 1px solid var(--line);
            color: var(--ink-700);
            font-size: 11.5px;
            font-weight: 700;
            transition: border-color .22s var(--ease), background .22s var(--ease), transform .22s var(--ease);
        }
        .tag i { color: var(--c); font-size: 10.5px; }
        .card:hover .tag {
            background: #fff;
            border-color: color-mix(in srgb, var(--c) 26%, var(--line));
        }

        /* CTA Button with Shimmer */
        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 48px;
            padding: 0 22px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--c2), var(--c));
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            font-size: 13.5px;
            width: 100%;
            box-shadow: 0 14px 28px -14px color-mix(in srgb, var(--c) 85%, transparent);
            transition: transform .25s var(--ease), box-shadow .25s var(--ease), filter .25s var(--ease);
        }
        .btn::after {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 65%; height: 100%;
            background: linear-gradient(110deg, transparent, rgba(255, 255, 255, .3), transparent);
            transition: left .6s var(--ease);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 36px -14px color-mix(in srgb, var(--c) 95%, transparent);
            filter: brightness(1.06);
        }
        .btn:hover::after { left: 135%; }
        .btn:active { transform: translateY(0) scale(.98); }
        .btn i { transition: transform .25s var(--ease); }
        .card:hover .btn i { transform: translateX(5px); }

        /* ================= FOOTER NOTE ================= */
        .foot {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            color: var(--ink-400);
            font-size: 12.5px;
            font-weight: 600;
            margin-top: 28px;
            animation: fadeUp .65s var(--ease) .24s both;
        }
        .foot i { color: var(--blue); opacity: .75; }

        @media (max-width: 680px) {
            .cards { grid-template-columns: 1fr; }
            h1 { font-size: 25px; }
            .card { padding: 24px 20px; }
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
    <div class="orb orb-blue"></div>
    <div class="orb orb-purple"></div>
    <div class="orb orb-teal"></div>
    <div class="bg-grid"></div>
</div>

<div class="wrap">
    <div class="head">
        <div class="eyebrow"><span class="dot"></span> Espace Pénalités · Multi-entités</div>
        <div class="ico-wrap">
            <div class="ico-ring"></div>
            <div class="ico"><i class="fa-solid fa-building-shield"></i></div>
        </div>
        <h1>Gestion des <span>pénalités</span></h1>
        <p>Choisissez l'entreprise pour accéder à son espace de suivi mensuel, ses contestations et son tableau annuel.</p>
    </div>

    <div class="cards">
        <div class="card kyntus" data-ent="kyntus">
            <div>
                <div class="card-top-badge"><i class="fa-solid fa-shield-halved"></i> Espace dédié</div>
                <div class="logo"><i class="fa-solid fa-building"></i></div>
                <h2>KYNTUS</h2>
                <p>Importation, analyse par feuille et consultation complète des pénalités KYNTUS.</p>
                <div class="tags">
                    <span class="tag"><i class="fa-solid fa-file-excel"></i> Import mensuel</span>
                    <span class="tag"><i class="fa-solid fa-calendar-check"></i> Suivi annuel</span>
                </div>
            </div>
            <a class="btn" href="{{ route('penalites.index', ['entreprise' => 'kyntus']) }}">
                Accéder à KYNTUS <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="card tisseo" data-ent="tisseo">
            <div>
                <div class="card-top-badge"><i class="fa-solid fa-layer-group"></i> Espace isolé</div>
                <div class="logo"><i class="fa-solid fa-city"></i></div>
                <h2>TISSEO</h2>
                <p>Même interface et mêmes fonctionnalités, avec des données strictement séparées.</p>
                <div class="tags">
                    <span class="tag"><i class="fa-solid fa-file-excel"></i> Import mensuel</span>
                    <span class="tag"><i class="fa-solid fa-calendar-check"></i> Suivi annuel</span>
                </div>
            </div>
            <a class="btn" href="{{ route('penalites.index', ['entreprise' => 'tisseo']) }}">
                Accéder à TISSEO <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="foot">
        <i class="fa-solid fa-lock"></i>
        <span>Les données et historiques de chaque entreprise sont conservés séparément.</span>
    </div>
</div>

<script>
(function () {
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('pointerenter', () => {
            document.body.dataset.hover = card.dataset.ent || '';
        });
        card.addEventListener('pointermove', e => {
            const r = card.getBoundingClientRect();
            const x = e.clientX - r.left;
            const y = e.clientY - r.top;
            card.style.setProperty('--mx', x + 'px');
            card.style.setProperty('--my', y + 'px');
            const ry = ((x / r.width) - 0.5) * 6;
            const rx = ((y / r.height) - 0.5) * -6;
            card.style.setProperty('--rx', rx.toFixed(2) + 'deg');
            card.style.setProperty('--ry', ry.toFixed(2) + 'deg');
        });
        card.addEventListener('pointerleave', () => {
            delete document.body.dataset.hover;
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
        });
    });
})();
</script>
</body>
</html>