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



        // Récupère l'année académique active
$anneeActive = $stats['annee_active'];

// Détermine la période de l'année académique (ex: Sept 2026 → Août 2027)
$debutAnnee = $anneeActive?->date_debut
    ? \Carbon\Carbon::parse($anneeActive->date_debut)
    : now()->startOfYear();

// Génère les 7 derniers mois (ou adapte selon ta logique d'année scolaire)
$mois = collect();
$periode = \Carbon\CarbonPeriod::create($debutAnnee->copy()->startOfMonth(), '1 month', $debutAnnee->copy()->addMonths(6));

foreach ($periode as $date) {
    $count = \App\Models\Etudiant::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

    $mois->push([
        'label' => ucfirst($date->translatedFormat('M')), // "Sept", "Oct"...
        'count' => $count,
    ]);
}

$evolutionInscriptions = [
    'labels' => $mois->pluck('label'),
    'data'   => $mois->pluck('count'),
];

    return view('admin.dashboard', compact('stats', 'derniers_etudiants','evolutionInscriptions'));
}
}
