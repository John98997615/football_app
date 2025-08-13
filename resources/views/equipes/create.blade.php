@extends('layouts.app')

@section('title', 'Créer une équipe')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #0f2027, #2c5364);
            min-height: 100vh;
        }

        .form-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            max-width: 450px;
            margin: 40px auto;
            padding: 32px 36px;
            animation: fadeIn 1s;
        }

        .form-container h1 {
            text-align: center;
            color: #2c5364;
            margin-bottom: 24px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #0f2027;
            font-weight: 600;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #b0bec5;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
            background: #f7fafc;
        }

        input[type="text"]:focus {
            border-color: #2c5364;
            box-shadow: 0 0 0 2px #2c536440;
            outline: none;
        }

        .error-message {
            color: #e53935;
            font-size: 0.95em;
            margin-top: 4px;
            animation: shake 0.3s;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 28px;
        }

        button[type="submit"] {
            background: linear-gradient(90deg, #0f2027, #2c5364);
            color: #fff;
            border: none;
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button[type="submit"]:hover {
            background: linear-gradient(90deg, #2c5364, #0f2027);
            transform: translateY(-2px) scale(1.03);
        }

        .form-actions a {
            color: #2c5364;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .form-actions a:hover {
            color: #0f2027;
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-4px);
            }

            50% {
                transform: translateX(4px);
            }

            75% {
                transform: translateX(-4px);
            }

            100% {
                transform: translateX(0);
            }
        }
    </style>

    <div class="form-container">
        <h1>Créer une nouvelle équipe</h1>

        @include('components.alerts')

        <form action="{{ route('equipes.store') }}" enctype="multipart/form-data" method="POST" autocomplete="off">
            @csrf

            <div class="form-group">
                <label for="nom">Nom de l'équipe :</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required>
                @error('nom')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="entraineur">Nom de l'entraîneur :</label>
                <input type="text" name="entraineur" id="entraineur" value="{{ old('entraineur') }}" required>
                @error('entraineur')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="pays">Pays :</label>
                <input type="text" name="pays" id="pays" value="{{ old('pays') }}" required>
                @error('pays')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="ville">Ville :</label>
                <input type="text" name="ville" id="ville" value="{{ old('ville') }}" required>
                @error('ville')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="logo">Logo de l'équipe :</label>
                <input type="file" name="logo" id="logo" accept="image/*" class="form-control-file" value="{{ old('logo') }}" onchange="previewLogo(event)">
                @error('logo')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit">Enregistrer</button>
                <a href="{{ route('equipes.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
