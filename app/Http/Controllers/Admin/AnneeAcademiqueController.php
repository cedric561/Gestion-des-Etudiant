<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class AnneeAcademiqueController extends Controller
{
        public function create()
    {
        return view('admin.annees.create');
    }


    public function index()
    {
        $annees = AnneeAcademique::orderBy('libelle', 'desc')->get();
        $anneeActive = AnneeAcademique::where('active', true)->first();

        return view('admin.annees.index', compact('annees', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|unique:annee_academiques,libelle'
        ]);

        $annee = AnneeAcademique::create([
            'libelle' => $request->libelle,
            'active'  => false
        ]);

        return redirect()->route('admin.annees.index')
                         ->with('success', 'Année académique créée avec succès.');
    }

    public function setActive(Request $request)
    {
        $request->validate([
            'annee_id' => 'required|exists:annee_academiques,id'
        ]);

        // Désactiver toutes les années
        AnneeAcademique::where('active', true)->update(['active' => false]);

        // Activer l'année sélectionnée
        $annee = AnneeAcademique::findOrFail($request->annee_id);
        $annee->update(['active' => true]);

        return redirect()->route('admin.annees.index')
                         ->with('success', 'Année académique ' . $annee->libelle . ' activée avec succès.');
    }
}
