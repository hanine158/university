<?php

namespace App\Http\Controllers;

use App\Models\Emploi;
use App\Models\Salle;
use Illuminate\Http\Request;

class EmploiController extends Controller
{
    // Affiche la liste des emplois avec filtres et pagination
    public function index(Request $request)
    {
        $query = Emploi::with('salle');

        // Filtrer par salle si demandé
        if ($request->filled('salle_id')) {
            $query->where('salle_id', $request->salle_id);
        }

        // Filtrer par matière si demandé
        if ($request->filled('matiere')) {
            $query->where('matiere', 'like', "%{$request->matiere}%");
        }

        // Filtrer par heure si demandé
        if ($request->filled('heure')) {
            $query->where('heure_debut', '<=', $request->heure)
                  ->where('heure_fin', '>=', $request->heure);
        }

        // Pagination : 10 emplois par page avec maintien des filtres
        $emplois = $query->paginate(10)->withQueryString();

        // Pour le filtre salle
        $salles = Salle::all();

        return view('emplois.index', compact('emplois', 'salles'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        $salles = Salle::all();
        return view('emplois.create', compact('salles'));
    }

    // Stocke un nouvel emploi
    public function store(Request $request)
    {
        $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'matiere' => 'required|string|max:255',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ]);

        Emploi::create($request->all());

        return redirect()->route('emplois.index')->with('success', 'Emploi ajouté avec succès');
    }

    // Affiche le formulaire d'édition
    public function edit($id)
    {
        $emploi = Emploi::findOrFail($id);
        $salles = Salle::all();

        return view('emplois.edit', compact('emploi', 'salles'));
    }

    // Met à jour un emploi
    public function update(Request $request, $id)
    {
        $emploi = Emploi::findOrFail($id);

        $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'matiere' => 'required|string|max:255',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
        ]);

        $emploi->update($request->all());

        return redirect()->route('emplois.index')->with('success', 'Emploi modifié avec succès');
    }

    // Supprime un emploi
    public function destroy($id)
    {
        $emploi = Emploi::findOrFail($id);
        $emploi->delete();

        return redirect()->route('emplois.index')->with('success', 'Emploi supprimé avec succès');
    }
}
