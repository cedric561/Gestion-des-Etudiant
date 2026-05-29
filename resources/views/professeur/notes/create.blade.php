@extends('layouts.professeur')

@section('title', 'Ajouter une Note')

@section('prof-content')

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-8">

        <div class="flex items-center gap-3 mb-3">

            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                <i class="bi bi-journal-check text-2xl text-[#243f73]"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Ajouter une Note
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Remplissez les informations de l’évaluation
                </p>
            </div>

        </div>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

        <!-- TOP BAR -->
        <div class="bg-gradient-to-r from-[#243f73] to-[#31529a] px-8 py-6">

            <h2 class="text-white text-lg font-semibold">
                Nouvelle évaluation
            </h2>

            <p class="text-blue-100 text-sm mt-1">
                Veuillez renseigner correctement les informations
            </p>

        </div>

        <form method="POST" action="{{ route('professeur.notes.store') }}">
            @csrf

            <div class="p-8">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- COURS -->
                    <div x-data="{ open:false, selected:'', value:'' }" class="relative">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Cours *
                        </label>

                        <button type="button"
                            @click="open = !open"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center text-left
                                   hover:border-[#243f73]
                                   hover:bg-white
                                   focus:ring-4 focus:ring-blue-100
                                   transition-all duration-200">

                            <span x-text="selected || 'Sélectionner un cours'"></span>

                            <i class="fas fa-chevron-down text-gray-400"
                               :class="open ? 'rotate-180 text-[#243f73]' : ''"></i>

                        </button>

                        <div x-show="open" @click="open=false" class="fixed inset-0 z-40"></div>

                        <div x-show="open" x-transition class="absolute top-full left-0 w-full mt-2 z-50">

                            <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden max-h-56 overflow-y-auto">

                                @foreach($cours as $cour)
                                    <div
                                        @click="selected='{{ $cour->matiere->nom }} - {{ $cour->classe->nom }}'; value='{{ $cour->id }}'; open=false"
                                        class="px-5 py-4 hover:bg-blue-50 cursor-pointer transition">

                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $cour->matiere->nom }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $cour->classe->nom }}
                                        </p>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                        <input type="hidden" name="cours_id" :value="value">

                    </div>

                    <!-- ETUDIANT -->
                    <div x-data="{ open:false, selected:'', value:'' }" class="relative">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Étudiant *
                        </label>

                        <button type="button"
                            @click="open = !open"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center text-left
                                   hover:border-[#243f73]
                                   hover:bg-white
                                   transition-all duration-200">

                            <span x-text="selected || 'Sélectionner un étudiant'"></span>

                            <i class="fas fa-chevron-down text-gray-400"
                               :class="open ? 'rotate-180 text-[#243f73]' : ''"></i>

                        </button>

                        <div x-show="open" @click="open=false" class="fixed inset-0 z-40"></div>

                        <div x-show="open" x-transition class="absolute top-full left-0 w-full mt-2 z-50">

                            <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden max-h-56 overflow-y-auto">

                                @foreach($cours as $cour)
                                    @foreach($cour->classe->etudiants as $etudiant)

                                        <div
                                            @click="selected='{{ $etudiant->user->name }} ({{ $etudiant->matricule }})'; value='{{ $etudiant->id }}'; open=false"
                                            class="px-5 py-4 hover:bg-blue-50 cursor-pointer transition">

                                            <p class="text-sm font-medium text-gray-800">
                                                {{ $etudiant->user->name }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                {{ $etudiant->matricule }}
                                            </p>

                                        </div>

                                    @endforeach
                                @endforeach

                            </div>

                        </div>

                        <input type="hidden" name="etudiant_id" :value="value">

                    </div>

                    <!-- TYPE NOTE (FIX + SCROLL PROPRE) -->
                    <div x-data="{ open:false, selected:'', value:'' }" class="relative">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Type de note *
                        </label>

                        <button type="button"
                            @click="open = !open"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center
                                   hover:border-[#243f73]
                                   hover:bg-white transition">

                            <span x-text="selected || 'Sélectionner un type'"></span>

                            <i class="fas fa-chevron-down text-gray-400"
                               :class="open ? 'rotate-180 text-[#243f73]' : ''"></i>

                        </button>

                        <div x-show="open" @click="open=false" class="fixed inset-0 z-40"></div>

                        <!-- DROPDOWN AVEC SCROLL -->
                        <div x-show="open" x-transition
                             class="absolute top-full left-0 w-full mt-2 z-50">

                            <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden">

                                <div class="max-h-56 overflow-y-auto">

                                    @foreach(['Devoir','Examen','Contrôle','Participation','Autre'] as $type)

                                        <div
                                            @click="selected='{{ $type }}'; value='{{ $type }}'; open=false"
                                            class="px-5 py-4 hover:bg-blue-50 cursor-pointer transition text-sm text-gray-700 border-b border-gray-100 last:border-0">

                                            {{ $type }}

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                        <input type="hidden" name="type" :value="value">

                    </div>

                    <!-- SEMESTRE -->
                    <div x-data="{ open:false, selected:'', value:'' }" class="relative">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Semestre *
                        </label>

                        <button type="button"
                            @click="open = !open"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center
                                   hover:border-[#243f73]
                                   hover:bg-white transition">

                            <span x-text="selected || 'Sélectionner un semestre'"></span>

                            <i class="fas fa-chevron-down text-gray-400"
                               :class="open ? 'rotate-180 text-[#243f73]' : ''"></i>

                        </button>

                        <div x-show="open" @click="open=false" class="fixed inset-0 z-40"></div>

                        <div x-show="open" x-transition class="absolute top-full left-0 w-full mt-2 z-50">

                            <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden">

                                @foreach(['Semestre 1','Semestre 2'] as $sem)

                                    <div
                                        @click="selected='{{ $sem }}'; value='{{ $sem }}'; open=false"
                                        class="px-5 py-4 hover:bg-blue-50 cursor-pointer transition">

                                        {{ $sem }}

                                    </div>

                                @endforeach

                            </div>

                        </div>

                        <input type="hidden" name="semestre" :value="value">

                    </div>

                </div>

                <!-- NOTE -->
                <div class="mt-6">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Note /20 *
                    </label>

                    <input type="number" name="note" min="0" max="20" step="0.25"
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4
                               focus:ring-4 focus:ring-blue-100 focus:border-[#243f73]
                               hover:border-[#243f73] transition">

                </div>

                <!-- ACTIONS -->
                <div class="mt-10 flex flex-col sm:flex-row gap-4">

                    <button type="submit"
                        class="flex-1 bg-[#243f73] hover:bg-[#1e3560]
                               text-white py-4 rounded-2xl font-semibold">

                        Enregistrer

                    </button>

                    <a href="{{ route('professeur.dashboard') }}"
                        class="flex-1 text-center bg-gray-100 hover:bg-gray-200
                               text-gray-700 py-4 rounded-2xl font-medium">

                        Retour

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

<script src="https://unpkg.com/alpinejs" defer></script>
@endsection
