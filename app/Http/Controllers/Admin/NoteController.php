<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Cours;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::with(['etudiant.user', 'cours.matiere'])
                     ->latest()
                     ->paginate(20);
        return view('admin.notes.index', compact('notes'));
    }

    public function create()
    {
        $etudiants = Etudiant::with('user')->get();
        $cours = Cours::with(['matiere', 'classe'])->get();

        return view('admin.notes.create', compact('etudiants', 'cours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'cours_id'    => 'required|exists:cours,id',
            'type'        => 'required|string|max:100',
            'note'        => 'required|numeric|min:0|max:20',
        ]);

        Note::create($request->all());

        return redirect()->route('admin.notes.index')
                         ->with('success', 'Note ajoutée avec succès.');
    }

    public function edit(Note $note)
    {
        $etudiants = Etudiant::with('user')->get();
        $cours = Cours::with(['matiere', 'classe'])->get();

        return view('admin.notes.edit', compact('note', 'etudiants', 'cours'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'type' => 'required|string|max:100',
            'note' => 'required|numeric|min:0|max:20',
        ]);

        $note->update($request->only(['type', 'note']));

        return redirect()->route('admin.notes.index')
                         ->with('success', 'Note mise à jour avec succès.');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('admin.notes.index')
                         ->with('success', 'Note supprimée avec succès.');
    }


        // Méthodes pour Professeur
    public function createForProf()
    {
        $professeur = auth()->user()->professeur;

        $cours = $professeur->cours()
                            ->with(['matiere', 'classe.etudiants.user'])
                            ->where('annee_academique_id',
                                \App\Models\AnneeAcademique::where('active', true)->first()?->id)
                            ->get();

        return view('professeur.notes.create', compact('cours'));
    }

    public function storeForProf(Request $request)
    {
        $request->validate([
            'cours_id' => 'required|exists:cours,id',
            'etudiant_id' => 'required|exists:etudiants,id',
            'type' => 'required|string|max:100',
            'note' => 'required|numeric|min:0|max:20',
        ]);

        // Vérifier que le professeur enseigne bien ce cours
        $cours = \App\Models\Cours::findOrFail($request->cours_id);
        if ($cours->professeur_id !== auth()->user()->professeur->id) {
            abort(403);
        }

        Note::create($request->all());

        return redirect()->back()->with('success', 'Note ajoutée avec succès.');
    }
}
