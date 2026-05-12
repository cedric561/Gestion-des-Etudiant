@extends('layouts.professeur')

@section('title', 'Ajouter une Note')

@section('prof-content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Ajouter une Note</h2>

        <form method="POST" action="{{ route('professeur.notes.store') }}">
            @csrf

            <div class="space-y-6">
                <!-- Cours -->
                <div>
                    <label class="block text-sm font-medium mb-2">Cours *</label>
                    <select name="cours_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Choisir un cours --</option>
                        @foreach($cours as $cour)
                            <option value="{{ $cour->id }}">
                                {{ $cour->matiere->nom }} - {{ $cour->classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Étudiant -->
                <div>
                    <label class="block text-sm font-medium mb-2">Étudiant *</label>
                    <select name="etudiant_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Choisir un étudiant --</option>
                        @foreach($cours as $cour)
                            @foreach($cour->classe->etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}">
                                    {{ $etudiant->user->name }} ({{ $etudiant->matricule }})
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <!-- Type de Note -->
                <div>
                    <label class="block text-sm font-medium mb-2">Type de Note *</label>
                    <select name="type" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">--- selecionner le type ---</option>
                        <option value="Devoir 2">Devoir</option>
                        <option value="Examen">Examen</option>
                        <option value="Contrôle">Contrôle</option>
                        <option value="Participation">Participation</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>

                <!-- Note -->
                <div>
                    <label class="block text-sm font-medium mb-2">Note sur 20 *</label>
                    <input type="number" name="note" step="0.25" min="0" max="20"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-medium hover:bg-blue-700">
                    Enregistrer la Note
                </button>
                <a href="{{ route('professeur.dashboard') }}" class="bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-medium">
                    Retour
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
