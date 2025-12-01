<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    // Liste des salles
    public function index()
    {
        $salles = Salle::all();
        return view('salles.index', compact('salles'));
    }

    // Formulaire d'ajout
    public function create()
    {
        return view('salles.create');
    }

    // Enregistrer une salle
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'num_salle' => 'nullable|string|max:50|unique:salles,num_salle',
        ]);

        Salle::create($validated);

        return redirect()->route('salles.index')->with('success', 'Salle ajoutée avec succès.');
    }

    // Formulaire d'édition
    public function edit($id)
    {
        $salle = Salle::findOrFail($id);
        return view('salles.edit', compact('salle'));
    }

    // Mettre à jour la salle
    public function update(Request $request, $id)
    {
        $salle = Salle::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'num_salle' => 'nullable|string|max:50|unique:salles,num_salle,' . $salle->id,
        ]);

        $salle->update($validated);

        return redirect()->route('salles.index')->with('success', 'Salle mise à jour.');
    }

    // Supprimer une salle
    public function destroy($id)
    {
        $salle = Salle::findOrFail($id);
        $salle->delete();

        return redirect()->route('salles.index')->with('success', 'Salle supprimée.');
    }
}
