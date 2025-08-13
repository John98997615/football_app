<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Application Football - @yield('title')</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
        }
        
        .navbar {
            margin-bottom: 30px;
        }
        .navbar .nav-link, .navbar .navbar-brand {
            color: #0d6efd !important;
            margin-right: 18px;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: color 0.2s;
        }
        .navbar .nav-link:last-child {
            margin-right: 0;
        }
        .navbar .nav-link::after, .navbar .navbar-brand::after {
            content: '';
            display: block;
            width: 0;
            height: 2px;
            background: #0d6efd;
            transition: width 0.3s;
            position: absolute;
            left: 0;
            bottom: -4px;
        }
        .navbar .nav-link:hover, .navbar .navbar-brand:hover {
            color: #084298 !important;
            background-color: #e7f1ff;
            border-radius: 4px;
        }
        .navbar .nav-link:hover::after, .navbar .navbar-brand:hover::after {
            width: 100%;
        }
        .flash-message {
            margin: 20px auto;
            max-width: 600px;
            animation: fadeInDown 0.7s;
        }
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        main {
            min-height: 60vh;
            padding: 30px 0;
            animation: fadeIn 0.8s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        footer {
            background: #0d6efd;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            margin-top: 40px;
            letter-spacing: 1px;
            animation: fadeIn 1.2s;
        }
    </style>
</head>
<body>

    {{-- Barre de navigation stylisée --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm px-4">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Accueil</a>
        <div class="navbar-nav flex-row flex-wrap">
            <a class="nav-link" href="{{ route('equipes.index') }}">Équipes</a>
            <a class="nav-link" href="{{ route('joueurs.index') }}">Joueurs</a>
            <a class="nav-link" href="{{ route('matches.index') }}">Matches</a>
            <a class="nav-link" href="{{ route('buts.index') }}">Buts</a>
        </div>
        <div class="ms-auto">
            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
        </div>
    </nav>

    {{-- Messages flash --}}
    @if (session('success'))
        <div class="alert alert-success flash-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger flash-message">
            {{ session('error') }}
        </div>
    @endif

    {{-- Contenu dynamique --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    <footer>
        <p>&copy; {{ date('Y') }} Mon Application Football</p>
    </footer>
    <!-- Bootstrap JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
