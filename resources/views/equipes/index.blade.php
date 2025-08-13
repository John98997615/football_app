@extends('layouts.app')

@section('title', 'Liste des équipes')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .equipe-container {
            background: rgba(255,255,255,0.85);
            border-radius: 24px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 2rem 2.5rem;
            max-width: 600px;
            margin: 2rem auto;
            animation: fadeInDown 1s;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        h1 {
            color: #ff6f61;
            text-align: center;
            font-size: 2.5rem;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px #fff6;
        }
        .ajouter-btn {
            display: inline-block;
            background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
            color: #fff;
            padding: 0.7rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 16px #43cea288;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .ajouter-btn:hover {
            transform: scale(1.08);
            box-shadow: 0 8px 32px #185a9d55;
        }
        ul.equipe-list {
            list-style: none;
            padding: 0;
        }
        ul.equipe-list li {
            background: linear-gradient(90deg, #f7971e 0%, #ffd200 100%);
            margin-bottom: 1.2rem;
            padding: 1rem 1.2rem;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px #ffd20055;
            animation: popIn 0.7s;
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.9);}
            to { opacity: 1; transform: scale(1);}
        }
        .equipe-actions a, .equipe-actions button {
            margin-left: 0.7rem;
            border: none;
            background: none;
            color: #fff;
            font-weight: bold;
            padding: 0.4rem 0.9rem;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            text-decoration: none;
        }
        .equipe-actions a {
            background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
        }
        .equipe-actions a:hover {
            background: linear-gradient(90deg, #185a9d 0%, #43cea2 100%);
        }
        .equipe-actions .edit {
            background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
        }
        .equipe-actions .edit:hover {
            background: linear-gradient(90deg, #dd2476 0%, #ff512f 100%);
        }
        .equipe-actions .delete {
            background: linear-gradient(90deg, #e53935 0%, #e35d5b 100%);
        }
        .equipe-actions .delete:hover {
            background: linear-gradient(90deg, #e35d5b 0%, #e53935 100%);
        }
        .no-equipe {
            color: #e53935;
            text-align: center;
            font-size: 1.2rem;
            margin-top: 2rem;
        }
    </style>

    <div class="equipe-container">
        <h1>Liste des équipes</h1>
        <p style="text-align:center; color:#185a9d; font-size:1.1rem;">
            Voici la liste des équipes enregistrées dans l'application.
        </p>

        @include('components.alerts')

        <div style="text-align:right;">
            <a href="{{ route('equipes.create') }}" class="ajouter-btn">+ Ajouter une équipe</a>
        </div>

        @if($equipes->count())
            <ul class="equipe-list">
                @foreach ($equipes as $equipe)
                    <li>
                        <span style="font-weight:bold; color:#185a9d; font-size:1.1rem;">
                            {{ $equipe->nom }}
                        </span>
                        <span class="equipe-actions">
                            <a href="{{ route('equipes.show', $equipe->id) }}" >Voir</a>
                            <a href="{{ route('equipes.edit', $equipe->id) }}" class="edit">Modifier</a>
                            <form action="{{ route('equipes.destroy', $equipe->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete" onclick="return confirm('Supprimer cette équipe ?')">Supprimer</button>
                            </form>
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="no-equipe">Aucune équipe enregistrée.</p>
        @endif
    </div>
@endsection
