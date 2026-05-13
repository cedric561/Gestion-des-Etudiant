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
        $etudiants = Etudiant::with(['user', 'classe', 'filiere'])
                            ->latest()
                            ->paginate(15);
        return view('admin.etudiants.index', compact('etudiants'));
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
            'classe_id'  => 'required|exists:classes,id',
            'password'   => 'required|string|min:6',
        ]);

        $classe = Classe::findOrFail($request->classe_id);
        $anneeActive = AnneeAcademique::where('active', true)->first();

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
                'filiere_id'           => $classe->filiere_id,
                'annee_academique_id'  => $anneeActive?->id,
                'matricule'            => $this->generateMatricule($classe),
            ]);

            DB::commit();

            return redirect()->route('admin.etudiants.index')
                             ->with('success', "Étudiant créé avec succès !
                             Email : {$request->email} | Mot de passe : {$request->password}");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // ====================== DASHBOARD ÉTUDIANT ======================
    public function dashboard()
{
    $etudiant = auth()->user()->etudiant;

    if (!$etudiant) {
        abort(403);
    }

    $anneeActive = AnneeAcademique::where('active', true)->first();

    // Dernières notes
    $notes = $etudiant->notes()
                      ->with(['cours.matiere'])
                      ->latest()
                      ->take(10)
                      ->get();

    // Emploi du temps complet
    $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.professeur.user', 'cours.salle'])
                ->whereHas('cours', function($q) use ($etudiant, $anneeActive) {
                    $q->where('classe_id', $etudiant->classe_id)
                      ->where('annee_academique_id', $anneeActive?->id);
                })
                ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
                ->orderBy('heure_debut')
                ->get();

    // Nombre de cours cette semaine
    $coursCetteSemaine = EmploiDuTemps::whereHas('cours', function($q) use ($etudiant, $anneeActive) {
        $q->where('classe_id', $etudiant->classe_id)
          ->where('annee_academique_id', $anneeActive?->id);
    })
    ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
    ->count();

    // Prochain cours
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

    /**
     * Génère un matricule au format : XXXXX-M2
     */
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
}
