@extends('layouts.app')
@section('title', 'Liste des buts')

@section('content')
<style>
    .goals-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.5rem;
        margin: 2rem 0;
    }
    .goal-card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        padding: 1.5rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 1.2rem;
        transition: box-shadow 0.2s;
    }
    .goal-card:hover {
        box-shadow: 0 4px 24px rgba(0,0,0,0.13);
    }
    .goal-icon {
        font-size: 2.5rem;
        color: #fbbc05;
        flex-shrink: 0;
    }
    .goal-info {
        flex: 1;
    }
    .goal-player {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }
    .goal-team {
        display: inline-block;
        font-size: 0.98rem;
        font-weight: 500;
        padding: 0.2rem 0.7rem;
        border-radius: 0.7rem;
        margin-bottom: 0.2rem;
        color: #fff;
    }
    .goal-minute {
        font-size: 0.95rem;
        color: #666;
        margin-bottom: 0.2rem;
    }
    .goal-match {
        font-size: 0.93rem;
        color: #888;
    }
    .goal-actions {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        margin-left: 1rem;
    }
    .goal-actions a,
    .goal-actions button {
        background: #f5f5f5;
        border: none;
        border-radius: 0.5rem;
        padding: 0.4rem 0.8rem;
        font-size: 0.95rem;
        cursor: pointer;
        transition: background 0.15s;
        text-decoration: none;
        color: #333;
    }
    .goal-actions a:hover,
    .goal-actions button:hover {
        background: #e0e0e0;
    }
    @media (max-width: 600px) {
        .goals-container {
            grid-template-columns: 1fr;
        }
        .goal-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .goal-actions {
            flex-direction: row;
            margin-left: 0;
            margin-top: 0.8rem;
        }
    }
</style>

<h1 style="margin-bottom:1.5rem;">Liste des buts</h1>
@include('components.alerts')

<div class="goals-container">
    @foreach ($buts as $but)
        @php
            // Générer une couleur unique par équipe (exemple simple)
            $colors = ['#1976d2', '#43a047', '#e53935', '#8e24aa', '#fbc02d', '#00897b', '#6d4c41', '#c62828'];
            $teamId = $but->equipe->id ?? 0;
            $color = $colors[$teamId % count($colors)];
        @endphp
        <div class="goal-card">
            <span class="goal-icon" title="But">
                ⚽
            </span>
            <div class="goal-info">
                <div class="goal-player">{{ $but->joueur->nom }}</div>
                <div class="goal-team" style="background: {{ $color }}">
                    {{ $but->equipe->nom }}
                </div>
                <div class="goal-minute">
                    {{ $but->minute }}'{{ str_pad($but->seconde, 2, '0', STR_PAD_LEFT) }}
                </div>
                <div class="goal-match">
                    {{ $but->match->equipe1->nom }}
                    <span style="color:#bbb;">vs</span>
                    {{ $but->match->equipe2->nom }}
                </div>
            </div>
            <div class="goal-actions">
                <a href="{{ route('buts.edit', $but->id) }}">✏️ Modifier</a>
                <form action="{{ route('buts.destroy', $but->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">🗑️ Supprimer</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<div style="margin-top:2rem;">
    <a href="{{ route('buts.create') }}" style="
        display:inline-block;
        background:#1976d2;
        color:#fff;
        padding:0.7rem 1.3rem;
        border-radius:0.7rem;
        font-weight:600;
        text-decoration:none;
        box-shadow:0 2px 8px rgba(25,118,210,0.08);
        transition:background 0.15s;
    " onmouseover="this.style.background='#1565c0'" onmouseout="this.style.background='#1976d2'">
        ➕ Créer un nouveau but
    </a>
</div>
@endsection