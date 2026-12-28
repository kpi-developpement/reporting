<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Benifice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root{--bg:#f3f6fc;--white:#fff;--ink-900:#0b1c3f;--ink-700:#33486e;--ink-500:#64789c;--line:#e3eaf6;--blue:#1d4ed8;--blue-50:#eff5ff;--blue-100:#dbe8ff;--navy:#0f2a66;--green:#059669;--green-soft:#ecfdf5}
        *{box-sizing:border-box}
        html,body{margin:0;min-height:100vh;background:var(--bg);color:var(--ink-900);font-family:'Inter',-apple-system,'Segoe UI',sans-serif;-webkit-font-smoothing:antialiased}
        .bg{position:fixed;inset:0;z-index:0;pointer-events:none;
            background:radial-gradient(900px 500px at 8% -5%,rgba(59,130,246,.14),transparent 60%),
                       radial-gradient(800px 500px at 100% 100%,rgba(20,184,166,.12),transparent 60%),
                       linear-gradient(rgba(29,78,216,.045) 1px,transparent 1px),
                       linear-gradient(90deg,rgba(29,78,216,.045) 1px,transparent 1px);
            background-size:auto,auto,48px 48px,48px 48px;
            -webkit-mask-image:linear-gradient(180deg,#000 55%,rgba(0,0,0,.45));mask-image:linear-gradient(180deg,#000 55%,rgba(0,0,0,.45))}
        .page{position:relative;z-index:2}
        .content{max-width:1100px;margin:0 auto;padding:0 24px 50px}
        .card{position:relative;overflow:hidden;background:var(--white);border:1px solid var(--line);border-radius:22px;padding:30px;box-shadow:0 12px 32px -18px rgba(15,42,102,.22)}
        .card::before{content:"";position:absolute;top:0;left:0;right:0;height:5px;background:linear-gradient(90deg,#1e40af,#3b82f6)}
        .kicker{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;background:var(--blue-50);border:1px solid var(--blue-100);color:var(--blue);font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase}
        h2{font-family:'Manrope',sans-serif;font-weight:800;font-size:30px;letter-spacing:-.6px;margin:14px 0 6px}
        .hello{margin:0 0 18px;font-size:14px;color:var(--ink-500)}
        .hello b{color:var(--ink-900)}
        .badge{display:inline-flex;align-items:center;gap:7px;padding:5px 11px;border-radius:999px;font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
        .badge.admin{background:var(--blue-50);color:var(--blue);border:1px solid var(--blue-100)}
        .badge.user{background:var(--green-soft);color:var(--green);border:1px solid #a7f3d0}
        hr{border:0;border-top:1px solid var(--line);margin:22px 0}
        .ok{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--ink-700);margin:0}
        .ok i{color:var(--green)}
    </style>
    @include('partials.favicon')
</head>
<body>
<div class="bg" aria-hidden="true"></div>

<div class="page">
    @include('partials.topbar', ['active' => 'home'])

    <main class="content">
        <div class="card">
            <span class="kicker"><i class="fa-solid fa-chart-column"></i> Dashboard</span>
            <h2>Benifice</h2>
            <p class="hello">Bienvenue <b>{{ auth()->user()->name }}</b></p>

            @if(auth()->user()->role === 'admin')
                <span class="badge admin"><i class="fa-solid fa-shield-halved"></i> Admin</span>
            @else
                <span class="badge user"><i class="fa-regular fa-user"></i> Utilisateur</span>
            @endif

            <hr>

            <p class="ok"><i class="fa-solid fa-circle-check"></i> Connexion réussie.</p>
        </div>
    </main>
</div>
</body>
</html>