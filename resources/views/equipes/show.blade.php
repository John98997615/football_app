@extends('layouts.app')

@section('title', 'Détails de l\'équipe')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #f3f6fa 100%);
            min-height: 100vh;
            /* display: flex; */
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .equipe-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .equipe-card {
            background: linear-gradient(120deg, #fff 80%, #e3eaff 100%);
            border-radius: 22px;
            box-shadow: 0 8px 32px rgba(49,130,206,0.13), 0 1.5px 8px rgba(0,0,0,0.04);
            padding: 2.8rem 2.2rem;
            max-width: 540px;
            margin: 2rem auto;
            animation: fadeInUp 0.8s cubic-bezier(.4,0,.2,1);
            border: 1.5px solid #c3dafe;
        }
        .equipe-card h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 1.7rem;
            color: #2563eb;
            letter-spacing: 1.5px;
            text-align: center;
            text-shadow: 0 2px 8px #e0e7ff;
        }
        .equipe-details {
            list-style: none;
            padding: 0;
            margin: 0 0 2.2rem 0;
        }
        .equipe-details li {
            display: flex;
            align-items: center;
            margin-bottom: 1.1rem;
            font-size: 1.08rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInDetail 0.7s forwards;
            background: #f1f5ff;
            border-radius: 8px;
            padding: 0.7rem 1rem;
            box-shadow: 0 1px 4px rgba(49,130,206,0.04);
        }
        .equipe-details li:nth-child(1) { animation-delay: 0.2s; }
        .equipe-details li:nth-child(2) { animation-delay: 0.35s; }
        .equipe-details li:nth-child(3) { animation-delay: 0.5s; }
        .equipe-details li:nth-child(4) { animation-delay: 0.65s; }
        .equipe-details li:nth-child(5) { animation-delay: 0.8s; }
        .equipe-details li:nth-child(6) { animation-delay: 0.95s; }
        .equipe-details li:nth-child(7) { animation-delay: 1.1s; }
        .equipe-details strong {
            min-width: 140px;
            color: #2563eb;
            font-weight: 700;
        }
        .equipe-details img {
            border-radius: 8px;
            border: 2px solid #c3dafe;
            background: #f7fafc;
            margin-left: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 8px #c3dafe33;
        }
        .equipe-details img:hover {
            transform: scale(1.08) rotate(-2deg);
            box-shadow: 0 4px 16px #2563eb33;
        }
        .equipe-actions {
            text-align: center;
            margin-top: 1.8rem;
        }
        .equipe-actions a {
            display: inline-block;
            margin: 0 0.7rem;
            padding: 0.7rem 1.4rem;
            border-radius: 10px;
            background: linear-gradient(90deg, #2563eb 80%, #60a5fa 100%);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.08rem;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(49,130,206,0.10);
            border: none;
        }
        .equipe-actions a:hover {
            background: linear-gradient(90deg, #1e40af 80%, #2563eb 100%);
            transform: translateY(-2px) scale(1.06);
            box-shadow: 0 4px 16px #2563eb33;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes fadeInDetail {
            to { opacity: 1; transform: translateY(0);}
        }
        @media (max-width: 600px) {
            .equipe-card {
                padding: 1.2rem 0.5rem;
                max-width: 98vw;
            }
            .equipe-details strong {
                min-width: 90px;
            }
        }
    </style>

    <div class="equipe-container">
        <div class="equipe-card">
            <h1>Détails de l'équipe : {{ $equipe->nom }}</h1>

            @include('components.alerts')

            <ul class="equipe-details">
                <li><strong>Nom :</strong> {{ $equipe->nom }}</li>
                <li><strong>Entraîneur :</strong> {{ $equipe->entraineur }}</li>
                <li><strong>Pays :</strong> {{ $equipe->pays }}</li>
                <li><strong>Ville :</strong> {{ $equipe->ville }}</li>
                <li>
                    <strong>Logo :</strong>
                    <img src="{{ $equipe->logo }}" alt="Logo de l'équipe" style="max-width: 100px;">
                </li>
                <li><strong>Date de création :</strong> {{ $equipe->created_at->format('d/m/Y H:i') }}</li>
                <li><strong>Dernière mise à jour :</strong> {{ $equipe->updated_at->format('d/m/Y H:i') }}</li>
            </ul>

            <div class="equipe-actions">
                <a href="{{ route('equipes.index') }}">⬅️ Retour à la liste</a>
                <a href="{{ route('equipes.edit', $equipe->id) }}">✏️ Modifier</a>
            </div>
        </div>
    </div>
@endsection
