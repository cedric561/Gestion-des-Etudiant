@extends('layouts.professeur')

@section('title', 'Modifier la Note - EduGest')

@section('prof-content')

<div class="max-w-2xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center">
                <i class="fas fa-edit text-xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">Modifier la Note</h2>
                <p class="text-gray-500 text-sm">Mise à jour de l’évaluation de l’étudiant</p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">

        <form method="POST" action="{{ route('professeur.notes.update', $note) }}" class="p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">

                <!-- Cours -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cours *</label>
                    <div class="relative">
                        <select name="cours_id"
                            class="w-full bg-white border border-gray-200 text-gray-700 rounded-2xl px-5 py-3.5
                                   focus:border-blue-500 focus:ring-4 focus:ring-blue-100/50
                                   hover:border-gray-300 transition-all appearance-none cursor-pointer"
                            required>
                            @foreach($cours as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('cours_id', $note->cours_id) == $c->id ? 'selected' : '' }}>
                                    {{ $c->matiere->nom }} — {{ $c->classe->nom }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

                <!-- Étudiant -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Étudiant *</label>
                    <div class="relative">
                        <select name="etudiant_id"
                            class="w-full bg-white border border-gray-200 text-gray-700 rounded-2xl px-5 py-3.5
                                   focus:border-blue-500 focus:ring-4 focus:ring-blue-100/50
                                   hover:border-gray-300 transition-all appearance-none cursor-pointer"
                            required>
                            @foreach($note->cours->classe->etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}"
                                    {{ old('etudiant_id', $note->etudiant_id) == $etudiant->id ? 'selected' : '' }}>
                                    {{ $etudiant->user->name }}
                                    <span class="text-gray-400 text-sm">({{ $etudiant->matricule }})</span>
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Type de note -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Type de note *</label>
                        <input type="text" name="type"
                               value="{{ old('type', $note->type) }}"
                               placeholder="Ex: Devoir 1, Examen..."
                               class="w-full border border-gray-200 rounded-2xl px-5 py-3.5 focus:border-blue-500 focus:ring-4 focus:ring-blue-100/50 transition-all"
                               required>
                    </div>

                    <!-- Note -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Note /20 *</label>
                        <input type="number" step="0.25" min="0" max="20" name="note"
                               value="{{ old('note', $note->note) }}"
                               class="w-full border border-gray-200 rounded-2xl px-5 py-3.5 focus:border-blue-500 focus:ring-4 focus:ring-blue-100/50 transition-all"
                               required>
                    </div>

                </div>

                <!-- Semestre -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Semestre *</label>
                    <div class="relative">
                        <select name="semestre"
                            class="w-full bg-white border border-gray-200 text-gray-700 rounded-2xl px-5 py-3.5
                                   focus:border-blue-500 focus:ring-4 focus:ring-blue-100/50
                                   hover:border-gray-300 transition-all appearance-none cursor-pointer"
                            required>
                            <option value="Semestre 1" {{ old('semestre', $note->semestre) == 'Semestre 1' ? 'selected' : '' }}>
                                Semestre 1
                            </option>
                            <option value="Semestre 2" {{ old('semestre', $note->semestre) == 'Semestre 2' ? 'selected' : '' }}>
                                Semestre 2
                            </option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-5 text-gray-400">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Boutons -->
            <div class="flex flex-col sm:flex-row gap-4 mt-10">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-2xl transition-all shadow-sm">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('professeur.notes.index') }}"
                    class="flex-1 text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-4 rounded-2xl transition-all">
                    Annuler
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
