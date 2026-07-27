<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Cours;
use App\Models\Classe;
use App\Models\Professeur;
use App\Models\Salle;
use App\Models\Matiere;
use App\Models\AnneeAcademique;
use App\Models\Creneau;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    // ====================== LISTE DES CLASSES ======================
   public function index()
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    $classes = Classe::with(['filiere', 'anneeAcademique'])
        ->where('annee_academique_id', $anneeActive?->id)
        ->get();

    // === FILTRAGE ===
    $filteredClasses = null;

    if (request('classe_id')) {
        $filteredClasses = $classes->where('id', request('classe_id'));
    }

    return view('admin.emplois.index', compact('classes', 'filteredClasses'));
}

    public function showByClasse1(){
        return view('admin.emplois.show-by-classe');
    }

   public function showByClasse(Classe $classe)
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    $emplois = EmploiDuTemps::where('classe_id', $classe->id)
    ->where('annee_academique_id', $anneeActive?->id)
    ->orderBy('created_at', 'desc')
    ->get();

    return view('admin.emplois.show-by-classe', compact('classe', 'emplois'));
}

    // ====================== CRÉATION DE COUVERTURE ======================
    public function couvertureCreate()
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();
        $classes = Classe::where('annee_academique_id', $anneeActive?->id)->get();

        return view('admin.emplois.couverture-create', compact('classes'));
    }

   public function couvertureStore(Request $request)
{
    $request->validate([
        'classe_id' => 'required|exists:classes,id',
        'date'      => 'required|date',
    ]);

    $anneeActive = AnneeAcademique::where('active', true)->first();

    // Compter le nombre de couvertures pour cette classe
    $count = EmploiDuTemps::where('classe_id', $request->classe_id)
                          ->where('annee_academique_id', $anneeActive?->id)
                          ->count();

    $titre = "Semaine " . ($count + 1);

    EmploiDuTemps::create([
        'classe_id'           => $request->classe_id,
        'titre'               => $titre,
        'date'                => $request->date,
        'description'         => null,
        'is_active'           => false,
        'annee_academique_id' => $anneeActive?->id,
    ]);

    return redirect()->route('admin.emplois.show-by-classe', $request->classe_id)
                     ->with('success', 'Couverture "' . $titre . '" créée avec succès !');
}


public function create()
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    $classes   = Classe::where('annee_academique_id', $anneeActive?->id)->get();
    $matieres  = Matiere::all();
    $professeurs = Professeur::with('user')->get();   // ← Ajout important
    $salles    = Salle::all();
    $jours     = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

    $emploiId  = request('emploi_id');
    $emploi    = $emploiId ? EmploiDuTemps::find($emploiId) : null;

    return view('admin.emplois.create', compact(
        'classes', 'matieres', 'professeurs', 'salles', 'jours', 'emploi'
    ));
}
// public function store(Request $request)
// {
//     $request->validate([
//         'classe_id'     => 'required|exists:classes,id',
//         'matiere_id'    => 'required|exists:matieres,id',
//         'salle_id'      => 'required|exists:salles,id',
//         'jour'          => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
//         'heure_debut'   => 'required|date_format:H:i',
//         'heure_fin'     => 'required|date_format:H:i|after:heure_debut',
//         'emploi_id'     => 'nullable|exists:emplois_du_temps,id',
//     ]);

//     $anneeActive = AnneeAcademique::where('active', true)->first();

//     // Récupérer la bonne couverture (emploi du temps)
//     if ($request->filled('emploi_id')) {
//         $emploi = EmploiDuTemps::findOrFail($request->emploi_id);
//     } else {
//         $emploi = EmploiDuTemps::where('classe_id', $request->classe_id)
//                                ->where('annee_academique_id', $anneeActive?->id)
//                                ->latest()
//                                ->first();
//     }

//     if (!$emploi) {
//         return back()->withErrors(['error' => 'Aucune couverture trouvée pour cette classe.']);
//     }

//     // Récupérer le cours pour avoir le professeur
//     $cours = Cours::where('classe_id', $request->classe_id)
//                   ->where('matiere_id', $request->matiere_id)
//                   ->where('annee_academique_id', $anneeActive?->id)
//                   ->first();

//     if (!$cours) {
//         return back()->withErrors(['error' => 'Aucun cours trouvé pour cette matière dans cette classe.']);
//     }

//     // Création du créneau avec la salle
//     Creneau::create([
//         'emploi_du_temps_id' => $emploi->id,
//         'matiere_id'         => $request->matiere_id,
//         'salle_id'           => $request->salle_id,           // ← Ajout important
//         'professeur_id'      => $cours->professeur_id,
//         'jour'               => $request->jour,
//         'heure_debut'        => $request->heure_debut,
//         'heure_fin'          => $request->heure_fin,
//     ]);
//     dd([
//         'creneau_cree'       => $creneau->toArray(),
//         'salle_id_saisi'     => $request->salle_id,
//         'salle_trouvee'      => $creneau->salle ? $creneau->salle->nom : 'NULL',
//         'emploi_id'          => $request->emploi_id,
//     ]);

