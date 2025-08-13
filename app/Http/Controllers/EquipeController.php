<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipes = Equipe::all();
        return view('equipes.index', compact('equipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('equipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'entraineur' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Stockage du fichier
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('public/equipes');
            $validatedData['logo'] = str_replace('public/', '', $path);

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('equipes', 'public');
            }
        }


        // Equipe::create($request->all());
        // return redirect()->route('equipes.index');

        // Création de l'équipe
        Equipe::create([
            'nom' => $request->nom,
            'entraineur' => $request->entraineur,
            'pays' => $request->pays,
            'ville' => $request->ville,
            'logo' => $request->logo,
        ]);

        return redirect()->route('equipes.index')->with('success', 'Équipe créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $equipe = Equipe::findOrFail($id);
        return view('equipes.show', compact('equipe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $equipe = Equipe::findOrFail($id);
        return view('equipes.edit', compact('equipe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'entraineur' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'logo' => 'nullable|url|max:255',
        ]);

        $equipe = Equipe::findOrFail($id);
        $equipe->update($request->all());

        return redirect()->route('equipes.index')->with('success', 'Équipe mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $equipe = Equipe::findOrFail($id);
        $equipe->delete();

        return redirect()->route('equipes.index')->with('success', 'Équipe supprimée avec succès.');
    }
}
