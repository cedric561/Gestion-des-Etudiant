@extends('layouts.professeur')

@section('title', 'Modifier Note - EduGest')

@section('prof-content')

<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-3xl shadow p-8">
        <h2 class="text-2xl font-bold mb-8">Modifier la Note</h2>

        <form method="POST" action="{{ route('professeur.notes.update', $note) }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">

                <!-- Cours -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cours *</label>
                    <select name="cours_id" class="w-full border border-gray-300 rounded-2xl px-5 py-4" required>
                        @foreach($cours as $c)
                            <option value="{{ $c->id }}" {{ old('cours_id', $note->cours_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->matiere->nom }} - {{ $c->classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Étudiant -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Étudiant *</label>
                    <select name="etudiant_id" class="w-full border border-gray-300 rounded-2xl px-5 py-4" required>
                        @foreach($note->cours->classe->etudiants as $etudiant)
                            <option value="{{ $etudiant->id }}" {{ old('etudiant_id', $note->etudiant_id) == $etudiant->id ? 'selected' : '' }}>
                                {{ $etudiant->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Type de note -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type de Note *</label>
                    <input type="text" name="type" value="{{ old('type', $note->type) }}"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4"
                           placeholder="Ex: Devoir, Examen, Contrôle" required>
                </div>

                <!-- Note -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Note /20 *</label>
                    <input type="number" step="0.25" min="0" max="20" name="note"
                           value="{{ old('note', $note->note) }}"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4"
                           required>
                </div>

                <!-- Semestre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semestre *</label>
                    <select name="semestre" class="w-full border border-gray-300 rounded-2xl px-5 py-4" required>
                        <option value="Semestre 1" {{ old('semestre', $note->semestre) == 'Semestre 1' ? 'selected' : '' }}>Semestre 1</option>
                        <option value="Semestre 2" {{ old('semestre', $note->semestre) == 'Semestre 2' ? 'selected' : '' }}>Semestre 2</option>
                    </select>
                </div>

            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('professeur.notes.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
