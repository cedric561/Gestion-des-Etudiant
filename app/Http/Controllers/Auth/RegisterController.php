<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:etudiant,professeur,admin',
        ]);

        // Sécurité : Seul un admin connecté peut créer un autre admin
        if ($request->role === 'admin') {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                return back()->withErrors(['role' => 'Vous n\'avez pas le droit de créer un administrateur.']);
            }
        }

        // Vérifier si c'est le premier utilisateur du système
        $isFirstUser = User::count() === 0;

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => $isFirstUser ? 'admin' : $request->role,
            ]);

            // Création de l'année académique par défaut pour le premier admin
            if ($isFirstUser) {
                $this->createDefaultAcademicYear();
            }

            DB::commit();

            // Connexion automatique après inscription
            auth()->login($user);

            // Redirection selon le rôle
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                                 ->with('success', 'Administrateur créé avec succès.');
            } elseif ($user->role === 'professeur') {
                return redirect()->route('professeur.dashboard');
            } else {
                return redirect()->route('etudiant.dashboard');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'inscription.']);
        }
    }

    private function createDefaultAcademicYear()
    {
        $currentYear = date('Y');
        $libelle = $currentYear . '-' . ($currentYear + 1);

        AnneeAcademique::firstOrCreate([
            'libelle' => $libelle
        ], ['active' => true]);
    }
}
