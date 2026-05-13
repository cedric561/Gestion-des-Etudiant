<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Cours;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index()
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $stats = [
            'total_etudiants'   => Etudiant::where('annee_academique_id', $anneeActive?->id)->count(),
            'total_professeurs' => Professeur::count(),           // Professeurs ne sont pas liés à l'année
            'total_classes'     => Classe::where('annee_academique_id', $anneeActive?->id)->count(),
            'total_cours'       => Cours::where('annee_academique_id', $anneeActive?->id)->count(),
            'annee_active'      => $anneeActive,
        ];

        // Derniers étudiants de l'année active
        $derniers_etudiants = Etudiant::with('user')
            ->where('annee_academique_id', $anneeActive?->id)
            ->latest()
            ->take(3)
            ->get();

        return view('admin.dashboard', compact('stats', 'derniers_etudiants'));
    }
}
