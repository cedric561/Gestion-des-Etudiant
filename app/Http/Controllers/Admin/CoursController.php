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
        $cours = Cours::with(['matiere', 'professeur.user', 'classe', 'salle'])
                      ->latest()
                      ->paginate(15);
        return view('admin.cours.index', compact('cours'));
    }

    public function create()
    {
        $matieres = Matiere::orderBy('nom')->get();
        $professeurs = Professeur::with('user')->get();
        $classes = Classe::with('filiere')->get();
        $salles = Salle::all();
        $anneeActive = AnneeAcademique::where('active', true)->first();

        return view('admin.cours.create', compact(
            'matieres', 'professeurs', 'classes', 'salles', 'anneeActive'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matiere_id'    => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'classe_id'     => 'required|exists:classes,id',
            'salle_id'      => 'required|exists:salles,id',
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

    public function edit(Cours $cours)
    {
        $matieres = Matiere::orderBy('nom')->get();
        $professeurs = Professeur::with('user')->get();
        $classes = Classe::with('filiere')->get();
        $salles = Salle::all();

        return view('admin.cours.edit', compact('cours', 'matieres', 'professeurs', 'classes', 'salles'));
    }

    public function update(Request $request, Cours $cours)
    {
        $request->validate([
            'matiere_id'    => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'classe_id'     => 'required|exists:classes,id',
            'salle_id'      => 'required|exists:salles,id',
        ]);

        $cours->update($request->all());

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
