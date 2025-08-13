@extends('layouts.app')

@section('title', 'Créer un joueur')

@section('content')
    <style>
        .form-container {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 32px 24px;
            animation: fadeInUp 0.7s cubic-bezier(.39,.575,.565,1.000);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .form-title {
            display: flex;
            align-items: center;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 32px;
            gap: 12px;
            justify-content: center;
            letter-spacing: 1px;
            animation: fadeIn 0.8s;
        }
        @keyframes fadeIn {
            from { opacity: 0;}
            to { opacity: 1;}
        }
        .form-group {
            margin-bottom: 22px;
            display: flex;
            flex-direction: column;
            animation: fadeInUp 0.7s cubic-bezier(.39,.575,.565,1.000);
        }
        label {
            font-weight: 600;
            margin-bottom: 7px;
            color: #222;
        }
        input[type="text"], input[type="number"], select, input[type="file"] {
            padding: 10px 12px;
            border: 1.5px solid #d1d5db;
            border-radius: 7px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        input:focus, select:focus {
            border-color: #2563eb;
            outline: none;
        }
        .error-message {
            color: #e11d48;
            font-size: 0.95em;
            margin-top: 4px;
            animation: shake 0.3s;
        }
        @keyframes shake {
            10%, 90% { transform: translateX(-2px);}
            20%, 80% { transform: translateX(4px);}
            30%, 50%, 70% { transform: translateX(-8px);}
            40%, 60% { transform: translateX(8px);}
        }
        .btn-primary {
            width: 100%;
            background: linear-gradient(90deg, #2563eb 0%, #22d3ee 100%);
            color: #fff;
            font-weight: 700;
            padding: 13px 0;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            box-shadow: 0 2px 8px rgba(34,211,238,0.08);
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #22d3ee 0%, #2563eb 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .btn-secondary {
            width: 100%;
            background: #f3f4f6;
            color: #374151;
            font-weight: 600;
            padding: 12px 0;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .btn-secondary:hover {
            background: #e5e7eb;
            color: #111827;
        }
        @media (max-width: 600px) {
            .form-container {
                padding: 18px 6px;
            }
            .form-title {
                font-size: 1.3rem;
            }
        }
    </style>

    <div class="form-container">
        <div class="form-title">
            <span style="font-size:1.6em;">➕</span>
            <span>Créer un joueur</span>
        </div>

        @include('components.alerts')

        <form action="{{ route('joueurs.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
            @csrf

            <div class="form-group">
                <label for="nom">Nom du joueur</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom') }}" placeholder="Entrez le nom">
                @error('nom')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="prenom">Prénom du joueur</label>
                <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" placeholder="Entrez le prénom">
                @error('prenom')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="age">Âge</label>
                <input type="number" id="age" name="age" value="{{ old('age') }}" min="1" max="99" placeholder="Ex: 24">
                @error('age')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="poids">Poids (kg)</label>
                <input type="number" id="poids" name="poids" value="{{ old('poids') }}" min="1" max="200" placeholder="Ex: 75">
                @error('poids')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="taille">Taille (cm)</label>
                <input type="number" id="taille" name="taille" value="{{ old('taille') }}" min="50" max="250" placeholder="Ex: 180">
                @error('taille')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="vitesse">Vitesse (km/h)</label>
                <input type="number" id="vitesse" name="vitesse" value="{{ old('vitesse') }}" min="1" max="50" placeholder="Ex: 28">
                @error('vitesse')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Photo du joueur</label>
                <input type="file" id="image" name="image" accept="image/*">
                @error('image')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="equipe_id">Équipe</label>
                <select id="equipe_id" name="equipe_id">
                    <option value="">Sélectionner une équipe</option>
                    @foreach ($equipes as $equipe)
                        <option value="{{ $equipe->id }}" {{ old('equipe_id') == $equipe->id ? 'selected' : '' }}>
                            {{ $equipe->nom }}
                        </option>
                    @endforeach
                </select>
                @error('equipe_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-primary">Ajouter le joueur</button>
            <a href="{{ route('joueurs.index') }}">
                <button type="button" class="btn-secondary">Annuler</button>
            </a>
        </form>
    </div>
@endsection
