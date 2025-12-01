<?php

namespace App\Http\Controllers;

use App\Models\Prof;
use Illuminate\Http\Request;

class ProfController extends Controller
{
    // Afficher la liste des profs
    public function index()
    {
        $profs = Prof::all();
        return view('profs.index', compact('profs'));
        return response()->json(Prof::all());
    }
    
    // Afficher le formulaire pour créer un nouveau prof
    public function create()
    {
        return view('profs.create');
    }

    // Enregistrer un nouveau prof
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:profs,email',
            'telephone' => 'nullable',
        ]);

        Prof::create($validated);

        return redirect()->route('profs.index')->with('success', 'Prof ajouté avec succès !');
    }

    // Afficher le formulaire pour éditer un prof
    public function edit($id)
    {
        $prof = Prof::findOrFail($id);
        return view('profs.edit', compact('prof'));
    }

    // Mettre à jour un prof existant
    public function update(Request $request, $id)
    {
        $prof = Prof::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:profs,email,' . $id,
            'telephone' => 'nullable',
        ]);

        $prof->update($validated);

        return redirect()->route('profs.index')->with('success', 'Prof mis à jour avec succès !');
    }

    // Supprimer un prof
    public function destroy($id)
    {
        $prof = Prof::findOrFail($id);
        $prof->delete();

        return redirect()->route('profs.index')->with('success', 'Prof supprimé avec succès !');
    }
}
