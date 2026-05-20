<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
        {
            $filieres = Filiere::all();
            $selectedFiliere = request('filiere_id');

            $classes = Classe::with(['filiere', 'anneeAcademique'])
                ->when($selectedFiliere, function($query) use ($selectedFiliere) {
                    $query->where('filiere_id', $selectedFiliere);
                })
                ->latest()
                ->paginate(15);

            return view('admin.classes.index', compact('classes', 'filieres', 'selectedFiliere'));
        }

    public function create()
    {
        $filieres = Filiere::orderBy('nom')->get();
        $anneeActive = AnneeAcademique::where('active', true)->first();

        return view('admin.classes.create', compact('filieres', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:50',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $anneeActive = AnneeAcademique::where('active', true)->first();

        Classe::create([
            'nom'                  => $request->nom,
            'niveau'               => $request->niveau,
            'filiere_id'           => $request->filiere_id,
            'annee_academique_id'  => $anneeActive?->id,
        ]);

        return redirect()->route('admin.classes.index')
                         ->with('success', 'Classe créée avec succès.');
    }



    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'required|string|max:50',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $classe->update($request->all());

        return redirect()->route('admin.classes.index')
                         ->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('admin.classes.index')
                         ->with('success', 'Classe supprimée avec succès.');
    }
}
