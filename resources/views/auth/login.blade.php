<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Reporting / Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg:#f3f6fc; --white:#fff; --ink-900:#0b1c3f; --ink-700:#33486e; --ink-500:#64789c; --ink-400:#8a9bb8;
            --line:#e3eaf6; --line-strong:#cfdaee; --navy:#0f2a66; --blue:#1d4ed8; --blue-50:#eff5ff; --blue-100:#dbe8ff;
            --kyntus-1:#1e40af; --kyntus-2:#3b82f6;
            --green:#059669; --rose:#e11d48;
        }
        *{box-sizing:border-box}
        html,body{margin:0;min-height:100vh;background:var(--bg);color:var(--ink-900);font-family:'Inter',-apple-system,'Segoe UI',sans-serif;-webkit-font-smoothing:antialiased}
        .bg{position:fixed;inset:0;z-index:0;pointer-events:none;
            background:radial-gradient(900px 500px at 8% -5%,rgba(59,130,246,.14),transparent 60%),
                       radial-gradient(800px 500px at 100% 100%,rgba(20,184,166,.12),transparent 60%),
                       linear-gradient(rgba(29,78,216,.045) 1px,transparent 1px),
                       linear-gradient(90deg,rgba(29,78,216,.045) 1px,transparent 1px);
            background-size:auto,auto,48px 48px,48px 48px;
            -webkit-mask-image:linear-gradient(180deg,#000 55%,rgba(0,0,0,.45));mask-image:linear-gradient(180deg,#000 55%,rgba(0,0,0,.45))}
        .page{position:relative;z-index:2;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:28px 16px}
        .wrap{width:100%;max-width:440px}

        .brand{display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:22px;text-decoration:none}
        .brand-ico{width:46px;height:46px;border-radius:13px;display:grid;place-items:center;color:#fff;font-size:19px;background:linear-gradient(135deg,var(--navy),var(--blue));box-shadow:0 8px 18px -6px rgba(29,78,216,.5)}
        .brand-name{font-family:'Manrope',sans-serif;font-weight:800;font-size:19px;letter-spacing:.6px;color:var(--ink-900);line-height:1.1}
        .brand-sub{font-family:'JetBrains Mono',monospace;font-size:9.5px;letter-spacing:2px;color:var(--ink-400);text-transform:uppercase;margin-top:3px}

        .card{position:relative;overflow:hidden;background:var(--white);border:1px solid var(--line);border-radius:22px;padding:32px 32px 28px;box-shadow:0 12px 32px -18px rgba(15,42,102,.22)}
        .card::before{content:"";position:absolute;top:0;left:0;right:0;height:5px;background:linear-gradient(90deg,var(--kyntus-1),var(--kyntus-2))}
        .card::after{content:"";position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,#eef4ff,transparent 70%);pointer-events:none}
        .card > *{position:relative;z-index:1}

        .kicker{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;background:var(--blue-50);border:1px solid var(--blue-100);color:var(--blue);font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase}
        h1{font-family:'Manrope',sans-serif;font-weight:800;font-size:28px;letter-spacing:-.6px;margin:14px 0 6px}
        h1 span{color:var(--blue)}
        .lead{margin:0 0 22px;font-size:13.5px;color:var(--ink-500)}

        .alert{display:flex;align-items:flex-start;gap:9px;margin-bottom:16px;padding:11px 14px;border-radius:12px;font-size:13px;font-weight:600}
        .alert.error{background:#fff1f2;border:1px solid #fecdd3;color:#be123c}
        .alert.ok{background:#ecfdf5;border:1px solid #a7f3d0;color:#047857}

        label{display:block;margin:0 0 7px;font-size:12.5px;font-weight:700;color:var(--ink-700)}
        .field{position:relative;margin-bottom:16px}
        .field > i.ico{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--ink-400);font-size:13px;pointer-events:none;transition:color .2s}
        .field:focus-within > i.ico{color:var(--blue)}
        .field input{width:100%;height:46px;padding:0 44px 0 40px;border-radius:12px;border:1.5px solid var(--line);background:#f8fbff;color:var(--ink-900);font:500 14px 'Inter',sans-serif;outline:none;transition:.2s}
        .field input:focus{border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px rgba(29,78,216,.12)}
        .field.error input{border-color:#fda4af}
        .eye{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:34px;height:34px;border:0;background:transparent;border-radius:9px;color:var(--ink-400);cursor:pointer;transition:.2s}
        .eye:hover{background:var(--blue-50);color:var(--blue)}

        .row{display:flex;align-items:center;justify-content:space-between;margin:2px 0 20px}
        .check{display:inline-flex;align-items:center;gap:8px;margin:0;font-size:12.5px;font-weight:600;color:var(--ink-500);cursor:pointer}
        .check input{width:16px;height:16px;accent-color:var(--blue)}

        .btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;width:100%;height:48px;border:0;border-radius:12px;cursor:pointer;color:#fff;font:700 14px 'Inter',sans-serif;background:linear-gradient(135deg,var(--kyntus-1),var(--kyntus-2));box-shadow:0 10px 20px -10px var(--kyntus-1);transition:.25s}
        .btn:hover{transform:translateY(-2px);box-shadow:0 16px 26px -12px var(--kyntus-1)}
        .btn i{transition:transform .25s}
        .btn:hover i{transform:translateX(5px)}

        .footer{margin-top:26px;text-align:center;font-size:11.5px;color:var(--ink-400);font-family:'JetBrains Mono',monospace;letter-spacing:.6px}

        .rise{opacity:0;transform:translateY(14px);animation:rise .6s cubic-bezier(.22,1,.36,1) forwards;animation-delay:var(--d,0ms)}
        @keyframes rise{to{opacity:1;transform:none}}
        @media(max-width:480px){.card{padding:26px 22px 22px}h1{font-size:24px}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.rise{opacity:1;transform:none}}
    </style>
</head>
<body>
<div class="bg" aria-hidden="true"></div>

<div class="page">
    <div class="wrap">

        <a class="brand rise" href="{{ url('/') }}">
            <span class="brand-ico"><i class="fa-solid fa-chart-column"></i></span>
            <span>
                <div class="brand-name">Reporting</div>
                <div class="brand-sub">Dashboard</div>
            </span>
        </a>

        <section class="card rise" style="--d:80ms">
            <span class="kicker"><i class="fa-solid fa-lock"></i> Connexion</span>
            <h1>Bonjour, <span>bienvenue</span></h1>
            <p class="lead">Connectez-vous pour accéder aux exports.</p>

            @if($errors->any())
                <div class="alert error">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-top:2px"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if(session('status'))
                <div class="alert ok">
                    <i class="fa-solid fa-circle-check" style="margin-top:2px"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <label for="email">Adresse email</label>
                <div class="field {{ $errors->has('email') ? 'error' : '' }}">
                    <i class="fa-regular fa-envelope ico"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="exemple@entreprise.com" autocomplete="username" required autofocus>
                </div>

                <label for="password">Mot de passe</label>
                <div class="field {{ $errors->has('password') ? 'error' : '' }}">
                    <i class="fa-solid fa-key ico"></i>
                    <input id="password" type="password" name="password" placeholder="Entrez votre mot de passe" autocomplete="current-password" required>
                    <button type="button" class="eye" id="toggle-pass" aria-label="Afficher le mot de passe"><i class="fa-regular fa-eye"></i></button>
                </div>

                <div class="row">
                    <label class="check"><input type="checkbox" name="remember" value="1"> Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn">Se connecter <i class="fa-solid fa-arrow-right"></i></button>
            </form>
        </section>

        <div class="footer">© {{ date('Y') }} · Reporting / Dashboard</div>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('toggle-pass');
        var inp = document.getElementById('password');
        btn.addEventListener('click', function () {
            var show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
            btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        });
    })();
</script>
</body>
</html>