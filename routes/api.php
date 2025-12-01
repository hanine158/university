<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ProfController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\EmploiController;
use App\Http\Controllers\API\AnnonceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ici tu peux définir toutes les routes API de ton projet.
| Les routes sont automatiquement préfixées par /api.
|
*/

// Routes pour les étudiants
Route::apiResource('etudiants', EtudiantController::class);

// Routes pour les professeurs
// routes/api.php


Route::get('profs', [ProfController::class, 'index']);
Route::get('profs/{id}', [ProfController::class, 'show']);
Route::post('profs', [ProfController::class, 'store']);
Route::put('profs/{id}', [ProfController::class, 'update']);
Route::delete('profs/{id}', [ProfController::class, 'destroy']);



// Routes pour les salles
Route::apiResource('salles', SalleController::class);

// Routes pour les cours
Route::apiResource('cours', CoursController::class);

// Routes pour les emplois du temps
Route::apiResource('emplois', EmploiController::class);
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::resource('admin/annonces', AnnonceController::class);
   

Route::apiResource('annonces', AnnonceController::class);
});

// Route test simple
Route::get('/ping', function() {
    return response()->json(['message' => 'API fonctionne ✅']);
});
