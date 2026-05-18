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


    public function dashboard()
{
    $professeur = auth()->user()->professeur;
    if (!$professeur) {
        abort(403);
    }

    $anneeActive = \App\Models\AnneeAcademique::where('active', true)->first();

    // ==================== MES COURS ====================
    $cours = $professeur->cours()
        ->with(['matiere', 'classe'])
        ->where('annee_academique_id', $anneeActive?->id)
        ->get();

    // ==================== EMPLOI DU TEMPS ====================
    $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.classe'])
        ->whereHas('cours', function ($q) use ($professeur, $anneeActive) {
            $q->where('professeur_id', $professeur->id)
              ->where('annee_academique_id', $anneeActive?->id);
        })
        ->orderByRaw("FIELD(jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi')")
        ->orderBy('heure_debut')
        ->get();

    // ==================== NOMBRE D'ÉTUDIANTS ====================
    $totalEtudiants = Etudiant::whereIn('classe_id', function($query) use ($professeur, $anneeActive) {
        $query->select('classe_id')
              ->from('cours')
              ->where('professeur_id', $professeur->id)
              ->where('annee_academique_id', $anneeActive?->id);
    })->count();

    return view('professeur.dashboard', compact(
        'cours',
        'emplois',
        'totalEtudiants'   // ← Ajout important
    ));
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
