@extends('layouts.admin')

@section('title', 'Ajouter un Horaire - MonEcole')

@section('admin-content')

<div class="max-w-2xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Ajouter un Créneau Horaire
        </h1>

        <p class="text-gray-600 mt-2">
            Année académique :
            <strong>{{ $anneeActive->libelle ?? 'Non définie' }}</strong>
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <form method="POST" action="{{ route('admin.emplois.store') }}">
            @csrf

            {{-- COURS --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Cours *
                </label>

                <div class="relative" x-data="{ open:false, selected:'', value:'' }">

                    <button type="button"
                            @click="open = !open"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center
                                   hover:border-blue-400 focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Sélectionner un cours'"></span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         x-transition
                         class="absolute top-full left-0 w-full mt-2 z-[9999]">

                        <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden">

                            <div class="max-h-52 overflow-y-auto">

                                @foreach($cours as $c)
                                    <div
                                        @click="
                                            selected='{{ $c->matiere->nom }} - {{ $c->classe->nom }}';
                                            value='{{ $c->id }}';
                                            open=false
                                        "
                                        class="px-5 py-3 hover:bg-blue-50 cursor-pointer transition">

                                        {{ $c->matiere->nom }} - {{ $c->classe->nom }}
                                    </div>
                                @endforeach

                            </div>

                        </div>
                    </div>

                    <input type="hidden" name="cours_id" :value="value">
                </div>
            </div>

            {{-- GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- JOUR --}}
                <div class="relative" x-data="{ open:false, selected:'', value:'' }">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jour *
                    </label>

                    <button type="button"
                            @click="open=!open"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center
                                   hover:border-blue-400 focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Choisir un jour'"></span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         x-transition
                         class="absolute top-full left-0 w-full mt-2 z-[9999]">

                        <div class="bg-white border rounded-2xl shadow-2xl overflow-hidden">

                            <div class="max-h-52 overflow-y-auto">

                                @foreach($jours as $jour)
                                    <div
                                        @click="
                                            selected='{{ $jour }}';
                                            value='{{ $jour }}';
                                            open=false
                                        "
                                        class="px-5 py-3 hover:bg-blue-50 cursor-pointer transition">

                                        {{ $jour }}
                                    </div>
                                @endforeach

                            </div>

                        </div>
                    </div>

                    <input type="hidden" name="jour" :value="value">
                </div>

                {{-- HEURE DEBUT --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Heure de début *
                    </label>

                    <input type="time" name="heure_debut"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500">
                </div>

                {{-- HEURE FIN --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Heure de fin *
                    </label>

                    <input type="time" name="heure_fin"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500">
                </div>

                {{-- SALLE --}}
                <div class="relative" x-data="{ open:false, selected:'', value:'' }">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Salle
                    </label>

                    <button type="button"
                            @click="open=!open"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center
                                   hover:border-blue-400 focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Sans salle'"></span>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </button>

                    <div x-show="open"
                         @click="open=false"
                         class="fixed inset-0 z-40"></div>

                    <div x-show="open"
                         x-transition
                         class="absolute top-full left-0 w-full mt-2 z-[9999]">

                        <div class="bg-white border rounded-2xl shadow-2xl overflow-hidden">

                            <div class="max-h-52 overflow-y-auto">

                                <div
                                    @click="selected='Sans salle'; value=''; open=false"
                                    class="px-5 py-3 hover:bg-blue-50 cursor-pointer">
                                    Sans salle
                                </div>

                                @foreach(\App\Models\Salle::all() as $salle)
                                    <div
                                        @click="
                                            selected='{{ $salle->nom }}';
                                            value='{{ $salle->id }}';
                                            open=false
                                        "
                                        class="px-5 py-3 hover:bg-blue-50 cursor-pointer">

                                        {{ $salle->nom }}
                                    </div>
                                @endforeach

                            </div>

                        </div>
                    </div>

                    <input type="hidden" name="salle_id" :value="value">
                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="mt-10 flex gap-4">

                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold">

                    Enregistrer
                </button>

                <a href="{{ route('admin.emplois.index') }}"
                   class="flex-1 text-center border rounded-2xl py-4 font-medium">

                    Annuler
                </a>

            </div>

        </form>

    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>

@endsection
