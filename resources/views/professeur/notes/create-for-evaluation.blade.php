@extends('layouts.professeur')

@section('title', 'Saisie des Notes - ' . $evaluation->titre)

@section('prof-content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-900">
            {{ $evaluation->titre }}
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            {{ $evaluation->cours->matiere->nom ?? 'Matière' }} •
            {{ $evaluation->cours->classe->nom ?? 'Classe' }}
        </p>
    </div>

    <form method="POST" action="{{ route('professeur.notes.store-for-evaluation', $evaluation) }}">
    @csrf

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 max-w-2xl mx-auto">

        <!-- Étudiant -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Étudiant
            </label>

            <select name="etudiant_id"
                    required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl
                           focus:ring-2 focus:ring-slate-400 focus:border-slate-400 outline-none">

                <option value="">Sélectionner un étudiant</option>

                @foreach($etudiants as $etudiant)
                    <option value="{{ $etudiant->id }}">
                        {{ $etudiant->user->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Note -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Note (/20)
            </label>

            <input type="number"
                   name="note"
                   min="0"
                   max="20"
                   step="0.25"
                   required
                   class="w-full px-4 py-3 border border-slate-200 rounded-xl
                          focus:ring-2 focus:ring-slate-400 focus:border-slate-400 outline-none"
                   placeholder="Ex : 15.5">
        </div>

        <!-- Commentaire -->
        <div class="mb-8">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Commentaire
            </label>

            <textarea name="commentaire"
                      rows="4"
                      class="w-full px-4 py-3 border border-slate-200 rounded-xl
                             focus:ring-2 focus:ring-slate-400 focus:border-slate-400 outline-none"
                      placeholder="Ajouter un commentaire (facultatif)"></textarea>
        </div>

        <!-- Boutons -->
        <div class="flex gap-4">
            <button type="submit"
                    class="flex-1 bg-slate-900 hover:bg-slate-800 text-white
                           py-3 rounded-xl font-medium transition">
                Enregistrer la note
            </button>

            <a href="{{ route('professeur.evaluations.index') }}"
               class="flex-1 text-center border border-slate-200 text-slate-700
                      hover:bg-slate-50 py-3 rounded-xl font-medium transition">
                Annuler
            </a>
        </div>

    </div>
</form>

</div>

@endsection
