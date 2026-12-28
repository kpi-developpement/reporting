<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - Reporting Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --ink-900: #17233d;
            --ink-700: #344563;
            --ink-500: #718096;
            --blue: #315efb;
            --surface: rgba(255,255,255,.9);
            --border: rgba(148,163,184,.22);
            --shadow: 0 18px 50px rgba(30,55,100,.09);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, sans-serif;
            color: var(--ink-900);
            background:
                radial-gradient(circle at 10% 10%, rgba(49,94,251,.10), transparent 28%),
                radial-gradient(circle at 90% 15%, rgba(14,165,164,.10), transparent 25%),
                #f4f7fc;
        }

        .aurora-bg {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: -2;
        }

        .aurora-blob {
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            filter: blur(90px);
            opacity: .16;
        }

        .b1 { background: #315efb; top: -120px; left: -100px; }
        .b2 { background: #0ea5a4; top: 35%; right: -150px; }
        .b3 { background: #8b5cf6; bottom: -180px; left: 35%; }

        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            opacity: .22;
            background-image:
                linear-gradient(rgba(100,116,139,.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(100,116,139,.08) 1px, transparent 1px);
            background-size: 35px 35px;
        }

        /* PAGE */

        .page-container {
            max-width: 1450px;
            margin: 35px auto;
            padding: 0 4%;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 7px;
            font-size: 27px;
            font-weight: 800;
        }

        .page-heading p {
            margin: 0;
            color: var(--ink-500);
            font-size: 13px;
        }

        .heading-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 17px;
            color: white;
            font-size: 23px;
            background: linear-gradient(135deg,#315efb,#0ea5a4);
        }

        .content-grid {
            display: grid;
            grid-template-columns: 350px minmax(0,1fr);
            gap: 22px;
            align-items: start;
        }

        .card {
            background: var(--surface);
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 20px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(15px);
            overflow: hidden;
        }

        .card-header {
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
        }

        .card-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
        }

        .card-header p {
            margin: 6px 0 0;
            color: var(--ink-500);
            font-size: 11.5px;
        }

        .card-body { padding: 23px; }

        .form-group { margin-bottom: 17px; }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 700;
            color: var(--ink-700);
        }

        .form-control {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #e0e6ef;
            border-radius: 11px;
            outline: none;
            background: white;
            color: var(--ink-900);
            font-family: inherit;
            font-size: 12.5px;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(49,94,251,.10);
        }

        .permissions-box {
            padding: 15px;
            border: 1px solid #e5eaf2;
            border-radius: 13px;
            background: #f8faff;
            margin-bottom: 17px;
        }

        .permissions-title {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .permission-line {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 10px 0;
            font-size: 12px;
            color: var(--ink-700);
        }

        .permission-line input {
            accent-color: var(--blue);
            width: 15px;
            height: 15px;
        }

        .btn-primary {
            width: 100%;
            border: none;
            border-radius: 11px;
            padding: 13px;
            color: white;
            background: linear-gradient(135deg,#315efb,#2448d8);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover { transform: translateY(-2px); }

        .table-tools {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .search-box {
            position: relative;
            width: 270px;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 12px;
        }

        .search-box input {
            width: 100%;
            padding: 11px 12px 11px 35px;
            border: 1px solid #e0e6ef;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
        }

        .table-responsive { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        thead th {
            padding: 14px 12px;
            background: #f5f7fc;
            color: #718096;
            font-size: 10px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
        }

        tbody td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 11.5px;
            color: var(--ink-700);
            vertical-align: middle;
        }

        tbody tr:hover { background: #f8faff; }

        .user-name { font-weight: 800; color: var(--ink-900); }

        .role-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #edf2ff;
            color: #315efb;
            font-size: 10px;
            font-weight: 800;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .status-active { background: #e7f8ef; color: #16834a; }
        .status-inactive { background: #fff0f0; color: #dc3545; }

        .btn-action {
            border: 0;
            border-radius: 8px;
            padding: 8px 10px;
            cursor: pointer;
            font-size: 11px;
            transition: .2s;
        }

        .btn-toggle { background: #edf2ff; color: #315efb; }
        .btn-toggle:hover { background: #315efb; color: white; }

        .password-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .password-form input {
            width: 110px;
            padding: 8px;
            border: 1px solid #e0e6ef;
            border-radius: 8px;
            font-size: 11px;
        }

        .btn-password { background: #e9f8f7; color: #0e8884; }

        .empty-state {
            padding: 35px;
            text-align: center;
            color: var(--ink-500);
            font-size: 13px;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert-success {
            color: #176b42;
            background: #e7f8ef;
            border: 1px solid #c9eed9;
        }

        .alert-danger {
            color: #a52834;
            background: #fff0f0;
            border: 1px solid #f5d0d3;
        }

        .text-muted { color: var(--ink-500); font-size: 11px; }

        @media(max-width:1050px) {
            .content-grid { grid-template-columns: 1fr; }
        }

        @media(max-width:760px) {
            .navbar-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-right { justify-content: flex-start; width: 100%; }
            .page-heading h1 { font-size: 22px; }
            .table-tools { align-items: stretch; flex-direction: column; }
            .search-box { width: 100%; }
        }
    </style>
    @include('partials.favicon')
</head>

<body>


<div class="aurora-bg" aria-hidden="true">
    <div class="aurora-blob b1"></div>
    <div class="aurora-blob b2"></div>
    <div class="aurora-blob b3"></div>
</div>

<div class="grid-overlay" aria-hidden="true"></div>

{{-- NAVBAR COMMUNE --}}
@include('partials.topbar')

<main class="page-container">

    <div class="page-heading">
        <div>
            <h1>Gestion des utilisateurs</h1>
            <p>Gérez les comptes, les rôles et les autorisations d'accès.</p>
        </div>
        <div class="heading-icon">
            <i class="fa-solid fa-users-gear"></i>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul style="margin:8px 0 0;padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-grid">

        {{-- AJOUT UTILISATEUR --}}
        <section class="card">
            <div class="card-header">
                <h2>
                    <i class="fa-solid fa-user-plus" style="color:#315efb;margin-right:7px;"></i>
                    Ajouter un utilisateur
                </h2>
                <p>Créer un nouveau compte et définir ses autorisations.</p>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nom complet</label>
                        <input type="text" id="name" name="name"
                               class="form-control" value="{{ old('name') }}"
                               placeholder="Nom de l'utilisateur" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" id="email" name="email"
                               class="form-control" value="{{ old('email') }}"
                               placeholder="exemple@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password"
                               class="form-control" placeholder="Mot de passe"
                               minlength="10" required>
                    </div>

                    <div class="form-group">
                        <label for="role">Rôle</label>
                        <select name="role" id="role" class="form-control" required>
                            <option value="viewer">Utilisateur</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>

                    <div class="permissions-box">
                        <div class="permissions-title">
                            <i class="fa-solid fa-shield-halved"></i>
                            Autorisations des entreprises
                        </div>

                        <label class="permission-line">
                            <input type="checkbox" name="can_kyntus" value="1">
                            <i class="fa-solid fa-building"></i>
                            Accès Kyntus
                        </label>

                        <label class="permission-line">
                            <input type="checkbox" name="can_tesseo" value="1">
                            <i class="fa-solid fa-city"></i>
                            Accès Tesseo
                        </label>

                        <small class="text-muted">
                            L'administrateur possède automatiquement les deux accès.
                        </small>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Créer l'utilisateur
                    </button>
                </form>
            </div>
        </section>

        {{-- LISTE UTILISATEURS --}}
        <section class="card">
            <div class="card-header">
                <h2>
                    <i class="fa-solid fa-users" style="color:#315efb;margin-right:7px;"></i>
                    Liste des utilisateurs
                </h2>
                <p>Consultez et gérez les comptes existants.</p>
            </div>

            <div class="card-body">

                <div class="table-tools">
                    <div class="text-muted">
                        <i class="fa-solid fa-database"></i>
                        {{ $users->total() ?? $users->count() }} utilisateur(s)
                    </div>

                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="userSearch"
                               placeholder="Rechercher un utilisateur...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="usersTable">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Rôle</th>
                                <th>Entreprises</th>
                                <th>Statut</th>
                                <th>Modifier</th>
                                <th>Mot de passe</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="text-muted">{{ $user->email }}</div>
                                </td>

                                <td>
                                    <span class="role-badge">
                                        {{ $user->role === 'admin' ? 'Administrateur' : 'Utilisateur' }}
                                    </span>
                                </td>

                                <td>
                                    @if($user->role === 'admin')
                                        <span class="role-badge">Kyntus</span>
                                        <span class="role-badge">Tesseo</span>
                                    @else
                                        @if($user->can_kyntus)
                                            <span class="role-badge">Kyntus</span>
                                        @endif

                                        @if($user->can_tesseo)
                                            <span class="role-badge">Tesseo</span>
                                        @endif

                                        @if(!$user->can_kyntus && !$user->can_tesseo)
                                            <span class="text-muted">Aucun accès</span>
                                        @endif
                                    @endif
                                </td>

                                <td>
                                    @if($user->is_active)
                                        <span class="status-badge status-active">Actif</span>
                                    @else
                                        <span class="status-badge status-inactive">Inactif</span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.users.update', $user->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <select name="role" class="form-control"
                                                style="width:135px;margin-bottom:7px;">
                                            <option value="viewer"
                                                {{ $user->role !== 'admin' ? 'selected' : '' }}>
                                                Utilisateur
                                            </option>
                                            <option value="admin"
                                                {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                Administrateur
                                            </option>
                                        </select>

                                        <label class="permission-line">
                                            <input type="checkbox" name="can_kyntus" value="1"
                                                {{ $user->can_kyntus ? 'checked' : '' }}>
                                            Kyntus
                                        </label>

                                        <label class="permission-line">
                                            <input type="checkbox" name="can_tesseo" value="1"
                                                {{ $user->can_tesseo ? 'checked' : '' }}>
                                            Tesseo
                                        </label>

                                        <button type="submit" class="btn-action btn-toggle">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                            Enregistrer
                                        </button>
                                    </form>
                                </td>

                                <td>
                                    <form action="{{ route('admin.users.password', $user->id) }}"
                                          method="POST" class="password-form">
                                        @csrf
                                        @method('PUT')

                                        <input type="password" name="password"
                                               placeholder="Nouveau mot de passe"
                                               minlength="10" required>

                                        <button type="submit" class="btn-action btn-password"
                                                title="Modifier le mot de passe">
                                            <i class="fa-solid fa-key"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-users-slash"
                                           style="font-size:30px;margin-bottom:12px;display:block;"></i>
                                        Aucun utilisateur trouvé.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($users, 'links'))
                    <div style="margin-top:20px;">
                        {{ $users->links() }}
                    </div>
                @endif

            </div>
        </section>

    </div>
</main>

<script>
    document.getElementById('userSearch').addEventListener('input', function () {
        const search = this.value.toLowerCase();

        document.querySelectorAll('#usersTable tbody tr').forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(search) ? '' : 'none';
        });
    });
</script>

</body>
</html>