<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Models\AnneeAcademique;
use App\Models\Classe;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // ====================== ADMIN ======================

    /**
     * Liste des classes pour gérer les notes (Admin)
     */
    public function index()
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $classes = Classe::with('filiere')
            ->where('annee_academique_id', $anneeActive?->id)
            ->get();

        return view('admin.notes.index', compact('classes'));
    }

    /**
     * Notes d'une classe spécifique (Admin)
     */
    public function notesByClasseAdmin(Classe $classe)
    {
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $notes = Note::with(['etudiant.user', 'cours.matiere', 'cours.professeur.user'])
            ->whereHas('cours', function($query) use ($classe, $anneeActive) {
                $query->where('classe_id', $classe->id)
                      ->where('annee_academique_id', $anneeActive?->id);
            })
            ->latest()
            ->get();

        $notesSem1 = $notes->where('semestre', 'Semestre 1');
        $notesSem2 = $notes->where('semestre', 'Semestre 2');

        return view('admin.notes.show-by-classe', compact('classe', 'notesSem1', 'notesSem2'));
    }

    // ====================== PROFESSEUR ======================

    /**
     * Notes d'une classe spécifique (Professeur)
     */
    public function notesByClasse(Classe $classe)
    {
        $professeur = auth()->user()->professeur;
        $anneeActive = AnneeAcademique::where('active', true)->first();

        $notes = Note::with(['etudiant.user', 'cours.matiere'])
            ->whereHas('cours', function($query) use ($classe, $professeur, $anneeActive) {
                $query->where('classe_id', $classe->id)
                      ->where('professeur_id', $professeur->id)
                      ->where('annee_academique_id', $anneeActive?->id);
            })
            ->latest()
            ->get();

        $notesSem1 = $notes->where('semestre', 'Semestre 1');
        $notesSem2 = $notes->where('semestre', 'Semestre 2');

        return view('professeur.notes.show-by-classe', compact('classe', 'notesSem1', 'notesSem2'));
    }

    /**
     * Liste des classes du professeur pour gérer ses notes
     */
    public function mesNotes()
    {
        $professeur = auth()->user()->professeur;
        if (!$professeur) abort(403);

        $anneeActive = AnneeAcademique::where('active', true)->first();

        $classes = Classe::with('filiere')
            ->whereIn('id', function ($query) use ($professeur, $anneeActive) {
                $query->select('classe_id')
                      ->from('cours')
                      ->where('professeur_id', $professeur->id)
                      ->where('annee_academique_id', $anneeActive?->id);
            })
            ->get();

        return view('professeur.notes.index', compact('classes'));
    }

    // ====================== CRUD PROFESSEUR ======================

    public function createForProf()
    {
        $professeur = auth()->user()->professeur;
        if (!$professeur) abort(403);

        $anneeActive = AnneeAcademique::where('active', true)->first();

        $cours = $professeur->cours()
            ->with(['matiere', 'classe'])
            ->where('annee_academique_id', $anneeActive?->id)
            ->get();

        return view('professeur.notes.create', compact('cours'));
    }

    public function storeForProf(Request $request)
    {
        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'etudiant_id' => 'required|exists:etudiants,id',
            'type'        => 'required|string|max:100',
            'semestre'    => 'required|in:Semestre 1,Semestre 2',
            'note'        => 'required|numeric|min:0|max:20',
        ]);

        $cours = Cours::findOrFail($request->cours_id);

        if ($cours->professeur_id !== auth()->user()->professeur->id) {
            abort(403, 'Vous ne pouvez pas ajouter de note à ce cours.');
        }

        $anneeActive = AnneeAcademique::where('active', true)->first();

        Note::create([
            'etudiant_id'         => $request->etudiant_id,
            'cours_id'            => $request->cours_id,
            'type'                => $request->type,
            'note'                => $request->note,
            'semestre'            => $request->semestre,
            'annee_academique_id' => $anneeActive?->id,
        ]);

        return redirect()->back()->with('success', 'Note ajoutée avec succès.');
    }

    /**
     * Formulaire d'édition d'une note par le professeur
     */
    public function editForProf(Note $note)
    {
        $professeur = auth()->user()->professeur;

        if ($note->cours->professeur_id !== $professeur->id) {
            abort(403, 'Vous ne pouvez pas modifier cette note.');
        }

        $cours = $professeur->cours()
            ->with(['matiere', 'classe'])
            ->where('annee_academique_id', \App\Models\AnneeAcademique::where('active', true)->first()?->id)
            ->get();

        return view('professeur.notes.edit', compact('note', 'cours'));
    }

    /**
     * Mise à jour d'une note par le professeur
     */
    public function updateForProf(Request $request, Note $note)
    {
        $professeur = auth()->user()->professeur;

        if ($note->cours->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée.');
        }

        $request->validate([
            'cours_id'    => 'required|exists:cours,id',
            'etudiant_id' => 'required|exists:etudiants,id',
            'type'        => 'required|string|max:100',
            'note'        => 'required|numeric|min:0|max:20',
            'semestre'    => 'required|in:Semestre 1,Semestre 2',
        ]);

        $note->update($request->only(['cours_id', 'etudiant_id', 'type', 'note', 'semestre']));

        return redirect()->route('professeur.notes.index')
                         ->with('success', 'Note mise à jour avec succès.');
    }

    /**
     * Suppression d'une note par le professeur
     */
    public function destroyForProf(Note $note)
    {
        $professeur = auth()->user()->professeur;

        if ($note->cours->professeur_id !== $professeur->id) {
            abort(403, 'Vous ne pouvez pas supprimer cette note.');
        }

        $note->delete();

        return redirect()->back()
                         ->with('success', 'Note supprimée avec succès.');
    }
}
