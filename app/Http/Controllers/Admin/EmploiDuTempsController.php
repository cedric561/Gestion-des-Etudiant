<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Cours;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    // ====================== LISTE DES CLASSES ======================
    public function index()
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $classes = Classe::with(['filiere'])
            ->where('annee_academique_id', $anneeActive?->id)
            ->get();

        return view('admin.emplois.index', compact('classes'));
    }

    // ====================== EMPLOI DU TEMPS D'UNE CLASSE ======================
    public function showByClasse(Classe $classe)
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $emplois = EmploiDuTemps::with([
                        'cours.matiere',
                        'cours.professeur.user',
                        'cours.salle'
                    ])
                    ->whereHas('cours', function($query) use ($classe, $anneeActive) {
                        $query->where('classe_id', $classe->id)
                              ->where('annee_academique_id', $anneeActive?->id);
                    })
                    ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                    ->orderBy('heure_debut')
                    ->get();

        return view('admin.emplois.by-classe', compact('classe', 'emplois'));
    }
public function create()
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    // Filtrer les cours par l'année académique active
    $cours = Cours::with(['matiere', 'classe', 'professeur.user'])
        ->where('annee_academique_id', $anneeActive?->id)
        ->get();

    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

    return view('admin.emplois.create', compact('cours', 'jours', 'anneeActive'));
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



