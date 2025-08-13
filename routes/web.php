<?php

use App\Http\Controllers\ButController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\JoueurController;
use App\Http\Controllers\MatcheController;
use Illuminate\Support\Facades\Route;
use App\Models\But;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Models\Equipe;
use App\Models\Joueur;

// routes/web.php
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');


// Routes pour les équipes, joueurs, matchs et buts

Route::resource('equipes', EquipeController::class);
Route::resource('joueurs', JoueurController::class);
Route::resource('matches', MatcheController::class);
Route::resource('buts', ButController::class);


// Routes pour l'authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Route pour le tableau de bord

Route::get('/dashboard', function () {
    $equipesCount = \App\Models\Equipe::count();
    $joueursCount = \App\Models\Joueur::count();

    return view('/dashboard', [
        'equipesCount' => $equipesCount,
        'joueursCount' => $joueursCount,
        'matchesCount' => \App\Models\Matche::count(),
        'butsCount' => \App\Models\But::count(),
        'usersCount' => \App\Models\User::count(),
        'adminsCount' => \App\Models\User::where('is_admin', true)->count(),
        'nonAdminsCount' => \App\Models\User::where('is_admin', false)->count(),
    ]);
})->name('dashboard');

Route::get('/dashboard', function () {
    $buts = But::with(['joueur', 'equipe', 'match.equipe1', 'match.equipe2'])
        ->latest()
        ->take(10)
        ->get();

    return view('dashboard', compact('buts'));
})->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// Routes pour mot de passe oublié

// Mot de passe oublié - Formulaire pour demander un lien
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

// Envoi de l'email avec le lien
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

// Formulaire pour réinitialiser le mot de passe (depuis le lien reçu par mail)
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

// Envoi du nouveau mot de passe
Route::post('reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');



/*
|--------------------------------------------------------------------------
| Partie publique
|--------------------------------------------------------------------------
*/
// Route::get('/', function () {
//     return view('welcome'); // page d'accueil
// });

// Joueurs
Route::get('/joueurs', [JoueurController::class, 'index'])->name('joueurs.index');
Route::get('/joueurs/{id}', [JoueurController::class, 'show'])->name('joueurs.show');

// Équipes
Route::get('/equipes', [EquipeController::class, 'index'])->name('equipes.index');
Route::get('/equipes/{id}', [EquipeController::class, 'show'])->name('equipes.show');

// Matchs
Route::get('/matches', [MatcheController::class, 'index'])->name('matches.index');
Route::get('/matches/{id}', [MatcheController::class, 'show'])->name('matches.show');

// Buts
Route::get('/buts', [ButController::class, 'index'])->name('buts.index');
Route::get('/buts/{id}', [ButController::class, 'show'])->name('buts.show');

/*
|--------------------------------------------------------------------------
| Partie publique
|--------------------------------------------------------------------------
*/

// Partie publique : lecture seule ........................?????????

Route::resource('joueurs', JoueurController::class)->only(['index', 'show']);
Route::resource('equipes', EquipeController::class)->only(['index', 'show']);
Route::resource('matches', MatcheController::class)->only(['index', 'show']);
Route::resource('buts', ButController::class)->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Partie privée (admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::resource('admin/joueurs', JoueurController::class)->except(['index', 'show']);
    Route::resource('admin/equipes', EquipeController::class)->except(['index', 'show']);
    Route::resource('admin/matchs', MatcheController::class)->except(['index', 'show']);
    Route::resource('admin/buts', ButController::class)->except(['index', 'show']);
});


/*
|--------------------------------------------------------------------------
| Partie privée (admin uniquement)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::resource('joueurs', JoueurController::class)->except(['index', 'show']);
    Route::resource('matches', MatcheController::class)->except(['index', 'show']);
    Route::resource('equipes', EquipeController::class)->except(['index', 'show']);
    Route::resource('buts', ButController::class)->except(['index', 'show']);
});


// Routes pour les ressources administratives............????????????
Route::middleware(['auth'])->group(function () {
    Route::resource('admin/joueurs', JoueurController::class)->except(['index', 'show']);
    Route::resource('admin/equipes', EquipeController::class)->except(['index', 'show']);
    Route::resource('admin/matches', MatcheController::class)->except(['index', 'show']);
    Route::resource('admin/buts', ButController::class)->except(['index', 'show']);
});



// Route::middleware(['auth', 'is_admin'])->group(function () {
//     Route::resource('joueurs', JoueurController::class);
//     Route::resource('equipes', EquipeController::class);
//     Route::resource('matchs', MatcheController::class);
// });

// // Routes pour les statistiques
// Route::get('stats', [\App\Http\Controllers\StatistiqueController::class, 'index'])->name('stats.index');
// Route::get('stats/equipe/{id}', [\App\Http\Controllers\StatistiqueController::class, 'equipeStats'])->name('stats.equipe');
// Route::get('stats/joueur/{id}', [\App\Http\Controllers\StatistiqueController::class, 'joueurStats'])->name('stats.joueur');
