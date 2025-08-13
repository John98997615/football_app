@extends('layouts.app')

@section('title', '➕ Ajouter un joueur')

@section('content')
<style>
    .form-container {
        max-width: 450px;
        margin: 40px auto;
        background: #fff;
        padding: 32px 28px 24px 28px;
        border-radius: 14px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        animation: fadeIn 0.7s;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px);}
        to { opacity: 1; transform: translateY(0);}
    }
    .form-title {
        display: flex;
        align-items: center;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 28px;
        gap: 10px;
        justify-content: center;
    }
    .form-group {
        margin-bottom: 18px;
        display: flex;
        flex-direction: column;
    }
    label {
        font-weight: 500;
        margin-bottom: 6px;
    }
    input[type="text"], input[type="number"], select, input[type="file"] {
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1rem;
        transition: border 0.2s;
    }
    input[type="text"]:focus, input[type="number"]:focus, select:focus {
        border-color: #2563eb;
        outline: none;
    }
    .error-message {
        color: #dc2626;
        font-size: 0.95em;
        margin-top: 3px;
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
        border: none;
        padding: 13px 0;
        border-radius: 7px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
        margin-bottom: 10px;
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
        border: none;
        padding: 11px 0;
        border-radius: 7px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    .btn-secondary:hover {
        background: #e5e7eb;
    }
    @media (max-width: 600px) {
        .form-container {
            padding: 18px 6vw 16px 6vw;
        }
        .form-title {
            font-size: 1.3rem;
        }
    }
</style>

<div class="form-container">
    <div class="form-title">
        <span>➕</span>
        <span>Ajouter un joueur</span>
    </div>

    <form action="{{ route('joueurs.update', $joueur->id) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
        @method('PUT')
        @include('components.alerts')
        <div class="form-group">
            <label for="nom">Nom du joueur</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $joueur->nom) }}">
            @error('nom')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="prenom">Prénom du joueur</label>
            <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $joueur->prenom) }}">
            @error('prenom')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="age">Âge</label>
            <input type="number" name="age" id="age" value="{{ old('age', $joueur->age) }}">
            @error('age')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="poids">Poids (kg)</label>
            <input type="number" name="poids" id="poids" value="{{ old('poids', $joueur->poids) }}">
            @error('poids')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="taille">Taille (cm)</label>
            <input type="number" name="taille" id="taille" value="{{ old('taille', $joueur->taille) }}">
            @error('taille')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="vitesse">Vitesse (km/h)</label>
            <input type="number" name="vitesse" id="vitesse" value="{{ old('vitesse', $joueur->vitesse) }}">
            @error('vitesse')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Photo du joueur</label>
            <input type="file" name="image" id="image" accept="image/*" value="{{ old('image', $joueur->image) }}">
            @error('image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="equipe_id">Équipe</label>
            <select name="equipe_id" id="equipe_id">
                <option value="">-- Sélectionner une équipe --</option>
                @foreach ($equipes as $equipe)
                    <option value="{{ $equipe->id }}" {{ old('equipe_id', $joueur->equipe_id) == $equipe->id ? 'selected' : '' }}>
                        {{ $equipe->nom }}
                    </option>
                @endforeach
            </select>
            @error('equipe_id')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-primary">Mettre à jour le joueur</button>
        <a href="{{ route('joueurs.index') }}" class="btn-secondary">Annuler</a>
    </form>
</div>
@endsection