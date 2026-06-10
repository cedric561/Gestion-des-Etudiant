<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Matiere;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Salle;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $selectedProfesseur = request('professeur_id');

        $cours = Cours::with(['matiere', 'professeur.user', 'classe', 'salle'])
            ->where('annee_academique_id', $anneeActive?->id)
            ->when($selectedProfesseur, function($query) use ($selectedProfesseur) {
                $query->where('professeur_id', $selectedProfesseur);
            })
            ->latest()
            ->paginate(15);

        $professeurs = Professeur::with('user')->get();

        return view('admin.cours.index', compact('cours', 'professeurs', 'selectedProfesseur'));
    }

    public function create()
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $matieres = Matiere::all();
        $professeurs = Professeur::with('user')->get();
        $salles = Salle::all();

        $classes = Classe::with('filiere')
            ->where('annee_academique_id', $anneeActive?->id)
            ->get();

        return view('admin.cours.create', compact('matieres', 'professeurs', 'classes', 'salles', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matiere_id'    => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'classe_id'     => 'required|exists:classes,id',
            'salle_id'      => 'nullable|exists:salles,id',
        ]);

        $anneeActive = AnneeAcademique::where('active', true)->first();

        Cours::create([
            'matiere_id'          => $request->matiere_id,
            'professeur_id'       => $request->professeur_id,
            'classe_id'           => $request->classe_id,
            'salle_id'            => $request->salle_id,
            'annee_academique_id' => $anneeActive?->id,
        ]);

        return redirect()->route('admin.cours.index')
                         ->with('success', 'Cours créé avec succès.');
    }

    public function edit(Cours $cour)
{
    $matieres = Matiere::all();
    $professeurs = Professeur::with('user')->get();
    $classes = Classe::all();
    $salles = Salle::all();

    return view('admin.cours.edit', compact(
        'cour',
        'matieres',
        'professeurs',
        'classes',
        'salles'
    ));
}

public function update(Request $request, Cours $cour)
{
    $request->validate([
        'matiere_id'    => 'required|exists:matieres,id',
        'professeur_id' => 'required|exists:professeurs,id',
        'classe_id'     => 'required|exists:classes,id',
        'salle_id'      => 'nullable|exists:salles,id',
    ]);

    $cour->update([
        'matiere_id'    => $request->matiere_id,
        'professeur_id' => $request->professeur_id,
        'classe_id'     => $request->classe_id,
        'salle_id'      => $request->salle_id,
    ]);

    return redirect()->route('admin.cours.index')
                     ->with('success', 'Cours mis à jour avec succès.');
}


    public function destroy(Cours $cours)
    {
        $cours->delete();

        return redirect()->route('admin.cours.index')
                         ->with('success', 'Cours supprimé avec succès.');
    }
}
