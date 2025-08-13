@extends('layouts.app')

@section('title', 'Détails du but')

@section('content')
    <style>
        .goal-container {
            max-width: 500px;
            margin: 2rem auto;
            background: #fff;
            border-radius: 1.2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 2rem 1.5rem 2.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            animation: fadeIn 0.7s;
        }
        .goal-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
            letter-spacing: 1px;
        }
        .goal-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
            transition: transform 0.3s;
        }
        .goal-img:hover {
            transform: scale(1.07) rotate(-2deg);
        }
        .goal-details {
            width: 100%;
            margin-bottom: 2rem;
        }
        .goal-details li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.7rem 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 1.08rem;
        }
        .goal-details li:last-child {
            border-bottom: none;
        }
        .goal-label {
            color: #555;
            font-weight: 500;
        }
        .goal-value {
            color: #222;
            font-weight: 600;
        }
        .goal-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .goal-btn {
            padding: 0.6rem 1.3rem;
            border: none;
            border-radius: 0.7rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            outline: none;
        }
        .goal-btn-back {
            background: #f3f4f6;
            color: #333;
        }
        .goal-btn-back:hover {
            background: #e5e7eb;
            transform: translateY(-2px) scale(1.03);
        }
        .goal-btn-edit {
            background: #2563eb;
            color: #fff;
        }
        .goal-btn-edit:hover {
            background: #1d4ed8;
            transform: translateY(-2px) scale(1.03);
        }
        .goal-btn-delete {
            background: #ef4444;
            color: #fff;
        }
        .goal-btn-delete:hover {
            background: #dc2626;
            transform: translateY(-2px) scale(1.03);
        }
        @media (max-width: 600px) {
            .goal-container {
                padding: 1rem 0.5rem 1.5rem 0.5rem;
            }
            .goal-title {
                font-size: 1.3rem;
            }
            .goal-img {
                width: 80px;
                height: 80px;
            }
            .goal-details li {
                font-size: 0.98rem;
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
    </style>

    @include('components.alerts')

    <div class="goal-container">
        <div class="goal-title">Détails du but</div>
        {{-- Illustration centrale (remplacez l'URL par celle du joueur ou une image par défaut) --}}
        <img src="{{ $but->joueur->photo ?? asset('images/football_goal.png') }}" alt="Joueur" class="goal-img">

        <ul class="goal-details">
            <li>
                <span class="goal-label">Joueur :</span>
                <span class="goal-value">{{ $but->joueur->nom }}</span>
            </li>
            <li>
                <span class="goal-label">Équipe :</span>
                <span class="goal-value">{{ $but->equipe->nom }}</span>
            </li>
            <li>
                <span class="goal-label">Match :</span>
                <span class="goal-value">{{ $but->match->equipe1->nom }} vs {{ $but->match->equipe2->nom }} ({{ $but->match->date }})</span>
            </li>
            <li>
                <span class="goal-label">Minute du but :</span>
                <span class="goal-value">{{ $but->minute }}</span>
            </li>
            <li>
                <span class="goal-label">Seconde du but :</span>
                <span class="goal-value">{{ $but->seconde }}</span>
            </li>
        </ul>

        <div class="goal-actions">
            <a href="{{ route('buts.index') }}" class="goal-btn goal-btn-back">⬅️ Retour</a>
            <a href="{{ route('buts.edit', $but->id) }}" class="goal-btn goal-btn-edit">✏️ Modifier</a>
            <form action="{{ route('buts.destroy', $but->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="goal-btn goal-btn-delete" onclick="return confirm('Supprimer ce but ?')">🗑️ Supprimer</button>
            </form>
        </div>
    </div>
@endsection