@extends('layouts.app')

@section('title', 'Liste des matchs')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f7f9fb;
    }
    .matches-container {
        max-width: 950px;
        margin: 30px auto;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        padding: 32px 36px 24px 36px;
        animation: fadeIn 0.8s;
    }
    .matches-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #e3e7ed;
        padding-bottom: 14px;
        margin-bottom: 24px;
    }
    .matches-header h1 {
        font-size: 2.1rem;
        font-weight: 700;
        color: #1a2233;
        margin: 0;
        letter-spacing: 1px;
    }
    .search-form {
        display: flex;
        gap: 10px;
        margin-bottom: 18px;
        align-items: center;
    }
    .search-form input[type="text"] {
        padding: 8px 14px;
        border: 1px solid #cfd8dc;
        border-radius: 6px;
        font-size: 1rem;
        transition: border 0.2s;
    }
    .search-form input[type="text"]:focus {
        border: 1.5px solid #1976d2;
        outline: none;
    }
    .search-form button, .search-form a {
        background: #1976d2;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 1rem;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s;
    }
    .search-form button:hover, .search-form a:hover {
        background: #125ea7;
    }
    table.matches-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #f9fafc;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        animation: slideIn 0.7s;
    }
    table.matches-table th, table.matches-table td {
        padding: 13px 14px;
        text-align: center;
    }
    table.matches-table th {
        background: #e3e7ed;
        color: #1a2233;
        font-weight: 600;
        font-size: 1.05rem;
        border-bottom: 2px solid #d1d9e6;
    }
    table.matches-table tr {
        transition: background 0.2s;
    }
    table.matches-table tbody tr:nth-child(even) {
        background: #f1f5fa;
    }
    table.matches-table tbody tr:hover {
        background: #e3f2fd;
    }
    table.matches-table td {
        font-size: 1rem;
        color: #26334d;
        border-bottom: 1px solid #e3e7ed;
    }
    .action-links {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }
    .action-links a, .action-links button {
        background: #fff;
        color: #1976d2;
        border: 1px solid #1976d2;
        padding: 5px 12px;
        border-radius: 5px;
        font-size: 0.98rem;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .action-links a:hover, .action-links button:hover {
        background: #1976d2;
        color: #fff;
    }
    .bottom-links {
        display: flex;
        gap: 18px;
        margin-top: 22px;
        justify-content: flex-end;
    }
    .bottom-links a {
        background: #43a047;
        color: #fff;
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.2s;
    }
    .bottom-links a:hover {
        background: #2e7031;
    }
    /* Pagination styling */
    .pagination {
        margin-top: 18px;
        display: flex;
        justify-content: center;
    }
    .pagination .page-link {
        color: #1976d2;
        border: none;
        background: none;
        margin: 0 3px;
        font-size: 1.05rem;
        transition: color 0.2s;
    }
    .pagination .active .page-link, .pagination .page-link:hover {
        color: #fff;
        background: #1976d2;
        border-radius: 5px;
    }
    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px);}
        to { opacity: 1; transform: translateY(0);}
    }
    @keyframes slideIn {
        from { opacity: 0; transform: scale(0.97);}
        to { opacity: 1; transform: scale(1);}
    }
</style>

<div class="matches-container">
    <div class="matches-header">
        <h1>Liste des matchs</h1>
    </div>

    @include('components.alerts')

    <form class="search-form" action="{{ route('matches.index') }}" method="GET">
        <input type="text" name="search" placeholder="Rechercher un match" value="{{ request('search') }}">
        <button type="submit">Rechercher</button>
        <a href="{{ route('matches.index') }}">Réinitialiser</a>
    </form>

    <table class="matches-table">
        <thead>
            <tr>
                <th>Équipe 1</th>
                <th>Équipe 2</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Stade</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matches as $match)
                <tr>
                    <td>{{ $match->equipe1->nom }}</td>
                    <td>{{ $match->equipe2->nom }}</td>
                    <td>{{ $match->date->format('d/m/Y') }}</td>
                    <td>{{ $match->heure }}</td>
                    <td>{{ $match->stade }}</td>
                    <td>
                        <div class="action-links">
                            <a href="{{ route('matches.edit', $match->id) }}">Modifier</a>
                            <form action="{{ route('matches.destroy', $match->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Supprimer ce match ?')">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="bottom-links">
        <a href="{{ route('matches.create') }}">Créer un match</a>
        <a href="{{ route('equipes.index') }}">Voir les équipes</a>
        <a href="{{ route('joueurs.index') }}">Voir les joueurs</a>
    </div>

    <div class="pagination">
        {{ $matches->links() }}
    </div>
</div>
@endsection

@section('actions')
@endsection