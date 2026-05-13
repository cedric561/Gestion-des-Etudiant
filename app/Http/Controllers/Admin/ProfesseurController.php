<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class ProfesseurController extends Controller
{
    // ====================== ADMINISTRATION ======================
    public function index()
    {
        $professeurs = Professeur::with('user')->latest()->paginate(15);
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        return view('admin.professeurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'specialite'  => 'required|string|max:255',
            'telephone'   => 'nullable|string|max:20',
            'adresse'     => 'nullable|string',
            'password'    => 'required|string|min:8',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'professeur',
            ]);

            Professeur::create([
                'user_id'    => $user->id,
                'specialite' => $request->specialite,
                'telephone'  => $request->telephone,
                'adresse'    => $request->adresse,
            ]);

            DB::commit();

            return redirect()->route('admin.professeurs.index')
                             ->with('success', 'Professeur ajouté avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création du professeur.']);
        }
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

        $anneeActive = \App\Models\AnneeAcademique::where('active', true)->first();

        $cours = $professeur->cours()
            ->with(['matiere', 'classe'])
            ->where('annee_academique_id', $anneeActive?->id)
            ->get();

        $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.classe'])
            ->whereHas('cours', function($q) use ($professeur, $anneeActive) {
                $q->where('professeur_id', $professeur->id)
                  ->where('annee_academique_id', $anneeActive?->id);
            })
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get();

        return view('professeur.dashboard', compact('cours', 'emplois'));
    }

    public function mesEtudiants()
    {
        $professeur = auth()->user()->professeur;

        if (!$professeur) {
            abort(403);
        }

        $etudiants = Etudiant::with(['user', 'classe.filiere'])
            ->whereIn('classe_id', function($query) use ($professeur) {
                $query->select('classe_id')
                      ->from('cours')
                      ->where('professeur_id', $professeur->id)
                      ->where('annee_academique_id',
                          \App\Models\AnneeAcademique::where('active', true)->first()?->id);
            })
            ->latest()
            ->paginate(15);

        return view('professeur.etudiants.index', compact('etudiants'));
    }

    public function mesCours()
    {
        $professeur = auth()->user()->professeur;

        $cours = $professeur->cours()
            ->with(['matiere', 'classe', 'salle'])
            ->where('annee_academique_id',
                \App\Models\AnneeAcademique::where('active', true)->first()?->id)
            ->get();

        return view('professeur.cours.index', compact('cours'));
    }

    public function emploiDuTemps()
    {
        $professeur = auth()->user()->professeur;

        $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.classe', 'cours.salle'])
            ->whereHas('cours', function($q) use ($professeur) {
                $q->where('professeur_id', $professeur->id)
                  ->where('annee_academique_id',
                      \App\Models\AnneeAcademique::where('active', true)->first()?->id);
            })
            ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
            ->orderBy('heure_debut')
            ->get();

        return view('professeur.emploi.index', compact('emplois'));
    }
}
