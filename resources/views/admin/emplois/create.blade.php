@extends('layouts.admin')

@section('title', 'Ajouter un Créneau')

@section('admin-content')

<style>
    .select-btn { transition: border-color .15s, box-shadow .15s; }
    .select-btn:hover { border-color: #cbd5e1; }
    .select-btn.is-open { border-color: #243f73; box-shadow: 0 0 0 3px rgba(36,63,115,.08); }

    .select-option { transition: background .1s; }
    .select-option.selected { background: #f0f3f9; color: #243f73; font-weight: 600; }

    .time-input:focus, .select-btn:focus { outline: none; }

    .form-section-title {
        display: flex; align-items: center; gap: 8px;
        font-size: .72rem; font-weight: 700;
        color: #94a3b8; text-transform: uppercase; letter-spacing: .08em;
        margin-bottom: 1.1rem;
    }
</style>

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="mb-8">
        <div class="flex items-center gap-2.5 mb-1.5">
            <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center">
                <i class="fas fa-calendar-plus text-slate-600 text-sm"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                Ajouter un créneau horaire
            </h1>
        </div>
        <p class="text-sm text-gray-500 ml-11.5">
            Planifiez un cours dans l'emploi du temps de la classe.
        </p>
    </div>

    {{-- ═══════ CARD ═══════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">

        <form method="POST" action="{{ route('admin.emplois.store') }}">
            @csrf

            <input type="hidden" name="emploi_id" value="{{ $emploi?->id ?? request('emploi_id') }}">

            {{-- ═══ SECTION : AFFECTATION ═══ --}}
            <div class="mb-8">
                <p class="form-section-title">
                    <i class="fas fa-diagram-project text-[10px]"></i>
                    Affectation
                </p>

                <div class="grid grid-cols-1 gap-5">

                    {{-- CLASSE --}}
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Classe <span class="text-red-400">*</span></label>

                        <button type="button"
                                id="classe-btn"
                                data-target="classe"
                                class="select-btn w-full px-4 py-3.5 rounded-xl border border-gray-200 text-left bg-white flex justify-between items-center text-sm">

                            <span id="classe-text" class="{{ request('classe_id') ? 'text-gray-800 font-medium' : 'text-gray-400' }}">
                                {{ request('classe_id')
                                    ? ($classes->firstWhere('id', request('classe_id'))->nom ?? 'Sélectionner une classe')
                                    : 'Sélectionner une classe' }}
                            </span>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>

                        <input type="hidden" name="classe_id" id="classe" value="{{ request('classe_id') }}">

                        <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            @foreach($classes as $classe)
                                <div class="px-4 py-3 text-sm hover:bg-gray-50 cursor-pointer select-option"
                                    data-value="{{ $classe->id }}"
                                    data-text="{{ $classe->nom }}"
                                    data-target="classe">
                                    {{ $classe->nom }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- MATIÈRE --}}
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Matière <span class="text-red-400">*</span></label>

                            <button type="button"
                                class="select-btn w-full px-4 py-3.5 rounded-xl border border-gray-200 text-left bg-white flex justify-between items-center text-sm"
                                data-target="matiere">

                                <span id="matiere-text" class="text-gray-400">Sélectionner</span>
                                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                            </button>

                            <input type="hidden" name="matiere_id" id="matiere">

                            <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                                @foreach($matieres as $matiere)
                                    <div class="px-4 py-3 text-sm hover:bg-gray-50 cursor-pointer select-option"
                                         data-value="{{ $matiere->id }}"
                                         data-text="{{ $matiere->nom }}"
                                         data-target="matiere">
                                        {{ $matiere->nom }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- PROF --}}
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Professeur <span class="text-red-400">*</span></label>

                            <button type="button"
                                class="select-btn w-full px-4 py-3.5 rounded-xl border border-gray-200 text-left bg-white flex justify-between items-center text-sm"
                                data-target="professeur">

                                <span id="professeur-text" class="text-gray-400">Sélectionner</span>
                                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                            </button>

                            <input type="hidden" name="professeur_id" id="professeur">

                            <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                                @foreach($professeurs as $prof)
                                    <div class="px-4 py-3 text-sm hover:bg-gray-50 cursor-pointer select-option"
                                         data-value="{{ $prof->id }}"
                                         data-text="{{ $prof->user->name }}"
                                         data-target="professeur">
                                        {{ $prof->user->name }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- ═══ SECTION : HORAIRE ═══ --}}
            <div class="mb-8 pt-6 border-t border-gray-100">
                <p class="form-section-title">
                    <i class="fas fa-clock text-[10px]"></i>
                    Horaire
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- JOUR --}}
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jour <span class="text-red-400">*</span></label>

                        <button type="button"
                            class="select-btn w-full px-4 py-3.5 rounded-xl border border-gray-200 text-left bg-white flex justify-between items-center text-sm"
                            data-target="jour">

                            <span id="jour-text" class="text-gray-400">Sélectionner</span>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>

                        <input type="hidden" name="jour" id="jour">

                        <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg">
                            @foreach($jours as $jour)
                                <div class="px-4 py-3 text-sm hover:bg-gray-50 cursor-pointer select-option"
                                     data-value="{{ $jour }}"
                                     data-text="{{ $jour }}"
                                     data-target="jour">
                                    {{ $jour }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- HEURES --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Début <span class="text-red-400">*</span></label>
                            <input type="time" name="heure_debut" required
                                class="time-input w-full px-3.5 py-3.5 rounded-xl border border-gray-200 text-sm text-gray-700 focus:border-[#243f73] focus:ring-2 focus:ring-[#243f73]/10 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Fin <span class="text-red-400">*</span></label>
                            <input type="time" name="heure_fin" required
                                class="time-input w-full px-3.5 py-3.5 rounded-xl border border-gray-200 text-sm text-gray-700 focus:border-[#243f73] focus:ring-2 focus:ring-[#243f73]/10 transition">
                        </div>
                    </div>

                </div>
            </div>

            {{-- ═══ SECTION : LIEU ═══ --}}
            <div class="mb-2 pt-6 border-t border-gray-100">
                <p class="form-section-title">
                    <i class="fas fa-location-dot text-[10px]"></i>
                    Lieu
                </p>

                {{-- SALLE --}}
                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Salle <span class="text-red-400">*</span></label>

                    <button type="button"
                        class="select-btn w-full px-4 py-3.5 rounded-xl border border-gray-200 text-left bg-white flex justify-between items-center text-sm"
                        data-target="salle">

                        <span id="salle-text" class="text-gray-400">Sélectionner une salle</span>
                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                    </button>

                    <input type="hidden" name="salle_id" id="salle">

                    <div class="select-dropdown hidden absolute z-50 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                        @foreach($salles as $salle)
                            <div class="px-4 py-3 text-sm hover:bg-gray-50 cursor-pointer select-option"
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
            <div class="flex gap-3 mt-10 pt-6 border-t border-gray-100">

                <a href="{{ route('admin.emplois.show-by-classe', request('classe_id')) }}"
                   class="flex-1 text-center border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 py-3.5 rounded-xl text-sm font-medium transition">
                    Annuler
                </a>

                <button type="submit"
                    class="flex-1 bg-[#243f73] hover:bg-[#1d335d] text-white py-3.5 rounded-xl text-sm font-semibold shadow-sm transition">
                    <i class="fas fa-check mr-1.5 text-xs"></i>
                    Enregistrer le créneau
                </button>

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

        document.querySelectorAll(".select-btn").forEach(b => { if (b !== btn) b.classList.remove("is-open"); });
        document.querySelectorAll(".select-dropdown").forEach(d => {
            if (d !== btn.parentElement.querySelector(".select-dropdown")) d.classList.add("hidden");
        });

        let dropdown = btn.parentElement.querySelector(".select-dropdown");
        dropdown.classList.toggle("hidden");
        btn.classList.toggle("is-open", !dropdown.classList.contains("hidden"));
    }

    // SELECT OPTION
    if (e.target.classList.contains("select-option")) {

        let value  = e.target.dataset.value;
        let text   = e.target.dataset.text;
        let target = e.target.dataset.target;

        document.getElementById(target).value = value;

        let label = document.getElementById(target + "-text");
        label.innerText = text;
        label.classList.remove("text-gray-400");
        label.classList.add("text-gray-800", "font-medium");

        e.target.closest(".select-dropdown").querySelectorAll(".select-option").forEach(o => o.classList.remove("selected"));
        e.target.classList.add("selected");

        let dropdown = e.target.closest(".select-dropdown");
        dropdown.classList.add("hidden");
        dropdown.previousElementSibling?.classList.remove("is-open");
    }

    // CLICK OUTSIDE CLOSE
    if (!e.target.closest(".relative")) {
        document.querySelectorAll(".select-dropdown").forEach(d => d.classList.add("hidden"));
        document.querySelectorAll(".select-btn").forEach(b => b.classList.remove("is-open"));
    }

});
</script>

@endsection
