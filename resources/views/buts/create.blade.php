@extends('layouts.app')
@section('title', 'Créer un but')

@section('content')
    <style>
        .form-container {
            max-width: 500px;
            margin: 2rem auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.07);
            padding: 2rem 2.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }
        .form-input, .form-select {
            width: 100%;
            padding: 0.75rem 2.5rem 0.75rem 2.5rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 1rem;
            background: #f8fafc;
            transition: border-color 0.2s;
        }
        .form-input:focus, .form-select:focus {
            border-color: #2563eb;
            outline: none;
            background: #fff;
        }
        .form-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.2rem;
            pointer-events: none;
        }
        .error-message {
            color: #dc2626;
            background: #fee2e2;
            border-radius: 4px;
            padding: 0.4rem 0.7rem;
            margin-top: 0.4rem;
            font-size: 0.97rem;
        }
        .alert-success {
            color: #166534;
            background: #bbf7d0;
            border-radius: 4px;
            padding: 0.7rem 1rem;
            margin-bottom: 1.2rem;
            font-weight: 500;
        }
        .submit-btn {
            background: linear-gradient(90deg, #2563eb 0%, #1e40af 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.85rem 2.2rem;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
            box-shadow: 0 2px 8px rgba(37,99,235,0.08);
        }
        .submit-btn:hover {
            background: linear-gradient(90deg, #1e40af 0%, #2563eb 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .cancel-link {
            margin-left: 1.2rem;
            color: #64748b;
            text-decoration: underline;
            font-size: 1rem;
            transition: color 0.2s;
        }
        .cancel-link:hover {
            color: #2563eb;
        }
        @media (max-width: 600px) {
            .form-container {
                padding: 1.2rem 0.7rem;
            }
        }
    </style>

    <div class="form-container">
        <h1 style="text-align:center; margin-bottom:2rem; color:#2563eb; font-weight:700;">
            <svg style="vertical-align:middle; margin-right:0.5rem;" width="28" height="28" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="#2563eb"/><path d="M8 12l2 2 4-4" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Créer un nouveau but
        </h1>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @include('components.alerts')

        <form action="{{ route('buts.store') }}" method="POST" autocomplete="off">
            @csrf

            <div class="form-group">
                <label for="joueur_id" class="form-label">Joueur</label>
                <span class="form-icon">
                    {{-- Ballon de foot SVG --}}
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="#eab308"/><path d="M12 7l2 4h-4l2-4zm0 10l-2-4h4l-2 4zm-5-5l4-2v4l-4-2zm10 0l-4 2v-4l4 2z" fill="#fff"/></svg>
                </span>
                <select name="joueur_id" id="joueur_id" class="form-select" required style="padding-left:2.5rem;">
                    <option value="">Sélectionner un joueur</option>
                    @foreach ($joueurs as $joueur)
                        <option value="{{ $joueur->id }}" {{ old('joueur_id') == $joueur->id ? 'selected' : '' }}>
                            {{ $joueur->nom }} {{ $joueur->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('joueur_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="equipe_id" class="form-label">Équipe</label>
                <span class="form-icon">
                    {{-- Icône équipe --}}
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><rect x="4" y="8" width="16" height="10" rx="2" fill="#38bdf8"/><path d="M8 8V6a4 4 0 018 0v2" stroke="#fff" stroke-width="2"/></svg>
                </span>
                <select name="equipe_id" id="equipe_id" class="form-select" required style="padding-left:2.5rem;">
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

            <div class="form-group">
                <label for="match_id" class="form-label">Match</label>
                <span class="form-icon">
                    {{-- Icône calendrier --}}
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" fill="#f472b6"/><path d="M8 3v4M16 3v4" stroke="#fff" stroke-width="2"/><rect x="7" y="13" width="2" height="2" rx="1" fill="#fff"/><rect x="11" y="13" width="2" height="2" rx="1" fill="#fff"/><rect x="15" y="13" width="2" height="2" rx="1" fill="#fff"/></svg>
                </span>
                <select name="match_id" id="match_id" class="form-select" required style="padding-left:2.5rem;">
                    <option value="">Sélectionner un match</option>
                    @foreach ($matches as $match)
                        <option value="{{ $match->id }}" {{ old('match_id') == $match->id ? 'selected' : '' }}>
                            {{ $match->equipe1->nom }} vs {{ $match->equipe2->nom }} ({{ $match->date }})
                        </option>
                    @endforeach
                </select>
                @error('match_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="minute" class="form-label">Minute du but</label>
                <span class="form-icon">
                    {{-- Icône horloge --}}
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="#34d399"/><path d="M12 8v4l3 3" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <input type="number" name="minute" id="minute" class="form-input" value="{{ old('minute') }}" required min="0" style="padding-left:2.5rem;">
                @error('minute')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="seconde" class="form-label">Seconde du but</label>
                <span class="form-icon">
                    {{-- Icône chronomètre --}}
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="13" r="8" fill="#f59e42"/><rect x="10" y="3" width="4" height="2" rx="1" fill="#f59e42"/><path d="M12 13v-3" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <input type="number" name="seconde" id="seconde" class="form-input" value="{{ old('seconde') }}" required min="0" max="59" style="padding-left:2.5rem;">
                @error('seconde')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div style="text-align:center; margin-top:2rem;">
                <button type="submit" class="submit-btn">
                    <svg style="vertical-align:middle; margin-right:0.5rem;" width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Enregistrer
                </button>
                <a href="{{ route('buts.index') }}" class="cancel-link">Annuler</a>
            </div>
        </form>
    </div>
@endsection