<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Evaluation;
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

    $classes = Classe::with(['filiere', 'anneeAcademique'])
        ->where('annee_academique_id', $anneeActive?->id)
        ->get();

    // Filtre par classe
    $filteredClasses = null;
    if (request('classe_id')) {
        $filteredClasses = $classes->where('id', request('classe_id'));
    }

    return view('admin.notes.index', compact('classes', 'filteredClasses'));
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

    // /**
    //  * Liste des classes du professeur pour gérer ses notes
    //  */
    // public function mesNotes()
    // {
    //     $professeur = auth()->user()->professeur;
    //     if (!$professeur) abort(403);

    //     $anneeActive = AnneeAcademique::where('active', true)->first();

    //     $classes = Classe::with('filiere')
    //         ->whereIn('id', function ($query) use ($professeur, $anneeActive) {
    //             $query->select('classe_id')
    //                   ->from('cours')
    //                   ->where('professeur_id', $professeur->id)
    //                   ->where('annee_academique_id', $anneeActive?->id);
    //         })
    //         ->get();

    //     return view('professeur.notes.index', compact('classes'));
    // }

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
    // public function updateForProf(Request $request, Note $note)
    // {
    //     $professeur = auth()->user()->professeur;

    //     if ($note->cours->professeur_id !== $professeur->id) {
    //         abort(403, 'Action non autorisée.');
    //     }

    //     $request->validate([
    //         'cours_id'    => 'required|exists:cours,id',
    //         'etudiant_id' => 'required|exists:etudiants,id',
    //         'type'        => 'required|string|max:100',
    //         'note'        => 'required|numeric|min:0|max:20',
    //     ]);

    //     $note->update($request->only(['cours_id', 'etudiant_id', 'type', 'note', 'semestre']));

    //     return redirect()->route('professeur.notes.index')
    //                      ->with('success', 'Note mise à jour avec succès.');
    // }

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



    // ====================== ÉVALUATIONS (Professeur) ======================

/**
 * Liste des évaluations du professeur
 */
public function mesEvaluations()
{
    $professeur = auth()->user()->professeur;

    // Récupérer les évaluations du professeur
    $evaluations = Evaluation::with(['cours.matiere', 'cours.classe'])
        ->whereHas('cours', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id);
        })
        ->orderBy('date_evaluation', 'desc')
        ->get();

    // Récupérer les classes où le professeur enseigne (pour le filtre)
    $classes = Classe::whereHas('cours', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id);
        })
        ->with('filiere')
        ->get();

    return view('professeur.evaluations.index', compact('evaluations', 'classes'));
}

/**
 * Supprimer une évaluation (Professeur)
 */
public function destroyEvaluation(Evaluation $evaluation)
{
    $professeur = auth()->user()->professeur;

    // Sécurité : seul le professeur qui a créé l'évaluation peut la supprimer
    if ($evaluation->cours->professeur_id !== $professeur->id) {
        abort(403, 'Vous ne pouvez pas supprimer cette évaluation.');
    }

    $evaluation->delete();

    return back()->with('success', 'Évaluation supprimée avec succès.');
}





/**
 * Formulaire de création d'une évaluation
 */
public function createEvaluation()
{
    $professeur = auth()->user()->professeur;

    $cours = $professeur->cours()
        ->with(['matiere', 'classe'])
        ->get();

    return view('professeur.evaluations.create', compact('cours'));
}

/**
 * Enregistrement d'une nouvelle évaluation
 */
public function storeEvaluation(Request $request)
{
    $request->validate([
        'cours_id'       => 'required|exists:cours,id',
        'titre'          => 'required|string|max:255',
        'type'           => 'required|string|max:100',
        'date_evaluation'=> 'required|date',
        'semestre'       => 'required|in:Semestre 1,Semestre 2',
        'coefficient'    => 'required|numeric|min:0.5|max:5',
    ]);

    $evaluation = Evaluation::create([
        'cours_id'        => $request->cours_id,
        'titre'           => $request->titre,
        'type'            => $request->type,
        'date_evaluation' => $request->date_evaluation,
        'semestre'        => $request->semestre,
        'coefficient'     => $request->coefficient,
        'is_published'    => false,
    ]);

    // Récupérer la classe à partir du cours
    $classe = $evaluation->cours->classe;

    return redirect()->route('professeur.etudiants.show-by-classe', $classe)
                     ->with('success', 'Évaluation créée avec succès.');
}

/**
 * Liste des évaluations pour saisir les notes
 */
public function saisirNotes()
{
    $professeur = auth()->user()->professeur;

    $evaluations = Evaluation::with(['cours.matiere', 'cours.classe'])
        ->whereHas('cours', function ($query) use ($professeur) {
            $query->where('professeur_id', $professeur->id);
        })
        ->where('is_published', false)   // On montre d'abord les non publiées
        ->orderBy('date_evaluation', 'desc')
        ->get();

    return view('professeur.notes.saisir', compact('evaluations'));
}

/**
 * Formulaire de saisie des notes pour une évaluation
 */
