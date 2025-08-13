@extends('layouts.app')
@section('title', 'Modifier un but')

@section('content')
    <style>
        .edit-goal-container {
            max-width: 500px;
            margin: 2rem auto;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 2rem 2.5rem;
            animation: fadeIn 0.7s;
        }
        .edit-goal-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }
        .edit-goal-form label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: block;
        }
        .edit-goal-form select,
        .edit-goal-form input[type="number"] {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            margin-bottom: 1.2rem;
            background: #f9fafb;
            transition: border-color 0.2s;
        }
        .edit-goal-form select:focus,
        .edit-goal-form input:focus {
            border-color: #2563eb;
            outline: none;
        }
        .edit-goal-form .form-group {
            margin-bottom: 1.2rem;
        }
        .edit-goal-form .error-message {
            color: #dc2626;
            background: #fee2e2;
            border-radius: 0.3rem;
            padding: 0.3rem 0.7rem;
            margin-top: -0.8rem;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            animation: shake 0.3s;
        }
        .edit-goal-form .success-message {
            color: #16a34a;
            background: #bbf7d0;
            border-radius: 0.3rem;
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 600;
            animation: fadeIn 0.5s;
        }
        .edit-goal-form .actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 1.5rem;
        }
        .edit-goal-form button[type="submit"] {
            background: linear-gradient(90deg, #2563eb 0%, #60a5fa 100%);
            color: #fff;
            font-weight: 700;
            border: none;
            border-radius: 0.5rem;
            padding: 0.8rem 2.2rem;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 2px 8px rgba(37,99,235,0.08);
            transition: background 0.2s, transform 0.15s;
        }
        .edit-goal-form button[type="submit"]:hover {
            background: linear-gradient(90deg, #1d4ed8 0%, #3b82f6 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .edit-goal-form a.cancel-link {
            color: #64748b;
            background: #f1f5f9;
            border-radius: 0.5rem;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s, color 0.2s;
        }
        .edit-goal-form a.cancel-link:hover {
            background: #e0e7ef;
            color: #1e293b;
        }
        @media (max-width: 600px) {
            .edit-goal-container {
                padding: 1rem 0.5rem;
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes shake {
            10%, 90% { transform: translateX(-2px);}
            20%, 80% { transform: translateX(4px);}
            30%, 50%, 70% { transform: translateX(-8px);}
            40%, 60% { transform: translateX(8px);}
        }
    </style>

    <div class="edit-goal-container">
        <div class="edit-goal-title">Modifier un but</div>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @include('components.alerts')

        <form class="edit-goal-form" action="{{ route('buts.update', $but->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="joueur_id">Joueur</label>
                <select name="joueur_id" id="joueur_id" required>
                    @foreach ($joueurs as $joueur)
                        <option value="{{ $joueur->id }}" {{ $but->joueur_id == $joueur->id ? 'selected' : '' }}>
                            {{ $joueur->nom }}
                        </option>
                    @endforeach
                </select>
                @error('joueur_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="equipe_id">Équipe</label>
                <select name="equipe_id" id="equipe_id" required>
                    @foreach ($equipes as $equipe)
                        <option value="{{ $equipe->id }}" {{ $but->equipe_id == $equipe->id ? 'selected' : '' }}>
                            {{ $equipe->nom }}
                        </option>
                    @endforeach
                </select>
                @error('equipe_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="match_id">Match</label>
                <select name="match_id" id="match_id" required>
                    @foreach ($matches as $match)
                        <option value="{{ $match->id }}" {{ $but->match_id == $match->id ? 'selected' : '' }}>
                            {{ $match->equipe1->nom }} vs {{ $match->equipe2->nom }} ({{ $match->date }})
                        </option>
                    @endforeach
                </select>
                @error('match_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="minute">Minute du but</label>
                <input type="number" name="minute" id="minute" value="{{ old('minute', $but->minute) }}" required min="0">
                @error('minute')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="seconde">Seconde du but</label>
                <input type="number" name="seconde" id="seconde" value="{{ old('seconde', $but->seconde) }}" required min="0" max="59">
                @error('seconde')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" style="height:1.2em;width:1.2em;vertical-align:middle;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Enregistrer
                </button>
                <a href="{{ route('buts.index') }}" class="cancel-link">Annuler</a>
            </div>
        </form>
    </div>
@endsection

@section('actions')
    <a href="{{ route('buts.index') }}">Retour à la liste des buts</a>
    <a href="{{ route('buts.create') }}">Créer un nouveau but</a>
@endsection