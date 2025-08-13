<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.8s ease-in-out; }
        .card-hover:hover {
            transform: translateY(-5px) scale(1.02);
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Barre latérale -->
    <aside class="w-64 bg-gradient-to-b from-blue-800 to-blue-600 text-white flex flex-col p-5 shadow-lg">
        <h2 class="text-2xl font-bold mb-8 fade-in">⚽ Admin Dashboard</h2>
        <nav class="space-y-4">
            <a href="{{ route('dashboard') }}" class="block py-2 px-4 rounded-lg hover:bg-blue-500 transition">🏠 Accueil</a>
            <a href="{{ route('equipes.index') }}" class="block py-2 px-4 rounded-lg hover:bg-blue-500 transition">⚽ Équipes</a>
            <a href="{{ route('joueurs.index') }}" class="block py-2 px-4 rounded-lg hover:bg-blue-500 transition">👥 Joueurs</a>
            <a href="{{ route('matches.index') }}" class="block py-2 px-4 rounded-lg hover:bg-blue-500 transition">🏆 Matchs</a>
            <a href="{{ route('buts.index') }}" class="block py-2 px-4 rounded-lg hover:bg-blue-500 transition">🥅 Buts</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left py-2 px-4 rounded-lg hover:bg-red-500 mt-8">🚪 Déconnexion</button>
            </form>
        </nav>
    </aside>

    <!-- Contenu principal -->
    <main class="flex-1 p-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8 fade-in">
            <h1 class="text-3xl font-bold text-gray-700">Bienvenue, {{ Auth::user()->name }} 👋</h1>
            <a href="{{ route('joueurs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Ajouter un joueur</a>
        </header>

        <!-- Cartes statistiques -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 fade-in">
            <div class="bg-white p-6 rounded-lg shadow-lg card-hover">
                <h3 class="text-lg font-semibold text-gray-700">Total Joueurs</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalJoueurs }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg card-hover">
                <h3 class="text-lg font-semibold text-gray-700">Matchs Joués</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalMatches }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg card-hover">
                <h3 class="text-lg font-semibold text-gray-700">Équipes</h3>
                <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $totalEquipes }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg card-hover">
                <h3 class="text-lg font-semibold text-gray-700">Buts Marqués</h3>
                <p class="text-3xl font-bold text-red-600 mt-2">{{ $totalButs }}</p>
            </div>
        </section>

        <!-- Tableau -->
        <section class="mt-10 bg-white p-6 rounded-lg shadow-lg fade-in">
            <h2 class="text-xl font-bold mb-4 text-gray-700">Derniers Matchs</h2>
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Équipe 1</th>
                        <th class="px-4 py-2">Équipe 2</th>
                        <th class="px-4 py-2">Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($derniersMatches as $matche)
                    <tr class="hover:bg-gray-100 transition">
                        <td class="border px-4 py-2">{{ $matche->date->format('d/m/Y') }}</td>
                        <td class="border px-4 py-2">{{ $matche->equipe1->nom }}</td>
                        <td class="border px-4 py-2">{{ $matche->equipe2->nom }}</td>
                        <td class="border px-4 py-2">{{ $matche->score_equipe1 }} - {{ $matche->score_equipe2 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
