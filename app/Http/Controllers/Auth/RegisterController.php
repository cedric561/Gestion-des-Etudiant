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
        ]);

        // Vérifier si c'est le premier utilisateur du système
        $isFirstUser = User::count() === 0;

        DB::beginTransaction();

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => $isFirstUser ? 'admin' : 'etudiant', // Premier utilisateur = Admin
            ]);

            // Si c'est le premier admin, créer l'année académique par défaut
            if ($isFirstUser) {
                $this->createDefaultAcademicYear();
            }

            DB::commit();

            // Connexion automatique après inscription
            auth()->login($user);

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('etudiant.dashboard');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Une erreur est survenue lors de l\'inscription.']);
        }
    }

    private function createDefaultAcademicYear()
    {
        $currentYear = date('Y');
        $libelle = $currentYear . '-' . ($currentYear + 1);

        AnneeAcademique::create([
            'libelle' => $libelle,
            'active'  => true,
        ]);
    }
}
