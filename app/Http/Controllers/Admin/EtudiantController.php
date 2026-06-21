<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EtudiantsImport;
use App\Models\Etudiant;
use App\Models\User;
use App\Models\Classe;
use App\Models\Creneau;
use App\Models\Matiere;
use App\Models\Filiere;
use App\Models\AnneeAcademique;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class EtudiantController extends Controller
{
    public function index()
    {
        $classes = Classe::with('filiere')->get();
        $selectedClasse = request('classe_id');

        $etudiants = Etudiant::with(['user', 'classe', 'filiere'])
            ->when($selectedClasse, function($query) use ($selectedClasse) {
                $query->where('classe_id', $selectedClasse);
            })
            ->latest()
            ->paginate(15);

        return view('admin.etudiants.index', compact('etudiants', 'classes', 'selectedClasse'));
    }

    public function indexByAnnee()
    {
        $annees = AnneeAcademique::withCount('etudiants')
                    ->latest()
                    ->get();

        return view('admin.etudiants.by-annee', compact('annees'));
    }

    public function classesByAnnee(AnneeAcademique $annee)
    {
        $classes = Classe::with(['filiere'])
            ->where('annee_academique_id', $annee->id)
            ->withCount('etudiants')
            ->get();

        $filteredClasses = null;
        if (request('classe_id')) {
            $filteredClasses = $classes->where('id', request('classe_id'));
        }

        return view('admin.etudiants.classes-by-annee', compact('annee', 'classes','filteredClasses'));
    }

    public function etudiantsByClasse(Classe $classe)
    {
        $etudiants = Etudiant::with(['user', 'filiere'])
            ->where('classe_id', $classe->id)
            ->latest()
            ->paginate(20);

        return view('admin.etudiants.show-by-classe', compact('classe', 'etudiants'));
    }

    public function create()
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    // Filtrer les classes par l'année académique active
    $classes = Classe::with('filiere')
        ->where('annee_academique_id', $anneeActive?->id)
        ->get();

    $filieres = Filiere::all();

    return view('admin.etudiants.create', compact('classes', 'filieres', 'anneeActive'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'classe_id'  => 'required|exists:classes,id',
        ]);

        $anneeActive = AnneeAcademique::where('active', true)->first();
        if (!$anneeActive) {
            return back()->withErrors(['error' => 'Aucune année académique active trouvée.']);
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'etudiant',
            ]);

            Etudiant::create([
                'user_id'              => $user->id,
                'classe_id'            => $request->classe_id,
                'filiere_id'           => Classe::find($request->classe_id)->filiere_id,
                'annee_academique_id'  => $anneeActive->id,
                'matricule'            => $this->generateMatricule(Classe::find($request->classe_id)),
            ]);

            DB::commit();
            return redirect()->route('admin.etudiants.index')
                             ->with('success', 'Étudiant ajouté avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de l\'ajout : ' . $e->getMessage()]);
        }
    }
public function dashboard()
{
    $etudiant = auth()->user()->etudiant;
    if (!$etudiant) {
        abort(403);
    }

    $anneeActive = AnneeAcademique::where('active', true)->first();

    // Dernières notes
    $notes = $etudiant->notes()
                      ->with(['evaluation.cours.matiere'])
                      ->latest()
                      ->take(10)
                      ->get();

    // Emploi du temps
    $creneaux = Creneau::with(['emploiDuTemps', 'matiere', 'classe', 'salle'])
        ->whereHas('emploiDuTemps', function ($query) use ($etudiant, $anneeActive) {
            $query->where('classe_id', $etudiant->classe_id)
                  ->where('annee_academique_id', $anneeActive?->id)
                  ->where('is_active', true);
        })
        ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
        ->orderBy('heure_debut')
        ->get();

    // Prochain cours
    $prochainCours = $creneaux->first();   // Simplifié

    // Nombre de matières
    $matieresCount = Matiere::whereHas('cours', function($q) use ($etudiant, $anneeActive) {
        $q->where('classe_id', $etudiant->classe_id)
          ->where('annee_academique_id', $anneeActive?->id);
    })->count();

    return view('etudiant.dashboard', compact(
        'notes',
        'creneaux',
        'prochainCours',
        'matieresCount'
    ));
}

    public function mesNotes()
    {
        $etudiant = auth()->user()->etudiant;
        $notes = $etudiant->notes()
                          ->with(['cours.matiere', 'cours.classe'])
                          ->latest()
                          ->paginate(15);

        return view('etudiant.notes.index', compact('notes'));
    }

public function emploiDuTemps()
{
    $etudiant = auth()->user()->etudiant;

    if (!$etudiant) {
        abort(403, 'Accès refusé.');
    }

    $anneeActive = AnneeAcademique::where('active', true)->first();

    $creneaux = Creneau::with([
                    'emploiDuTemps',
                    'matiere',
                    'salle'          // ← Très important
                ])
        ->whereHas('emploiDuTemps', function ($query) use ($etudiant, $anneeActive) {
            $query->where('classe_id', $etudiant->classe_id)
                  ->where('annee_academique_id', $anneeActive?->id)
                  ->where('is_active', true);
        })
        ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
        ->orderBy('heure_debut')
        ->get();

    return view('etudiant.emploi-du-temps', compact('creneaux'));
}

    private function generateMatricule($classe)
    {
        $classCode = strtoupper($classe->niveau ?? $classe->nom);
        $lastEtudiant = Etudiant::where('matricule', 'LIKE', '%-' . $classCode)
                                ->orderBy('matricule', 'desc')
                                ->first();

        if ($lastEtudiant) {
            $lastNumber = (int) substr($lastEtudiant->matricule, 0, strpos($lastEtudiant->matricule, '-'));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 10000;
        }

        return $newNumber . '-' . $classCode;
    }

    public function destroy(Etudiant $etudiant)
    {
        $etudiant->user->delete();
        $etudiant->delete();
        return back()->with('success', 'Étudiant supprimé avec succès.');
    }





public function edit(Etudiant $etudiant)
{
    $classes = Classe::with('filiere')->get();
    $filieres = Filiere::all();
    $anneeActive = AnneeAcademique::where('active', true)->first();

    return view('admin.etudiants.edit', compact('etudiant', 'classes', 'filieres', 'anneeActive'));
}

public function update(Request $request, Etudiant $etudiant)
{
    $request->validate([
        'name'         => 'required|string|max:255',
        'email'        => 'required|email|unique:users,email,' . $etudiant->user_id,
        'classe_id'    => 'required|exists:classes,id',
        'password'     => 'nullable|string|min:6',
    ]);

    // Mise à jour de l'utilisateur
    $etudiant->user->update([
        'name'  => $request->name,
        'email' => $request->email,
    ]);

    // Mise à jour du profil étudiant
    $etudiant->update([
        'classe_id' => $request->classe_id,
    ]);

    // Mise à jour du mot de passe si fourni
    if ($request->filled('password')) {
        $etudiant->user->update([
            'password' => Hash::make($request->password),
        ]);
    }

    return redirect()->route('admin.etudiants.index')
                     ->with('success', 'Étudiant mis à jour avec succès.');
}






/**
 * Afficher le formulaire d'import
 */
public function importForm()
{
    $classes = Classe::with('filiere')->get();
    $filieres = Filiere::all();

    return view('admin.etudiants.import', compact('classes', 'filieres'));
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt,xlsx,xls|max:10240',
    ]);

    Excel::import(new EtudiantsImport, $request->file('file'));

    return redirect()->route('admin.etudiants.index')
                     ->with('success', 'Importation terminée avec succès !');
}
}
