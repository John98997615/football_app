<?php

namespace App\Http\Controllers;

use App\Models\Matche;
use App\Models\Equipe;
use Illuminate\Http\Request;

class MatcheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Logique pour afficher la liste des matchs
        $matches = Matche::with(['equipe1', 'equipe2'])->paginate(10);
        return view('matches.index', compact('matches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Logique pour afficher le formulaire de création d'un match
        $equipes = \App\Models\Equipe::all(); // Pour le <select>
        return view('matches.create', compact('equipes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logique pour enregistrer un nouveau match
        $request->validate([
            'equipe1_id' => 'required|exists:equipes,id',
            'equipe2_id' => 'required|exists:equipes,id',
            'date' => 'required|date',
            'heure' => 'required|date_format:H:i',
            'stade' => 'required|string|max:255',
        ]);

        // Enregistrement du match
        Matche::create($request->all());

        return redirect()->route('matches.index')->with('success', 'Match créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Logique pour afficher les détails d'un match spécifique
        $match = Matche::findOrFail($id);
        return view('matches.show', compact('match'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Logique pour afficher le formulaire d'édition d'un match spécifique
        $match = Matche::findOrFail($id);
        $equipes = Equipe::all(); // Pour le <select>
        return view('matches.edit', compact('match', 'equipes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logique pour mettre à jour un match spécifique
        $request->validate([
            'equipe1_id' => 'required|exists:equipes,id',
            'equipe2_id' => 'required|exists:equipes,id',
            'date' => 'required|date',
            'heure' => 'required|date_format:H:i',
            'stade' => 'required|string|max:255',
        ]);

        $match = Matche::findOrFail($id);
        $match->update($request->all());

        return redirect()->route('matches.index')->with('success', 'Match mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logique pour supprimer un match spécifique
        $match = Matche::findOrFail($id);
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Match supprimé avec succès.');
    }
}
