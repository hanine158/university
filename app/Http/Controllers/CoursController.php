<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Prof;
use App\Models\Salle;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cours::with(['prof', 'salle'])->get();
        return view('cours.index', compact('cours'));
    }

    public function create()
    {
        $profs = Prof::all();
        $salles = Salle::all();
        return view('cours.create', compact('profs', 'salles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prof_id' => 'required|exists:profs,id',
            'salle_id' => 'required|exists:salles,id',
        ]);

        Cours::create($request->all());
        return redirect()->route('cours.index')->with('success', 'Cours ajouté avec succès.');
    }

    public function edit(Cours $cours)
    {
        $profs = Prof::all();
        $salles = Salle::all();
        return view('cours.edit', compact('cours', 'profs', 'salles'));
    }

    public function update(Request $request, Cours $cours)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prof_id' => 'required|exists:profs,id',
            'salle_id' => 'required|exists:salles,id',
        ]);

        $cours->update($request->all());
        return redirect()->route('cours.index')->with('success', 'Cours modifié avec succès.');
    }

    public function destroy(Cours $cours)
    {
        $cours->delete();
        return redirect()->route('cours.index')->with('success', 'Cours supprimé.');
    }
}
