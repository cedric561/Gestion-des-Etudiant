<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\User;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\EmploiDuTemps;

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
        'name'            => 'required|string|max:255',
        'email'           => 'required|email|unique:users,email',
        'date_naissance'  => 'nullable|date',
        'telephone'       => 'nullable|string',
        'adresse'         => 'nullable|string',
        'classe_id'       => 'required|exists:classes,id',
    ]);

    $classe = Classe::findOrFail($request->classe_id);
    $anneeActive = AnneeAcademique::where('active', true)->first();

    DB::beginTransaction();
    try {
        // Génération du matricule au format : 34487-M2
        $matricule = $this->generateMatricule($classe);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make('password123'),
            'role'     => 'etudiant',
        ]);

        Etudiant::create([
            'user_id'              => $user->id,
            'classe_id'            => $request->classe_id,
            'filiere_id'           => $classe->filiere_id,
            'annee_academique_id'  => $anneeActive?->id,
            'matricule'            => $matricule,
            'date_naissance'       => $request->date_naissance,
            'telephone'            => $request->telephone,
            'adresse'              => $request->adresse,
        ]);

        DB::commit();

        return redirect()->route('admin.etudiants.index')
                         ->with('success', "Étudiant créé avec succès. Matricule : $matricule");

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Erreur lors de la création.']);
    }
}

    public function edit(Etudiant $etudiant)
    {
        $classes = Classe::all();
        return view('admin.etudiants.edit', compact('etudiant', 'classes'));
    }


    public function destroy(Etudiant $etudiant)
    {
        $etudiant->user->delete();
        $etudiant->delete();

        return redirect()->route('admin.etudiants.index')
                         ->with('success', 'Étudiant supprimé avec succès.');
    }



        // === DASHBOARD ÉTUDIANT ===
    public function dashboard()
    {
        $etudiant = auth()->user()->etudiant;

        if (!$etudiant) {
            abort(403);
        }

        $notes = $etudiant->notes()
                          ->with(['cours.matiere'])
                          ->latest()
                          ->get();

        $emplois = \App\Models\EmploiDuTemps::with(['cours.matiere', 'cours.professeur.user'])
                    ->whereHas('cours', function($q) use ($etudiant) {
                        $q->where('classe_id', $etudiant->classe_id)
                          ->where('annee_academique_id', $etudiant->annee_academique_id);
                    })
                    ->get();

        return view('etudiant.dashboard', compact('notes', 'emplois'));
    }





    /**
     * Mes Notes
     */
    public function mesNotes()
    {
        $etudiant = auth()->user()->etudiant;

        $notes = $etudiant->notes()
                          ->with(['cours.matiere', 'cours.classe'])
                          ->latest()
                          ->paginate(15);

        return view('etudiant.notes.index', compact('notes'));
    }

    /**
     * Emploi du Temps
     */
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
     * Mes Matières
     */
    public function mesMatieres()
    {
        $etudiant = auth()->user()->etudiant;

        $matieres = \App\Models\Matiere::whereHas('cours', function($q) use ($etudiant) {
                        $q->where('classe_id', $etudiant->classe_id)
                          ->where('annee_academique_id', $etudiant->annee_academique_id);
                    })
                    ->get();

        return view('etudiant.matieres.index', compact('matieres'));
    }

    /**
     * Mes Informations Personnelles
     */
    public function mesInformations()
    {
        $etudiant = auth()->user()->etudiant;

        return view('etudiant.informations.index', compact('etudiant'));
    }

    /**
 * Génère un matricule au format : XXXXX-M2
 */
private function generateMatricule($classe)
{
    // Extraire le code de la classe (ex: M2, L1, BTS1, IDA, etc.)
    $classCode = strtoupper($classe->niveau); // ou $classe->nom si tu veux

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
