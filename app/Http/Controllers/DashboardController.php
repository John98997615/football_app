<?php

namespace App\Http\Controllers;

use App\Models\Joueur;
use App\Models\Equipe;
use App\Models\But;
use App\Models\Matche;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJoueurs = Joueur::count();
        $totalMatches = Matche::count();
        $totalEquipes = Equipe::count();
        $totalButs = But::count();

        // Récupère les 5 derniers matchs
    $derniersMatches = Matche::with(['equipe1', 'equipe2'])
                            ->orderBy('date', 'desc')
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'totalJoueurs',
            'totalMatches',
            'totalEquipes',
            'totalButs',
            'derniersMatches'
        ));
    }
}
