<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::latest()->paginate(15);
        return view('admin.filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('admin.filieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:filieres',
            'description' => 'nullable|string'
        ]);

        Filiere::create($request->all());

        return redirect()->route('admin.filieres.index')
                         ->with('success', 'Filière créée avec succès.');
    }

    public function edit(Filiere $filiere)
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:filieres,nom,' . $filiere->id,
            'description' => 'nullable|string'
        ]);

        $filiere->update($request->all());

        return redirect()->route('admin.filieres.index')
                         ->with('success', 'Filière mise à jour avec succès.');
    }

    public function destroy(Filiere $filiere)
    {
        $filiere->delete();

        return redirect()->route('admin.filieres.index')
                         ->with('success', 'Filière supprimée avec succès.');
    }
}
