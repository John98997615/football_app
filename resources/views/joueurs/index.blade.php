@extends('layouts.app')
@section('title', 'Liste des joueurs')

@section('content')
<style>
    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }
    .btn-add {
        background: #2563eb;
        color: #fff;
        padding: 0.6em 1.2em;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.2s;
    }
    .btn-add:hover { background: #1d4ed8; }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        margin-bottom: 1.5rem;
    }
    table.modern-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .modern-table th, .modern-table td {
        padding: 0.8em 1em;
        text-align: left;
        vertical-align: middle;
    }
    .modern-table th {
        background: #2563eb;
        color: #fff;
        font-weight: 700;
        border-bottom: 2px solid #e5e7eb;
    }
    .modern-table tr:nth-child(even) {
        background: #f3f4f6;
    }
    .action-btn {
        display: inline-block;
        padding: 0.4em 0.9em;
        border-radius: 4px;
        color: #fff;
        font-size: 0.95em;
        margin-right: 0.3em;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-view { background: #2563eb; }
    .btn-view:hover { background: #1d4ed8; }
    .btn-edit { background: #f59e42; }
    .btn-edit:hover { background: #ea580c; }
    .btn-delete { background: #ef4444; }
    .btn-delete:hover { background: #b91c1c; }
    @media (max-width: 700px) {
        .header-flex { flex-direction: column; align-items: stretch; gap: 1em; }
        .modern-table th, .modern-table td { padding: 0.6em 0.5em; font-size: 0.97em; }
        .btn-add { width: 100%; }
    }
    /* Pagination styles */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.3em;
        margin-top: 1.5em;
        flex-wrap: wrap;
    }
    .pagination .page-link, .pagination .page-item span {
        padding: 0.5em 1em;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
        background: #f3f4f6;
        color: #2563eb;
        text-decoration: none;
        margin: 0 0.1em;
        transition: background 0.2s, color 0.2s;
    }
    .pagination .active span, .pagination .page-link.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }
    .pagination .disabled span, .pagination .page-link.disabled {
        color: #9ca3af;
        background: #e5e7eb;
        cursor: not-allowed;
    }
</style>

<div class="header-flex">
    <h1>Liste des joueurs</h1>
    <a href="{{ route('joueurs.create') }}" class="btn-add">Ajouter un joueur</a>
</div>

@include('components.alerts')

<div class="table-responsive">
    <table class="modern-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Poste</th>
                <th>Équipe</th>
                <th>Âge</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($joueurs as $joueur)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:0.7em;">
                            @if ($joueur->image)
                                <img src="{{ asset('storage/' . $joueur->image) }}" alt="{{ $joueur->nom }}" width="38" height="38" style="border-radius:50%;object-fit:cover;">
                            @endif
                            <span>{{ $joueur->nom }} {{ $joueur->prenom }}</span>
                        </div>
                    </td>
                    <td>{{ $joueur->poste ?? '-' }}</td>
                    <td>{{ $joueur->equipe ? $joueur->equipe->nom : 'Aucune équipe' }}</td>
                    <td>{{ $joueur->age }}</td>
                    <td>
                        <a href="{{ route('joueurs.show', $joueur) }}" class="action-btn btn-view">Voir</a>
                        <a href="{{ route('joueurs.edit', $joueur) }}" class="action-btn btn-edit">Modifier</a>
                        <form action="{{ route('joueurs.destroy', $joueur) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn btn-delete" onclick="return confirm('Supprimer ce joueur ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Aucun joueur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>
    {{ $joueurs->links() }}
</div>
@endsection