@extends('layouts.app')

@section('title', 'Modifier une équipe')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #232526 0%, #414345 100%);
        font-family: 'Segoe UI', 'Roboto', 'Arial', sans-serif;
        min-height: 100vh;
        margin: 0;
        color: #f5f5f5;
    }
    .edit-container {
        max-width: 480px;
        margin: 48px auto;
        background: rgba(34, 40, 49, 0.98);
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        padding: 40px 36px 32px 36px;
        animation: fadeInDown 1s cubic-bezier(.68,-0.55,.27,1.55);
    }
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-40px);}
        100% { opacity: 1; transform: translateY(0);}
    }
    .edit-container h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 28px;
        letter-spacing: 1px;
        color: #00adb5;
        text-align: center;
        animation: popIn 0.8s;
    }
    @keyframes popIn {
        0% { transform: scale(0.8); opacity: 0;}
        100% { transform: scale(1); opacity: 1;}
    }
    form label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
        color: #eeeeee;
        letter-spacing: 0.5px;
        transition: color 0.3s;
    }
    form input[type="text"] {
        width: 100%;
        padding: 11px 14px;
        border: none;
        border-radius: 8px;
        background: #393e46;
        color: #f5f5f5;
        font-size: 1rem;
        margin-bottom: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.09);
        transition: background 0.3s, box-shadow 0.3s;
        outline: none;
    }
    form input[type="text"]:focus {
        background: #222831;
        box-shadow: 0 0 0 2px #00adb5;
    }
    .form-group {
        margin-bottom: 22px;
        animation: fadeIn 0.7s;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateX(-20px);}
        to { opacity: 1; transform: translateX(0);}
    }
    .alert, .form-group div {
        color: #ff6363;
        font-size: 0.97rem;
        margin-top: 2px;
        animation: shake 0.4s;
    }
    @keyframes shake {
        10%, 90% { transform: translateX(-1px);}
        20%, 80% { transform: translateX(2px);}
        30%, 50%, 70% { transform: translateX(-4px);}
        40%, 60% { transform: translateX(4px);}
    }
    .edit-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 28px;
    }
    .edit-actions button {
        background: linear-gradient(90deg, #00adb5 0%, #00c6fb 100%);
        color: #232526;
        font-weight: 700;
        border: none;
        border-radius: 8px;
        padding: 12px 30px;
        font-size: 1.08rem;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(0,173,181,0.18);
        transition: background 0.3s, transform 0.2s;
        letter-spacing: 1px;
    }
    .edit-actions button:hover {
        background: linear-gradient(90deg, #00c6fb 0%, #00adb5 100%);
        transform: translateY(-2px) scale(1.04);
    }
    .edit-actions a {
        color: #eeeeee;
        background: transparent;
        border: 1px solid #393e46;
        border-radius: 8px;
        padding: 10px 22px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.2s, color 0.2s;
    }
    .edit-actions a:hover {
        background: #393e46;
        color: #00adb5;
    }
</style>

<div class="edit-container">
    <h1>Modifier l'équipe : {{ $equipe->nom }}</h1>

    @include('components.alerts')

    <form action="{{ route('equipes.update', $equipe->id) }}" method="POST" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nom">Nom de l'équipe :</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $equipe->nom) }}" required>
            @error('nom')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="entraineur">Nom de l'entraîneur :</label>
            <input type="text" name="entraineur" id="entraineur" value="{{ old('entraineur', $equipe->entraineur) }}" required>
            @error('entraineur')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="pays">Pays :</label>
            <input type="text" name="pays" id="pays" value="{{ old('pays', $equipe->pays) }}" required>
            @error('pays')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ville">Ville :</label>
            <input type="text" name="ville" id="ville" value="{{ old('ville', $equipe->ville) }}" required>
            @error('ville')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="logo">Logo de l'équipe :</label>
            <input type="file" name="logo" id="logo" accept="image/*" class="form-control-file" onchange="previewLogo(event)">
            @error('logo')
                <div>{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <img id="logoPreview" src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo de l'équipe" style="max-width: 100%; border-radius: 8px; margin-top: 10px;">
        </div>
        <div class="edit-actions">
            <button type="submit">Mettre à jour</button>
            <a href="{{ route('equipes.index') }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
