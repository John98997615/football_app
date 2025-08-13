<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use App\Models\Joueur;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with the list of teams.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $equipes = Equipe::all();
        return view('home', compact('equipes'));
    
        // Récupération de tous les joueurs
        $joueurs = Joueur::all();

        // On renvoie les joueurs à la vue
        return view('home', compact('joueurs'));
        
    }

}
