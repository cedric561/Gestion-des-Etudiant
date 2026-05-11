<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Cours;
use App\Models\AnneeAcademique;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_etudiants'   => Etudiant::count(),
            'total_professeurs' => Professeur::count(),
            'total_classes'     => Classe::count(),
            'total_cours'       => Cours::count(),
            'annee_active'      => AnneeAcademique::where('active', true)->first(),
        ];

        // Derniers étudiants inscrits
        $derniers_etudiants = Etudiant::with('user')
                                      ->latest()
                                      ->take(5)
                                      ->get();

        return view('admin.dashboard', compact('stats', 'derniers_etudiants'));
    }
}
