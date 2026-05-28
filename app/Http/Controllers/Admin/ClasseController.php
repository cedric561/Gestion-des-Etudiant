<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index(Request $request)
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    $classes = Classe::with('filiere')

        // Filtre année académique
        ->when($anneeActive, function ($query) use ($anneeActive) {
            $query->where('annee_academique_id', $anneeActive->id);
        })

        // 🔥 FILTRE FILIÈRE (AJOUTÉ)
        ->when($request->filled('filiere'), function ($query) use ($request) {
            $query->where('filiere_id', $request->filiere);
        })

        ->latest()
        ->paginate(15)
        ->withQueryString(); // 👈 garde le filtre dans la pagination

    // Liste des filières pour le select
    $filieres = Filiere::orderBy('nom')->get();

    return view('admin.classes.index', compact(
        'classes',
        'anneeActive',
        'filieres'
    ));
}

    public function create()
    {
        $filieres = Filiere::orderBy('nom')->get();
        $anneeActive = AnneeAcademique::where('active', true)->first();

        return view('admin.classes.create', compact('filieres', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:50',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $anneeActive = AnneeAcademique::where('active', true)->first();

        Classe::create([
            'nom'                  => $request->nom,
            'niveau'               => $request->niveau,
            'filiere_id'           => $request->filiere_id,
            'annee_academique_id'  => $anneeActive?->id,
        ]);

        return redirect()->route('admin.classes.index')
                         ->with('success', 'Classe créée avec succès.');
    }



    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:50',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $classe->update($request->all());

        return redirect()->route('admin.classes.index')
                         ->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroy($id)
{
    $classe = Classe::findOrFail($id);

    // Si tu veux vérifier les relations (optionnel mais pro)
    if ($classe->etudiants()->count() > 0) {
        return redirect()->back()->with('error', 'Impossible de supprimer cette classe car elle contient des étudiants.');
    }

    $classe->delete();

    return redirect()
        ->route('admin.classes.index')
        ->with('success', 'Classe supprimée avec succès.');
}
}
