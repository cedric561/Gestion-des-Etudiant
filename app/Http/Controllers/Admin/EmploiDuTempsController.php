<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Models\Cours;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    public function index()
    {
        $emplois = EmploiDuTemps::with(['cours.matiere', 'cours.professeur.user', 'cours.classe'])
                                ->latest()
                                ->paginate(20);
        return view('admin.emplois.index', compact('emplois'));
    }

    public function create()
    {
        $cours = Cours::with(['matiere', 'professeur.user', 'classe'])->get();
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return view('admin.emplois.create', compact('cours', 'jours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'jour'        => 'required|string',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin'   => 'required|date_format:H:i|after:heure_debut',
        ]);

        EmploiDuTemps::create($request->all());

        return redirect()->route('admin.emplois.index')
                         ->with('success', 'Horaire ajouté avec succès.');
    }

    public function edit(EmploiDuTemps $emploi)
    {
        $cours = Cours::with(['matiere', 'professeur.user', 'classe'])->get();
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return view('admin.emplois.edit', compact('emploi', 'cours', 'jours'));
    }

    public function update(Request $request, EmploiDuTemps $emploi)
    {
        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'jour'        => 'required|string',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin'   => 'required|date_format:H:i|after:heure_debut',
        ]);

        $emploi->update($request->all());

        return redirect()->route('admin.emplois.index')
                         ->with('success', 'Horaire mis à jour avec succès.');
    }

    public function destroy(EmploiDuTemps $emploi)
    {
        $emploi->delete();

        return redirect()->route('admin.emplois.index')
                         ->with('success', 'Horaire supprimé avec succès.');
    }
}
