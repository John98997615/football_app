@extends('layouts.app')

@section('title', 'Parcourir toutes les équipes')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Parcourir toutes les équipes</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f4f6fb;
      --card: #ffffff;
      --text: #1a1a1a;
      --muted: #666;
      --accent: #2a6dfd;
      --radius: 16px;
    }
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text);
    }
    .page {
      max-width: 1200px;
      margin: 50px auto;
      padding: 0 20px;
    }
    .header {
      text-align: center;
      margin-bottom: 40px;
      animation: fadeIn 1s ease forwards;
    }
    .header h1 {
      font-size: 2.8rem;
      font-weight: 800;
      margin-bottom: 10px;
    }
    .header p {
      color: var(--muted);
      font-size: 1.1rem;
    }
    .grid {
      display: grid;
      gap: 25px;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
    .card {
      background: var(--card);
      border-radius: var(--radius);
      padding: 20px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
      overflow: hidden;
      animation: fadeUp 0.6s ease forwards;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    }
    .logo {
      width: 100px;
      height: 100px;
      object-fit: contain;
      margin: 0 auto 15px;
      transition: transform 0.3s ease;
    }
    .card:hover .logo {
      transform: scale(1.1);
    }
    .team-name {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 8px;
    }
    .meta {
      font-size: 0.9rem;
      color: var(--muted);
      margin-bottom: 15px;
    }
    .btn {
      display: inline-block;
      padding: 10px 18px;
      border-radius: 8px;
      background: var(--accent);
      color: #fff;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s ease, transform 0.2s ease;
    }
    .btn:hover {
      background: #1e56d4;
      transform: scale(1.05);
    }
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
  </style>
</head>
<body>
  <main class="page">
    <header class="header">
      <h1>Parcourir toutes<br/> les équipes</h1>
      <p>Parcourez la liste de toutes les équipes du championnat<br/> <strong>Nom du championnat</strong></p>
    </header>

    <section class="grid" aria-label="Cartes d’équipes">
      @foreach($equipes as $equipe)
      <article class="card">
        <img src="{{ asset('storage/' . $equipe->logo) }}" alt="{{ $equipe->nom }} logo" class="logo" />
        <h2 class="team-name">{{ $equipe->nom }}</h2>
        <p class="meta">
          Année de création: {{ $equipe->annee_creation }}<br/>
          Nombre de joueurs: {{ $equipe->joueurs_count }} joueurs
        </p>
        <a href="{{ route('equipes.show', $equipe->id) }}" class="btn">Détails de l'équipe</a>
      </article>
      @endforeach
    </section>
  </main>
</body>
</html>
@endsection
