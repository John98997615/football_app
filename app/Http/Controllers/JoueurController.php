<?php

namespace App\Http\Controllers;

use App\Models\Joueur;
use App\Models\Equipe;
use Illuminate\Http\Request;

class JoueurController extends Controller
{
    /**
     * Affiche la liste des joueurs.
     */
    public function index()
    {
        $joueurs = Joueur::with('equipe')->paginate(10);
        return view('joueurs.index', compact('joueurs'));
    }

    /**
     * Affiche le formulaire de création d'un joueur.
     */
    public function create()
    {
        $equipes = Equipe::all(); // Pour le <select>
        return view('joueurs.create', compact('equipes'));
    }

    /**
     * Enregistre un nouveau joueur.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0',
            'poids' => 'nullable|numeric|min:0',
            'taille' => 'nullable|numeric|min:0',
            'vitesse' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'equipe_id' => 'required|exists:equipes,id',
        ]);

        $data = $request->all();

        // Gestion de l’image si fournie
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('joueurs', 'public');
        }

        Joueur::create($data);

        return redirect()->route('joueurs.index')->with('success', 'Joueur créé avec succès.');
    }

    /**
     * Affiche les détails d’un joueur.
     */
    public function show(string $id)
    {
        $joueur = Joueur::with('equipe')->findOrFail($id);
        return view('joueurs.show', compact('joueur'));
    }

    /**
     * Affiche le formulaire d’édition d’un joueur.
     */
    public function edit(string $id)
    {
       
        $joueur = Joueur::findOrFail($id);
        $equipes = Equipe::all(); // Pour le <select>
        return view('joueurs.edit', compact('joueur', 'equipes'));
    }

    /**
     * Met à jour les informations d’un joueur.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0',
            'poids' => 'nullable|numeric|min:0',
            'taille' => 'nullable|numeric|min:0',
            'vitesse' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'equipe_id' => 'required|exists:equipes,id',
        ]);

        $joueur = Joueur::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('joueurs', 'public');
        }

        $joueur->update($data);

        return redirect()->route('joueurs.index')->with('success', 'Joueur mis à jour avec succès.');
    }

    /**
     * Supprime un joueur.
     */
    public function destroy(string $id)
    {
        $joueur = Joueur::findOrFail($id);
        $joueur->delete();

        return redirect()->route('joueurs.index')->with('success', 'Joueur supprimé avec succès.');
    }
}
