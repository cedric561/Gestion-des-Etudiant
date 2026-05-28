@extends('layouts.professeur')

@section('title', 'Ajouter une Note')

@section('prof-content')

<div class="max-w-3xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Ajouter une Note</h1>
        <p class="text-gray-600 mt-2">Remplissez les informations de l’évaluation</p>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">

        <form method="POST" action="{{ route('professeur.notes.store') }}">
            @csrf

            <div class="space-y-8">

                <!-- COURS -->
                <div x-data="{ open:false, selected:'', value:'' }" class="relative">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cours *
                    </label>

                    <button type="button"
                        @click="open = !open"
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                               flex justify-between items-center
                               hover:border-blue-400 focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Sélectionner un cours'"></span>

                        <i class="fas fa-chevron-down text-gray-400"
                           :class="open ? 'rotate-180 text-blue-500' : ''"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         class="absolute top-full left-0 w-full mt-2 z-50">

                        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden">

                            <div class="max-h-60 overflow-y-auto">

                                @foreach($cours as $cour)
                                    <div
                                        @click="
                                            selected='{{ $cour->matiere->nom }} - {{ $cour->classe->nom }}';
                                            value='{{ $cour->id }}';
                                            open=false
                                        "
                                        class="px-5 py-3 hover:bg-blue-50 cursor-pointer">

                                        {{ $cour->matiere->nom }} - {{ $cour->classe->nom }}

                                    </div>
                                @endforeach

                            </div>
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
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                               flex justify-between items-center
                               hover:border-blue-400 focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Sélectionner un étudiant'"></span>

                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         class="absolute top-full left-0 w-full mt-2 z-50">

                        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden">

                            <div class="max-h-60 overflow-y-auto">

                                @foreach($cours as $cour)
                                    @foreach($cour->classe->etudiants as $etudiant)
                                        <div
                                            @click="
                                                selected='{{ $etudiant->user->name }} ({{ $etudiant->matricule }})';
                                                value='{{ $etudiant->id }}';
                                                open=false
                                            "
                                            class="px-5 py-3 hover:bg-blue-50 cursor-pointer">

                                            {{ $etudiant->user->name }} ({{ $etudiant->matricule }})

                                        </div>
                                    @endforeach
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="etudiant_id" :value="value">
                </div>

                <!-- TYPE NOTE -->
                <div x-data="{ open:false, selected:'', value:'' }" class="relative">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Type de note *
                    </label>

                    <button type="button"
                        @click="open = !open"
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                               flex justify-between items-center
                               hover:border-blue-400 focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Sélectionner un type'"></span>

                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         class="absolute top-full left-0 w-full mt-2 z-50">

                        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl">

                            @foreach(['Devoir','Examen','Contrôle','Participation','Autre'] as $type)
                                <div
                                    @click="selected='{{ $type }}'; value='{{ $type }}'; open=false"
                                    class="px-5 py-3 hover:bg-blue-50 cursor-pointer">

                                    {{ $type }}

                                </div>
                            @endforeach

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
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                               flex justify-between items-center">

                        <span x-text="selected || 'Sélectionner un semestre'"></span>

                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         class="absolute top-full left-0 w-full mt-2 z-50">

                        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl">

                            @foreach(['Semestre 1','Semestre 2'] as $sem)
                                <div
                                    @click="selected='{{ $sem }}'; value='{{ $sem }}'; open=false"
                                    class="px-5 py-3 hover:bg-blue-50 cursor-pointer">

                                    {{ $sem }}

                                </div>
                            @endforeach

                        </div>
                    </div>

                    <input type="hidden" name="semestre" :value="value">
                </div>

                <!-- NOTE -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Note /20 *
                    </label>

                    <input type="number" name="note" min="0" max="20" step="0.25"
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                               shadow-sm
                               focus:outline-none focus:ring-4 focus:ring-blue-100
                               focus:border-blue-500 hover:border-blue-400 transition">
                </div>

            </div>

            <!-- ACTIONS -->
            <div class="mt-10 flex gap-4">

                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white
                           py-4 rounded-2xl font-semibold shadow-sm transition">

                    Enregistrer la note
                </button>

                <a href="{{ route('professeur.dashboard') }}"
                    class="flex-1 text-center bg-gray-100 hover:bg-gray-200
                           text-gray-700 py-4 rounded-2xl font-medium transition">

                    Retour
                </a>

            </div>

        </form>

    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
@endsection
