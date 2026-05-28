<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Cours;
use App\Models\AnneeAcademique;
use App\Models\Note;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index()
{
    $anneeActive = AnneeAcademique::where('active', true)->first();

    $stats = [
        'total_etudiants'   => Etudiant::where('annee_academique_id', $anneeActive?->id)->count(),
        'total_professeurs' => Professeur::count(),
        'total_classes'     => Classe::where('annee_academique_id', $anneeActive?->id)->count(),
        'total_cours'       => Cours::where('annee_academique_id', $anneeActive?->id)->count(),
        'annee_active'      => $anneeActive,
    ];

    // Derniers étudiants
    $derniers_etudiants = Etudiant::with(['user', 'classe'])
        ->where('annee_academique_id', $anneeActive?->id)
        ->latest()
        ->take(5)
        ->get();

    return view('admin.dashboard', compact('stats', 'derniers_etudiants'));
}
}
