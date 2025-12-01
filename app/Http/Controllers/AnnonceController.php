<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Annonce;
use App\Models\Salle;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::latest()->paginate(10);
        return view('annonces.index', compact('annonces'));
    }

    public function create()
    {
        $salles = Salle::all();
        return view('annonces.create', compact('salles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'salle_id' => 'nullable|exists:salles,id',
            'heure' => 'nullable|date_format:H:i',
        ]);

        Annonce::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'salle_id' => $request->salle_id,
            'heure' => $request->heure,
        ]);

        return redirect()->route('annonces.index')->with('success', 'Annonce ajoutée avec succès');
    }

    public function edit($id)
    {
        $annonce = Annonce::findOrFail($id);
        $salles = Salle::all();
        return view('annonces.edit', compact('annonce', 'salles'));
    }

    public function update(Request $request, $id)
    {
        $annonce = Annonce::findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'salle_id' => 'nullable|exists:salles,id',
            'heure' => 'nullable|date_format:H:i',
        ]);

        $annonce->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'salle_id' => $request->salle_id,
            'heure' => $request->heure,
        ]);

        return redirect()->route('annonces.index')->with('success', 'Annonce modifiée avec succès');
    }

    public function destroy($id)
    {
        $annonce = Annonce::findOrFail($id);
        $annonce->delete();

        return redirect()->route('annonces.index')->with('success', 'Annonce supprimée avec succès');
    }
}
