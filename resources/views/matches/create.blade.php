@extends('layouts.app')

@section('title', 'Créer un match')

@section('content')
    <style>
        .form-container {
            max-width: 430px;
            margin: 40px auto;
            padding: 32px 28px 24px 28px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.07);
        }
        .form-container h1 {
            text-align: center;
            margin-bottom: 28px;
            font-size: 2rem;
            color: #222;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }
        select, input[type="date"], input[type="time"], input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
            background: #f9fafb;
            transition: border-color 0.2s;
        }
        select:focus, input:focus {
            border-color: #2563eb;
            outline: none;
            background: #fff;
        }
        .btn-primary {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        .btn-secondary {
            display: block;
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            background: #e5e7eb;
            color: #374151;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            text-align: center;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-secondary:hover {
            background: #d1d5db;
        }
        .error-message {
            color: #dc2626;
            font-size: 0.97rem;
            margin-top: 4px;
            margin-bottom: -12px;
        }
        @media (max-width: 600px) {
            .form-container {
                padding: 18px 8px 16px 8px;
            }
        }
    </style>

    <div class="form-container">
        <h1>Créer un match</h1>

        @include('components.alerts')

        <form action="{{ route('matches.store') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="equipe1_id">Équipe 1</label>
                <select name="equipe1_id" id="equipe1_id" @error('equipe1_id') style="border-color:#dc2626" @enderror>
                    <option value="">Sélectionner une équipe</option>
                    @foreach ($equipes as $equipe)
                        <option value="{{ $equipe->id }}" {{ old('equipe1_id') == $equipe->id ? 'selected' : '' }}>
                            {{ $equipe->nom }}
                        </option>
                    @endforeach
                </select>
                @error('equipe1_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="equipe2_id">Équipe 2</label>
                <select name="equipe2_id" id="equipe2_id" @error('equipe2_id') style="border-color:#dc2626" @enderror>
                    <option value="">Sélectionner une équipe</option>
                    @foreach ($equipes as $equipe)
                        <option value="{{ $equipe->id }}" {{ old('equipe2_id') == $equipe->id ? 'selected' : '' }}>
                            {{ $equipe->nom }}
                        </option>
                    @endforeach
                </select>
                @error('equipe2_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" value="{{ old('date') }}" @error('date') style="border-color:#dc2626" @enderror>
                @error('date')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="heure">Heure</label>
                <input type="time" name="heure" id="heure" value="{{ old('heure') }}" @error('heure') style="border-color:#dc2626" @enderror>
                @error('heure')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stade">Stade</label>
                <input type="text" name="stade" id="stade" value="{{ old('stade') }}" placeholder="Nom du stade" @error('stade') style="border-color:#dc2626" @enderror>
                @error('stade')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-primary">Créer</button>
        </form>
        <a href="{{ route('matches.index') }}" class="btn-secondary">Annuler</a>
    </div>
@endsection