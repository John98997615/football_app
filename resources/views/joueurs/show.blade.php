@extends('layouts.app')
@section('title', $joueur->nom . ' ' . $joueur->prenom)

@section('content')
<style>
    .player-container {
        max-width: 500px;
        margin: 30px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        padding: 2rem 1.5rem;
    }
    .player-photo {
        display: flex;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
    .player-photo img {
        border-radius: 50%;
        border: 4px solid #e0e0e0;
        width: 160px;
        height: 160px;
        object-fit: cover;
        background: #fafafa;
    }
    .player-title {
        text-align: center;
        font-size: 2.2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    .player-section {
        margin-bottom: 1.5rem;
        padding: 1rem;
        border-radius: 10px;
        background: #f7f9fa;
    }
    .section-title {
        font-weight: 600;
        margin-bottom: 0.7rem;
        color: #1976d2;
        font-size: 1.1rem;
    }
    .player-info-list, .player-stats-list {
        display: flex;
        flex-wrap: wrap;
        gap: 1.2rem;
        align-items: center;
    }
    .player-info-item {
        flex: 1 1 40%;
        font-size: 1.05rem;
    }
    .player-stats-list {
        justify-content: space-between;
    }
    .stat-block {
        flex: 1 1 25%;
        background: #e3f2fd;
        border-radius: 8px;
        text-align: center;
        padding: 0.7rem 0.3rem;
        margin: 0 0.2rem;
        min-width: 70px;
    }
    .stat-block .icon {
        font-size: 1.5rem;
        display: block;
        margin-bottom: 0.2rem;
    }
    .stat-goal { color: #43a047; }
    .stat-assist { color: #fbc02d; }
    .stat-match { color: #1976d2; }
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
    .btn-custom {
        padding: 0.6rem 1.4rem;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-edit { background: #1976d2; color: #fff; }
    .btn-edit:hover { background: #1565c0; }
    .btn-delete { background: #e53935; color: #fff; }
    .btn-delete:hover { background: #b71c1c; }
    .btn-back { background: #bdbdbd; color: #222; }
    .btn-back:hover { background: #757575; color: #fff; }
    @media (max-width: 600px) {
        .player-container { padding: 1rem 0.3rem; }
        .player-info-list, .player-stats-list { flex-direction: column; gap: 0.7rem; }
        .stat-block { margin: 0.2rem 0; }
    }
</style>

<div class="player-container">
    <div class="player-photo">
        @if ($joueur->image)
            <img src="{{ asset('storage/' . $joueur->image) }}" alt="{{ $joueur->nom }}">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode($joueur->nom . ' ' . $joueur->prenom) }}&background=1976d2&color=fff&size=160" alt="Avatar">
        @endif
    </div>
    <div class="player-title">
        {{ $joueur->nom }} {{ $joueur->prenom }}
    </div>

    <div class="player-section">
        <div class="section-title">Informations personnelles</div>
        <div class="player-info-list">
            <div class="player-info-item"><strong>Âge :</strong> {{ $joueur->age ?? '-' }} ans</div>
            <div class="player-info-item"><strong>Poste :</strong> {{ $joueur->poste ?? '-' }}</div>
            <div class="player-info-item"><strong>Numéro :</strong> {{ $joueur->numero ?? '-' }}</div>
            <div class="player-info-item"><strong>Équipe :</strong> {{ $joueur->equipe ? $joueur->equipe->nom : 'Aucune' }}</div>
        </div>
    </div>

    {{-- <div class="player-section">
        <div class="section-title">Statistiques</div>
        <div class="player-stats-list">
            <div class="stat-block">
                <span class="icon stat-goal">&#9917;</span>
                <div><strong>{{ $joueur->buts ?? 0 }}</strong></div>
                <div>Buts</div>
            </div>
            <div class="stat-block">
                <span class="icon stat-assist">&#129349;</span>
                <div><strong>{{ $joueur->passes ?? 0 }}</strong></div>
                <div>Passes</div>
            </div>
            <div class="stat-block">
                <span class="icon stat-match">&#9201;</span>
                <div><strong>{{ $joueur->matchs ?? 0 }}</strong></div>
                <div>Matchs</div>
            </div>
        </div>
    </div> --}}

    <div class="action-buttons">
        <a href="{{ route('joueurs.edit', $joueur) }}" class="btn-custom btn-edit">Modifier</a>
        <form action="{{ route('joueurs.destroy', $joueur) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-custom btn-delete" onclick="return confirm('Supprimer ce joueur ?')">Supprimer</button>
        </form>
        <a href="{{ route('joueurs.index') }}" class="btn-custom btn-back">Retour</a>
    </div>
</div>
@endsection