@extends('layouts.app')

@section('title', 'Détails du match')

@section('content')
    <h1>Détails du match</h1>

    @include('components.alerts')

    <p><strong>Équipe 1 :</strong> {{ $match->equipe1->nom }}</p>
    <p><strong>Équipe 2 :</strong> {{ $match->equipe2->nom }}</p>
@endsection
@section('actions')
    <a href="{{ route('matches.index') }}">Retour à la liste des matchs</a>
    <a href="{{ route('matches.edit', $match->id) }}">Modifier le match</a>
@endsection