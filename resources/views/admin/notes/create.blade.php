@extends('layouts.admin')

@section('title', 'Ajouter une Note')

@section('admin-content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Ajouter une Nouvelle Note</h2>

        <form method="POST" action="{{ route('admin.notes.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Étudiant *</label>
                    <select name="etudiant_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner un étudiant --</option>
                        @foreach($etudiants as $etudiant)
                            <option value="{{ $etudiant->id }}">
                                {{ $etudiant->user->name }} ({{ $etudiant->matricule }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Cours / Matière *</label>
                    <select name="cours_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner un cours --</option>
                        @foreach($cours as $cour)
                            <option value="{{ $cour->id }}">
                                {{ $cour->matiere->nom }} - {{ $cour->classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-span-2 md:col-span-1">
                    <div>
                    <label class="block text-sm font-medium mb-2">Type de Note *</label>
                    <select name="type" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner un type --</option>
                        <option value="Devoir 2">Devoir</option>
                        <option value="Examen">Examen</option>
                        <option value="Contrôle">Contrôle</option>
                        <option value="Participation">Participation</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                </div>

                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Note (sur 20) *</label>
                    <input type="number" name="note" step="0.25" min="0" max="20"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer la Note
                </button>
                <a href="{{ route('admin.notes.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
