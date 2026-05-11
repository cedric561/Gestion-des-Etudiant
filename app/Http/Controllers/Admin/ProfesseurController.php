<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\User;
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

            // Création du profil professeur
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
        $professeur->user->delete(); // Supprime aussi l'utilisateur lié
        $professeur->delete();

        return redirect()->route('admin.professeurs.index')
                         ->with('success', 'Professeur supprimé avec succès.');
    }



        // === DASHBOARD PROFESSEUR ===
    public function dashboard()
    {
        $professeur = auth()->user()->professeur;

        if (!$professeur) {
            abort(403);
        }

        $cours = $professeur->cours()
                            ->with(['matiere', 'classe'])
                            ->where('annee_academique_id',
                                \App\Models\AnneeAcademique::where('active', true)->first()?->id)
                            ->get();

        $emplois = \App\Models\EmploiDuTemps::with(['cours.matiere', 'cours.classe'])
                    ->whereHas('cours', function($q) use ($professeur) {
                        $q->where('professeur_id', $professeur->id);
                    })
                    ->get();

        return view('professeur.dashboard', compact('cours', 'emplois'));
    }
}
