@extends('layouts.app')

@section('title', 'Modifier un match')

@section('content')
    <style>
        .edit-form-container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 32px 28px;
            animation: fadeIn 0.7s cubic-bezier(.4,0,.2,1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .edit-form-container h1 {
            text-align: center;
            margin-bottom: 28px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .edit-form-group {
            margin-bottom: 22px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            position: relative;
        }
        .edit-form-group label {
            font-weight: 500;
            color: #333;
            margin-bottom: 2px;
        }
        .edit-form-group input,
        .edit-form-group select {
            padding: 10px 14px;
            border: 1.5px solid #bfc9d1;
            border-radius: 6px;
            font-size: 1rem;
            background: #f8fafc;
            transition: border-color 0.25s, box-shadow 0.25s;
            outline: none;
        }
        .edit-form-group input:focus,
        .edit-form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px #2563eb22;
            background: #fff;
        }
        .edit-form-group select {
            cursor: pointer;
        }
        .edit-form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
        .edit-form-actions button,
        .edit-form-actions a {
            padding: 10px 24px;
            border-radius: 6px;
            font-size: 1rem;
            border: none;
            text-decoration: none;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .edit-form-actions button {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px #2563eb22;
        }
        .edit-form-actions button:hover {
            background: #1d4ed8;
        }
        .edit-form-actions a {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        .edit-form-actions a:hover {
            background: #e5e7eb;
            color: #111827;
        }
    </style>

    <div class="edit-form-container">
        <h1>Modifier le match</h1>

        @include('components.alerts')

        <form action="{{ route('matches.update', $match->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="edit-form-group">
                <label for="equipe1_id">Équipe 1</label>
                <select name="equipe1_id" id="equipe1_id" required>
                    @foreach ($equipes as $equipe)
                        <option value="{{ $equipe->id }}" {{ $match->equipe1_id == $equipe->id ? 'selected' : '' }}>
                            {{ $equipe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="edit-form-group">
                <label for="equipe2_id">Équipe 2</label>
                <select name="equipe2_id" id="equipe2_id" required>
                    @foreach ($equipes as $equipe)
                        <option value="{{ $equipe->id }}" {{ $match->equipe2_id == $equipe->id ? 'selected' : '' }}>
                            {{ $equipe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="edit-form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" value="{{ old('date', $match->date->format('Y-m-d')) }}" required>
            </div>

            <div class="edit-form-group">
                <label for="heure">Heure</label>
                <input type="time" name="heure" id="heure" value="{{ old('heure', $match->heure) }}" required>
            </div>

            <div class="edit-form-group">
                <label for="stade">Stade</label>
                <input type="text" name="stade" id="stade" value="{{ old('stade', $match->stade) }}" required>
            </div>

            <div class="edit-form-actions">
                <button type="submit">Modifier</button>
                <a href="{{ route('matches.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
