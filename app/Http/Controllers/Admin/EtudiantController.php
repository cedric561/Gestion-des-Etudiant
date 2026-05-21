<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\User;
use App\Models\Classe;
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


// ====================== LISTE DES ANNÉES ACADÉMIQUES ======================
public function indexByAnnee()
{
    $annees = AnneeAcademique::withCount('etudiants')  // Compte le nombre d'étudiants par année
                ->orderBy('libelle', 'desc')
                ->get();

    return view('admin.etudiants.by-annee', compact('annees'));
}

// ====================== ÉTUDIANTS D'UNE ANNÉE SPÉCIFIQUE ======================
public function etudiantsByAnnee(AnneeAcademique $annee)
{
    $etudiants = Etudiant::with(['user', 'classe', 'filiere'])
        ->where('annee_academique_id', $annee->id)
        ->latest()
        ->paginate(20);

    return view('admin.etudiants.show-by-annee', compact('annee', 'etudiants'));
}






    public function create()
{
    $classes = Classe::with('filiere')->get();
    $filieres = Filiere::all();

    $anneeActive = AnneeAcademique::where('active', true)->first();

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
        // Création du compte utilisateur
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'etudiant',
        ]);

        // Création du profil étudiant
        Etudiant::create([
            'user_id'              => $user->id,
            'classe_id'            => $request->classe_id,
            'filiere_id'           => Classe::find($request->classe_id)->filiere_id,
            'annee_academique_id'  => $anneeActive->id,   // ← Très important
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

    $notes = $etudiant->notes()
                      ->with(['cours.matiere'])
                      ->latest()
                      ->take(10)
                      ->get();

    $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.professeur.user', 'cours.salle'])
                ->whereHas('cours', function($q) use ($etudiant, $anneeActive) {
                    $q->where('classe_id', $etudiant->classe_id)
                      ->where('annee_academique_id', $anneeActive?->id);
                })
                ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                ->orderBy('heure_debut')
                ->get();

    $coursCetteSemaine = EmploiDuTemps::whereHas('cours', function($q) use ($etudiant, $anneeActive) {
        $q->where('classe_id', $etudiant->classe_id)
          ->where('annee_academique_id', $anneeActive?->id);
    })
    ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
    ->count();

    $prochainCours = EmploiDuTemps::with(['cours.matiere', 'cours.salle'])
        ->whereHas('cours', function($q) use ($etudiant, $anneeActive) {
            $q->where('classe_id', $etudiant->classe_id)
              ->where('annee_academique_id', $anneeActive?->id);
        })
        ->where('jour', '>=', Carbon::now()->locale('fr')->isoFormat('dddd'))
        ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
        ->orderBy('heure_debut')
        ->first();

    return view('etudiant.dashboard', compact(
        'notes',
        'emplois',
        'coursCetteSemaine',
        'prochainCours'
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
        $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.professeur.user', 'cours.salle'])
                    ->whereHas('cours', function($q) use ($etudiant) {
                        $q->where('classe_id', $etudiant->classe_id)
                          ->where('annee_academique_id', $etudiant->annee_academique_id);
                    })
                    ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                    ->orderBy('heure_debut')
                    ->get();

        return view('etudiant.emploi.index', compact('emplois'));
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
}
