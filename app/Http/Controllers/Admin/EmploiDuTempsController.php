<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Cours;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
  public function index()
{
    $anneeActive = \App\Models\AnneeAcademique::where('active', true)->first();
    $classes = \App\Models\Classe::all();

    $selectedClasse = request('classe_id');

    $emplois = EmploiDuTemps::with([
                    'cours.matiere',
                    'cours.professeur.user',
                    'cours.classe',
                    'cours.salle'
                ])
                ->whereHas('cours', function ($query) use ($anneeActive, $selectedClasse) {
                    $query->where('annee_academique_id', $anneeActive?->id);
                    
                    if ($selectedClasse) {
                        $query->where('classe_id', $selectedClasse);
                    }
                })
                ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                ->orderBy('heure_debut')
                ->paginate(15);

    return view('admin.emplois.index', compact('emplois', 'classes', 'selectedClasse'));
}
    public function create()
    {
        $cours = Cours::with(['matiere', 'professeur.user', 'classe'])->get();
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return view('admin.emplois.create', compact('cours', 'jours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'jour'        => 'required|string',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin'   => 'required|date_format:H:i|after:heure_debut',
        ]);

        EmploiDuTemps::create($request->all());

        return redirect()->route('admin.emplois.index')
                         ->with('success', 'Horaire ajouté avec succès.');
    }



    public function update(Request $request, EmploiDuTemps $emploi)
    {
        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'jour'        => 'required|string',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin'   => 'required|date_format:H:i|after:heure_debut',
        ]);

        $emploi->update($request->all());

        return redirect()->route('admin.emplois.index')
                         ->with('success', 'Horaire mis à jour avec succès.');
    }

    public function destroy(EmploiDuTemps $emploi)
    {
        $emploi->delete();

        return redirect()->route('admin.emplois.index')
                         ->with('success', 'Horaire supprimé avec succès.');
    }
}
