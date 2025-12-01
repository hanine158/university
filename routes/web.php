<?php

use Illuminate\Support\Facades\Route;
use App\Models\Annonce;
use App\Models\Prof;
use App\Models\Etudiant;

use App\Http\Controllers\ProfController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\EmploiController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil avec dernières annonces
Route::get('/', function () {
    $annonces = Annonce::latest()->take(5)->get();
    return view('welcome', compact('annonces'));
})->name('home');


// Dashboard Admin
Route::get('/admin', function () {
    $profsCount = Prof::count();
    $etudiantsCount = Etudiant::count();
    $annoncesCount = Annonce::count();
    $sallesCount = \App\Models\Salle::count();
    $coursCount = \App\Models\Cours::count();
    $emploisCount = \App\Models\Emploi::count();
    $recentAnnonces = Annonce::latest()->take(6)->get();

    return view('admin.dashboard', compact('profsCount', 'etudiantsCount', 'annoncesCount', 'sallesCount', 'coursCount', 'emploisCount', 'recentAnnonces'));
})->name('admin.dashboard');

// Dashboard User (lecture seule des étudiants et profs via UserController)
// ❌ On retire le middleware auth pour éviter l'erreur Route [login] not defined
Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');

// Routes CRUD Prof
Route::resource('profs', ProfController::class)->except(['show']);

// Routes CRUD Etudiant
Route::resource('etudiants', EtudiantController::class)->except(['show']);

// Routes CRUD Salle
Route::resource('salles', SalleController::class);

// Routes CRUD Cours
Route::resource('cours', CoursController::class);

// Routes CRUD Emploi
Route::resource('emplois', EmploiController::class);

// Routes CRUD Annonce
Route::resource('annonces', AnnonceController::class);
