@extends('layouts.admin')

@section('title', 'Ajouter un Créneau')

@section('admin-content')

<div class="max-w-2xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Ajouter un Créneau Horaire
        </h1>

        <p class="text-sm text-gray-500 mt-2">
            Planifiez un cours dans l’emploi du temps de la classe.
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">

        <form method="POST" action="{{ route('admin.emplois.store') }}">
            @csrf

            <input type="hidden" name="emploi_id" value="{{ $emploi?->id ?? request('emploi_id') }}">

            <div class="grid grid-cols-1 gap-6">

                {{-- ================= CLASSE ================= --}}
                    <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>

                    <button type="button"
                            id="classe-btn"
                            class="select-btn w-full px-5 py-4 rounded-2xl border border-gray-200 text-left bg-white flex justify-between items-center">

                        <span id="classe-text">
                            {{-- Pré-remplissage si une classe est déjà sélectionnée --}}
                            {{ request('classe_id')
                                ? ($classes->firstWhere('id', request('classe_id'))->nom ?? '-- Sélectionner une classe --')
                                : '-- Sélectionner une classe --' }}
                        </span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>

                    </button>

                    <input type="hidden" name="classe_id" id="classe_id"
                        value="{{ request('classe_id') }}">

                    <!-- DROPDOWN -->
                    <div id="classe-dropdown"
                        class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border rounded-2xl shadow-lg max-h-60 overflow-y-auto">

                        @foreach($classes as $classe)
                            <div class="px-5 py-3 hover:bg-gray-50 cursor-pointer select-option"
                                data-value="{{ $classe->id }}"
                                data-text="{{ $classe->nom }}">
                                {{ $classe->nom }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ================= MATIÈRE ================= --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Matière *</label>

                    <button type="button"
                        class="select-btn w-full px-5 py-4 rounded-2xl border border-gray-200 text-left bg-white flex justify-between items-center"
                        data-target="matiere">

                        <span id="matiere-text">-- Sélectionner une matière --</span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>

                    </button>

                    <input type="hidden" name="matiere_id" id="matiere">

                    <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border rounded-2xl shadow-lg max-h-60 overflow-y-auto">
                        @foreach($matieres as $matiere)
                            <div class="px-5 py-3 hover:bg-gray-50 cursor-pointer select-option"
                                 data-value="{{ $matiere->id }}"
                                 data-text="{{ $matiere->nom }}"
                                 data-target="matiere">
                                {{ $matiere->nom }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ================= PROF ================= --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Professeur *</label>

                    <button type="button"
                        class="select-btn w-full px-5 py-4 rounded-2xl border border-gray-200 text-left bg-white flex justify-between items-center"
                        data-target="professeur">

                        <span id="professeur-text">-- Sélectionner un professeur --</span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>

                    </button>

                    <input type="hidden" name="professeur_id" id="professeur">

                    <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border rounded-2xl shadow-lg max-h-60 overflow-y-auto">
                        @foreach($professeurs as $prof)
                            <div class="px-5 py-3 hover:bg-gray-50 cursor-pointer select-option"
                                 data-value="{{ $prof->id }}"
                                 data-text="{{ $prof->user->name }}"
                                 data-target="professeur">
                                {{ $prof->user->name }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ================= JOUR ================= --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jour *</label>

                    <button type="button"
                        class="select-btn w-full px-5 py-4 rounded-2xl border border-gray-200 text-left bg-white flex justify-between items-center"
                        data-target="jour">

                        <span id="jour-text">-- Sélectionner un jour --</span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>

                    </button>

                    <input type="hidden" name="jour" id="jour">

                    <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border rounded-2xl shadow-lg">
                        @foreach($jours as $jour)
                            <div class="px-5 py-3 hover:bg-gray-50 cursor-pointer select-option"
                                 data-value="{{ $jour }}"
                                 data-text="{{ $jour }}"
                                 data-target="jour">
                                {{ $jour }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ================= HEURES ================= --}}
                <div class="grid grid-cols-2 gap-6">

                    <input type="time" name="heure_debut"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200">

                    <input type="time" name="heure_fin"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200">

                </div>

                {{-- ================= SALLE ================= --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Salle *</label>

                    <button type="button"
                        class="select-btn w-full px-5 py-4 rounded-2xl border border-gray-200 text-left bg-white flex justify-between items-center"
                        data-target="salle">

                        <span id="salle-text">-- Sélectionner une salle --</span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>

                    </button>

                    <input type="hidden" name="salle_id" id="salle">

                    <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border rounded-2xl shadow-lg max-h-60 overflow-y-auto">
                        @foreach($salles as $salle)
                            <div class="px-5 py-3 hover:bg-gray-50 cursor-pointer select-option"
                                 data-value="{{ $salle->id }}"
                                 data-text="{{ $salle->nom }}"
                                 data-target="salle">
                                {{ $salle->nom }}
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="flex gap-4 mt-10">

                <button type="submit"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-2xl font-semibold">

                    Enregistrer

                </button>

                <a href="{{ route('admin.emplois.show-by-classe', request('classe_id')) }}"
                   class="flex-1 text-center border border-gray-200 hover:bg-gray-50 py-4 rounded-2xl font-medium">

                    Annuler

                </a>

            </div>

        </form>

    </div>
</div>

{{-- JS --}}
<script>
document.addEventListener("click", function (e) {

    // OPEN / CLOSE
    if (e.target.closest(".select-btn")) {
        let btn = e.target.closest(".select-btn");
        let target = btn.dataset.target;

        document.querySelectorAll(".select-dropdown").forEach(d => d.classList.add("hidden"));

        let dropdown = btn.parentElement.querySelector(".select-dropdown");
        dropdown.classList.toggle("hidden");
    }

    // SELECT OPTION
    if (e.target.classList.contains("select-option")) {

        let value = e.target.dataset.value;
        let text = e.target.dataset.text;
        let target = e.target.dataset.target;

        document.getElementById(target).value = value;
        document.getElementById(target + "-text").innerText = text;

        e.target.closest(".select-dropdown").classList.add("hidden");
    }

    // CLICK OUTSIDE CLOSE
    if (!e.target.closest(".relative")) {
        document.querySelectorAll(".select-dropdown").forEach(d => d.classList.add("hidden"));
    }

});
</script>

@endsection
