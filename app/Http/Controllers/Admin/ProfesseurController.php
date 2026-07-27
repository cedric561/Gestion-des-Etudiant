<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProfesseursImport;
use App\Models\Professeur;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Creneau;
use App\Models\Evaluation;
use App\Models\Note;
use App\Models\Cours;
use App\Models\EmploiDuTemps;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use App\Models\Classe;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ProfesseurController extends Controller
{
    public function index()
    {
        $specialites = Professeur::select('specialite')
                        ->distinct()
                        ->pluck('specialite')
                        ->filter();

        $selectedSpecialite = request('specialite');

        $professeurs = Professeur::with('user')
            ->when($selectedSpecialite, function($query) use ($selectedSpecialite) {
                $query->where('specialite', $selectedSpecialite);
            })
            ->latest()
            ->paginate(15);

        return view('admin.professeurs.index', compact('professeurs', 'specialites', 'selectedSpecialite'));
    }




    public function etudiantsByClasse(Classe $classe)
{
    $professeur = auth()->user()->professeur;

    // Vérification de sécurité : le prof enseigne-t-il dans cette classe ?
    $enseigne = \App\Models\Cours::where('classe_id', $classe->id)
                ->where('professeur_id', $professeur->id)
                ->exists();

    if (!$enseigne) {
        abort(403, 'Vous n\'enseignez pas dans cette classe.');
    }

    $notes = Note::with(['etudiant.user', 'evaluation'])
             ->whereHas('evaluation.cours', function($q) use ($classe) {
                 $q->where('classe_id', $classe->id);
             })
             ->get();

    $etudiants = Etudiant::with(['user', 'filiere'])
        ->where('classe_id', $classe->id)
        ->latest()
        ->paginate(20);


        $evaluations = Evaluation::whereHas('cours', function($query) use ($classe) {
        $query->where('classe_id', $classe->id);
    })
    ->with(['cours.matiere'])
    ->latest()
    ->get();

    $cours = Cours::with(['matiere', 'classe'])
    ->where('classe_id', $classe->id)
    ->get();

    return view('professeur.etudiants.show-by-classe', compact('classe', 'etudiants','evaluations','cours','notes'));
}












    public function create()
    {
        return view('admin.professeurs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'specialite'  => 'required|string|max:255',
            'telephone'   => 'nullable|string|max:20',
            'adresse'     => 'nullable|string',
            'password'    => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'professeur',
            ]);

            Professeur::create([
                'user_id'    => $user->id,
                'specialite' => $data['specialite'],
                'telephone'  => $data['telephone'],
                'adresse'    => $data['adresse'],
            ]);
        });

        return redirect()
            ->route('admin.professeurs.index')
            ->with('success', 'Professeur ajouté avec succès.');
    }





    public function edit(Professeur $professeur)
{
    return view('admin.professeurs.edit', compact('professeur'));
}

    public function update(Request $request, Professeur $professeur)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $professeur->user_id,
            'specialite' => 'required|string|max:255',
            'telephone'  => 'nullable|string|max:20',
            'adresse'    => 'nullable|string',
        ]);

        $professeur->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $professeur->update([
            'specialite' => $request->specialite,
            'telephone'  => $request->telephone,
            'adresse'    => $request->adresse,
        ]);

        return redirect()->route('admin.professeurs.index')
                         ->with('success', 'Professeur mis à jour avec succès.');
    }

    public function destroy(Professeur $professeur)
    {
        $professeur->user->delete();
        $professeur->delete();

        return redirect()->route('admin.professeurs.index')
                         ->with('success', 'Professeur supprimé avec succès.');
    }

    // ====================== ESPACE PROFESSEUR ======================

public function dashboard()
{
    $professeur = auth()->user()->professeur;

    if (!$professeur) {
        abort(403);
    }

    $anneeActive = AnneeAcademique::where('active', true)->first();

    // Mes Cours
    $cours = $professeur->cours()
        ->with(['matiere', 'classe'])
        ->where('annee_academique_id', $anneeActive?->id)
        ->get();

    // Emploi du Temps
    $emplois = Creneau::with(['emploiDuTemps', 'matiere', 'salle'])
        ->whereHas('emploiDuTemps', function ($query) use ($professeur, $anneeActive) {
            $query->where('professeur_id', $professeur->id)
                  ->where('annee_academique_id', $anneeActive?->id)
                  ->where('is_active', true);
        })
        ->get();

    $totalEtudiants = Etudiant::whereIn('classe_id', function($query) use ($professeur, $anneeActive) {
        $query->select('classe_id')
              ->from('cours')
              ->where('professeur_id', $professeur->id)
              ->where('annee_academique_id', $anneeActive?->id);
    })->count();

 $evaluations = Evaluation::with(['cours.matiere', 'cours.classe'])
        ->whereHas('cours', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id);
        })
        ->orderBy('date_evaluation', 'desc')
        ->get();

    return view('professeur.dashboard', compact(
        'cours',
        'emplois',
        'evaluations',
        'totalEtudiants',

    ));
}

    public function mesEtudiants()
{
    $professeur = auth()->user()->professeur;
    if (!$professeur) {
        abort(403);
    }

    $anneeActive = AnneeAcademique::where('active', true)->first();

    $classes = Classe::with(['filiere'])
        ->whereIn('id', function($query) use ($professeur, $anneeActive) {
            $query->select('classe_id')
                  ->from('cours')
                  ->where('professeur_id', $professeur->id)
                  ->where('annee_academique_id', $anneeActive?->id);
        })
        ->withCount('etudiants')
        ->get();

    return view('professeur.etudiants.index', compact('classes'));
}

    public function mesCours()
    {
        $professeur = auth()->user()->professeur;
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $cours = $professeur->cours()
            ->with(['matiere', 'classe', 'salle'])
            ->where('annee_academique_id', $anneeActive?->id)
            ->get();

        return view('professeur.cours.index', compact('cours'));
    }
public function emploiDuTemps()
{
    $professeur = auth()->user()->professeur;

    if (!$professeur) {
        abort(403);
    }

    $anneeActive = \App\Models\AnneeAcademique::where('active', true)->first();

    $creneaux = \App\Models\Creneau::with(['matiere', 'emploiDuTemps.classe'])
        ->where('professeur_id', $professeur->id)
        ->whereHas('emploiDuTemps', function ($query) use ($anneeActive) {
            $query->where('annee_academique_id', $anneeActive?->id)
                  ->where('is_active', true);
        })
        ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
        ->orderBy('heure_debut')
        ->get();

    $emplois = $creneaux;

    return view('professeur.emploi.index', compact('emplois'));
}

public function importForm()
    {
        return view('admin.professeurs.import');
    }

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt,xlsx,xls|max:10240',
    ]);

    Excel::import(new ProfesseursImport, $request->file('file'));

    return redirect()->route('admin.professeurs.index')
                     ->with('success', 'Importation des professeurs terminée avec succès !');
}
}
