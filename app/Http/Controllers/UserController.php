<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prof;
use App\Models\Etudiant;
use App\Models\Annonce;
use App\Models\Salle;
use App\Models\Cours;
use App\Models\Emploi;

class UserController extends Controller
{
    public function index()
    {
        $profs = Prof::all();
        $etudiants = Etudiant::all();
        $annonces = Annonce::all();
        $salles = Salle::all();
        $cours = Cours::all();
        $emplois = Emploi::all();

        return view('user.dashboard', compact('profs','etudiants','annonces','salles','cours','emplois'));
    }
}