public function createNoteForEvaluation(Evaluation $evaluation)
{
    $professeur = auth()->user()->professeur;

    if ($evaluation->cours->professeur_id !== $professeur->id) {
        abort(403, 'Cette évaluation ne vous appartient pas.');
    }

    $etudiants = $evaluation->cours->classe->etudiants()
                    ->with('user')
                    ->get();

    // Notes déjà existantes pour cette évaluation
    $notesExistantes = Note::where('evaluation_id', $evaluation->id)
                           ->pluck('note', 'etudiant_id');

    return view('professeur.notes.create-for-evaluation',
                compact('evaluation', 'etudiants', 'notesExistantes'));
}

/**
 * Enregistrement des notes
 */
public function storeNoteForEvaluation(Request $request, Evaluation $evaluation)
{
    $professeur = auth()->user()->professeur;

    if ($evaluation->cours->professeur_id !== $professeur->id) {
        abort(403, 'Cette évaluation ne vous appartient pas.');
    }

    $request->validate([
        'etudiant_id' => 'required|exists:etudiants,id',
        'note'        => 'required|numeric|min:0|max:20',
        'commentaire' => 'nullable|string|max:500',
    ]);

    // Enregistrement ou mise à jour
    Note::updateOrCreate(
        [
            'evaluation_id' => $evaluation->id,
            'etudiant_id'   => $request->etudiant_id,
        ],
        [
            'cours_id'             => $evaluation->cours_id,
            'note'                 => $request->note,
            'commentaire'          => $request->commentaire,
            'semestre'             => $evaluation->semestre,
            'type'                 => $evaluation->type,
            'annee_academique_id'  => $evaluation->cours->annee_academique_id ?? null,
        ]
    );

    return redirect()->back();
}


/**
 * Liste des notes pour une évaluation (Vue Professeur)
 */
public function showNotes(Evaluation $evaluation)
{
    $professeur = auth()->user()->professeur;

    if ($evaluation->cours->professeur_id !== $professeur->id) {
        abort(403);
    }

    $notes = Note::with('etudiant.user')
                 ->where('evaluation_id', $evaluation->id)
                 ->get();

    return view('professeur.notes.show', compact('evaluation', 'notes'));
}


/**
 * Toggle Publier / Dépublier une évaluation
 */
public function togglePublish(Evaluation $evaluation)
{
    $professeur = auth()->user()->professeur;

    // Sécurité : seul le créateur peut modifier le statut
    if ($evaluation->cours->professeur_id !== $professeur->id) {
        abort(403, 'Action non autorisée.');
    }

    $evaluation->update([
        'is_published' => !$evaluation->is_published
    ]);

    $status = $evaluation->is_published ? 'publiée' : 'dépubliée';

    return back()->with('success', "L'évaluation a été {$status} avec succès.");
}

/**
 * Publier / Dépublier une évaluation
 */
public function publishEvaluation(Evaluation $evaluation)
{
    $professeur = auth()->user()->professeur;

    if ($evaluation->cours->professeur_id !== $professeur->id) {
        abort(403);
    }

    $evaluation->update([
        'is_published' => !$evaluation->is_published
    ]);

    $status = $evaluation->is_published ? 'publiée' : 'dépubliée';

    return back()->with('success', "L'évaluation a été {$status} avec succès.");
}

// ====================== ESPACE ÉTUDIANT ======================

/**
 * Mes Notes - Vue principale (par semestre)
 */
public function mesNotes()
{
    $etudiant = auth()->user()->etudiant;

    if (!$etudiant) {
        abort(403, 'Accès refusé.');
    }

    $notes = Note::with(['evaluation.cours.matiere'])
                 ->where('etudiant_id', $etudiant->id)
                 ->orderBy('semestre')
                 ->orderBy('created_at', 'desc')
                 ->get()
                 ->groupBy('semestre');

    return view('etudiant.notes.index', compact('notes'));
}

/**
 * Notes détaillées par semestre
 */
public function mesNotesParSemestre($semestre)
{
    $etudiant = auth()->user()->etudiant;

    if (!$etudiant) {
        abort(403);
    }

    $notes = Note::with(['evaluation.cours.matiere'])
                 ->where('etudiant_id', $etudiant->id)
                 ->where('semestre', $semestre)
                 ->orderBy('created_at')
                 ->get();

    $moyenneGenerale = $notes->avg('note');

    return view('etudiant.notes.par-semestre', compact('notes', 'semestre', 'moyenneGenerale'));
}



public function updateForProf(Request $request, Note $note)
{
    $validated = $request->validate([
        'etudiant_id' => ['required', 'exists:etudiants,id'],
        'note' => ['required', 'numeric', 'min:0', 'max:20'],
        'commentaire' => ['nullable', 'string', 'max:1000'],
    ]);

    $note->update($validated);

    return redirect()
        ->route('professeur.notes.edit', $note->evaluation_id)
        ->with('success', 'La note a été mise à jour avec succès.');
}
}