//     return redirect()->route('admin.emplois.timetable', $emploi->id)
//                      ->with('success', 'Créneau ajouté avec succès.');


// public function store(Request $request)
// {
//     $request->validate([
//         'emploi_id'      => 'required|exists:emplois_du_temps,id',
//         'matiere_id'     => 'required|exists:matieres,id',
//         'professeur_id'  => 'required|exists:professeurs,id',   // ← Nouveau
//         'salle_id'       => 'required|exists:salles,id',
//         'jour'           => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
//         'heure_debut'    => 'required|date_format:H:i',
//         'heure_fin'      => 'required|date_format:H:i|after:heure_debut',
//     ]);

//     $emploi = EmploiDuTemps::findOrFail($request->emploi_id);

//     Creneau::create([
//         'emploi_du_temps_id' => $emploi->id,
//         'matiere_id'         => $request->matiere_id,
//         'professeur_id'      => $request->professeur_id,        // ← Utilisé directement
//         'salle_id'           => $request->salle_id,
//         'jour'               => $request->jour,
//         'heure_debut'        => $request->heure_debut,
//         'heure_fin'          => $request->heure_fin,
//     ]);

//     return redirect()->route('admin.emplois.timetable', $emploi->id)
//                      ->with('success', 'Créneau ajouté avec succès !');
// }

public function store(Request $request)
{
      // ← Décommente cette ligne si tu veux tester

    try {
        $request->validate([
            'emploi_id'      => 'required|exists:emplois_du_temps,id',
            'matiere_id'     => 'required|exists:matieres,id',
            'professeur_id'  => 'required|exists:professeurs,id',
            'salle_id'       => 'required|exists:salles,id',
            'jour'           => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut'    => 'required|date_format:H:i',
            'heure_fin'      => 'required|date_format:H:i|after:heure_debut',
        ]);

        $emploi = EmploiDuTemps::findOrFail($request->emploi_id);

        Creneau::create([
            'emploi_du_temps_id' => $emploi->id,
            'matiere_id'         => $request->matiere_id,
            'professeur_id'      => $request->professeur_id,
            'salle_id'           => $request->salle_id,
            'jour'               => $request->jour,
            'heure_debut'        => $request->heure_debut,
            'heure_fin'          => $request->heure_fin,
        ]);

        return redirect()->route('admin.emplois.timetable', $emploi->id)
                         ->with('success', '✅ Créneau ajouté avec succès !');

    } catch (\Exception $e) {
        return back()->with('error', '❌ Erreur : ' . $e->getMessage());
    }
}



// Afficher le formulaire de modification
public function editCreneau(Creneau $creneau)
{
    $matieres = Matiere::all();
    $professeurs = Professeur::with('user')->get();
    $salles = Salle::all();
    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

    return view('admin.emplois.creneau-edit', compact('creneau', 'matieres', 'professeurs', 'salles', 'jours'));
}

public function updateCreneau(Request $request, Creneau $creneau)
{
    $request->validate([
        'matiere_id'    => 'required|exists:matieres,id',
        'professeur_id' => 'required|exists:professeurs,id',
        'salle_id'      => 'required|exists:salles,id',
        'jour'          => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
        'heure_debut'   => 'required|date_format:H:i',
        'heure_fin'     => 'required|date_format:H:i|after:heure_debut',
    ]);

    $creneau->update([
        'matiere_id'    => $request->matiere_id,
        'professeur_id' => $request->professeur_id,
        'salle_id'      => $request->salle_id,
        'jour'          => $request->jour,
        'heure_debut'   => $request->heure_debut,
        'heure_fin'     => $request->heure_fin,
    ]);

    return redirect()
        ->route('admin.emplois.timetable', $creneau->emploi_du_temps_id)
        ->with('success', '✅ Créneau modifié avec succès !');
}


// ====================== AFFICHAGE DU TIMETABLE (GRILLE) ======================
public function timetable(EmploiDuTemps $emploi)
{
    $classe = $emploi->classe;

    $creneaux = $emploi->creneaux()->with('matiere')
                ->orderByRaw("FIELD(jour, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi')")
                ->orderBy('heure_debut')
                ->get();

    return view('admin.emplois.timetable', compact('emploi', 'classe', 'creneaux'));
}

// ====================== SUPPRESSION ======================
public function destroy(EmploiDuTemps $emploi)
{
    $emploi->delete();
    return back()->with('success', 'Couverture supprimée avec succès.');
}


public function activate(EmploiDuTemps $emploi)
{
    // Désactiver tous les autres emplois de la même classe
    EmploiDuTemps::where('classe_id', $emploi->classe_id)
        ->where('id', '!=', $emploi->id)
        ->update(['is_active' => false]);

    // Activer celui-ci
    $emploi->update(['is_active' => true]);

    return back()->with('success', 'Cet emploi du temps a été activé avec succès.');
}
}
