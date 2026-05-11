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
            'matricule'       => 'required|string|unique:etudiants,matricule',
            'date_naissance'  => 'nullable|date',
            'telephone'       => 'nullable|string',
            'adresse'         => 'nullable|string',
            'classe_id'       => 'required|exists:classes,id',
        ]);

        $anneeActive = AnneeAcademique::where('active', true)->first();
        $classe = Classe::findOrFail($request->classe_id);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make('password'), // Mot de passe par défaut (à changer plus tard)
                'role'     => 'etudiant',
            ]);

            Etudiant::create([
                'user_id'              => $user->id,
                'classe_id'            => $request->classe_id,
                'filiere_id'           => $classe->filiere_id,
                'annee_academique_id'  => $anneeActive?->id,
                'matricule'            => $request->matricule,
                'date_naissance'       => $request->date_naissance,
                'telephone'            => $request->telephone,
                'password'            => $request->password,
                'adresse'              => $request->adresse,
            ]);

            DB::commit();

            return redirect()->route('admin.etudiants.index')
                             ->with('success', 'Étudiant ajouté avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création de l\'étudiant.']);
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
}
