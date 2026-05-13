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
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cours *
                    </label>

                    <div class="relative">
                        <select
                            name="cours_id"
                            class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 rounded-2xl px-4 py-3 pr-12 shadow-sm transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 hover:border-blue-400 cursor-pointer"
                            required
                        >
                            <option value="">-- Choisir un cours --</option>

                            @foreach($cours as $cour)
                                <option value="{{ $cour->id }}">
                                    {{ $cour->matiere->nom }} - {{ $cour->classe->nom }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Icône -->
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Étudiant -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Étudiant *
                    </label>

                    <div class="relative">
                        <select
                            name="etudiant_id"
                            class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 rounded-2xl px-4 py-3 pr-12 shadow-sm transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 hover:border-blue-400 cursor-pointer"
                            required
                        >
                            <option value="">-- Choisir un étudiant --</option>

                            @foreach($cours as $cour)
                                @foreach($cour->classe->etudiants as $etudiant)
                                    <option value="{{ $etudiant->id }}">
                                        {{ $etudiant->user->name }} ({{ $etudiant->matricule }})
                                    </option>
                                @endforeach
                            @endforeach
                        </select>

                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Type de Note -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Type de Note *
                    </label>

                    <div class="relative">
                        <select
                            name="type"
                            class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 rounded-2xl px-4 py-3 pr-12 shadow-sm transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 hover:border-blue-400 cursor-pointer"
                            required
                        >
                            <option value="">--- Sélectionner le type ---</option>
                            <option value="Devoir">Devoir</option>
                            <option value="Examen">Examen</option>
                            <option value="Contrôle">Contrôle</option>
                            <option value="Participation">Participation</option>
                            <option value="Autre">Autre</option>
                        </select>

                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Semestre -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Semestre <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            name="semestre"
                            class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 rounded-2xl px-4 py-3 pr-12 shadow-sm transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 hover:border-blue-400 cursor-pointer"
                            required
                        >
                            <option value="Semestre 1" {{ old('semestre', $note->semestre ?? '') == 'Semestre 1' ? 'selected' : '' }}>
                                Semestre 1
                            </option>

                            <option value="Semestre 2" {{ old('semestre', $note->semestre ?? '') == 'Semestre 2' ? 'selected' : '' }}>
                                Semestre 2
                            </option>
                        </select>

                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Note -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Note sur 20 *
                    </label>

                    <input
                        type="number"
                        name="note"
                        step="0.25"
                        min="0"
                        max="20"
                        class="w-full bg-gray-50 border border-gray-300 rounded-2xl px-4 py-3 shadow-sm transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 hover:border-blue-400"
                        required
                    >
                </div>

            </div>

            <div class="flex gap-4 mt-10">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-medium shadow hover:bg-blue-700 transition duration-200"
                >
                    Enregistrer la Note
                </button>

                <a
                    href="{{ route('professeur.dashboard') }}"
                    class="bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-medium hover:bg-gray-300 transition duration-200"
                >
                    Retour
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
