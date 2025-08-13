<?php

namespace App\Http\Controllers;

use App\Models\But;
use Illuminate\Http\Request;

class ButController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buts = But::with(['joueur', 'equipe', 'match.equipe1', 'match.equipe2'])->get();
        return view('buts.index', compact('buts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $joueurs = \App\Models\Joueur::all(); // Pour le <select>
        $equipes = \App\Models\Equipe::all(); // Pour le <select>
        $matches = \App\Models\Matche::all(); // Pour le <select>
        return view('buts.create', compact('joueurs', 'equipes', 'matches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'joueur_id' => 'required|exists:joueurs,id',
            'equipe_id' => 'required|exists:equipes,id',
            'match_id' => 'required|exists:matches,id',
            'minute' => 'required|integer|min:0|max:59',
            'seconde' => 'required|integer|min:0|max:59',
        ]);

        But::create($request->all());

        return redirect()->route('buts.index')->with('success', 'But créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $but = But::findOrFail($id);
        return view('buts.show', compact('but'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $but = But::findOrFail($id);
        $joueurs = \App\Models\Joueur::all(); // Pour le <select>
        $equipes = \App\Models\Equipe::all(); // Pour le <select>
        $matches = \App\Models\Matche::all(); // Pour le <select>
        return view('buts.edit', compact('but', 'joueurs', 'equipes', 'matches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'joueur_id' => 'required|exists:joueurs,id',
            'equipe_id' => 'required|exists:equipes,id',
            'match_id' => 'required|exists:matches,id',
            'minute' => 'required|integer|min:0|max:59',
            'seconde' => 'required|integer|min:0|max:59',
        ]);

        $but = But::findOrFail($id);
        $but->update($request->all());

        return redirect()->route('buts.index')->with('success', 'But mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $but = But::findOrFail($id);
        $but->delete();

        return redirect()->route('buts.index')->with('success', 'But supprimé avec succès.');
    }
}
