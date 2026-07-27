@extends('layouts.admin')

@section('title', 'Créer un Nouveau Cours - MonEcole')

@section('admin-content')

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="mb-8">
        <div class="flex items-center gap-2.5 mb-1.5">
            <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center">
                <i class="fas fa-book text-slate-600 text-sm"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                Créer un nouveau cours
            </h1>
        </div>

        <p class="text-sm text-gray-500 ml-11.5">
            Année académique :
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold ml-1">
                {{ $anneeActive->libelle ?? 'Non définie' }}
            </span>
        </p>
    </div>

    {{-- ═══════ CARD ═══════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">

        <form method="POST" action="{{ route('admin.cours.store') }}">
            @csrf

            {{-- ═══ SECTION : AFFECTATION PÉDAGOGIQUE ═══ --}}
            <div class="mb-8">
                <p class="form-section-title">
                    <i class="fas fa-chalkboard-teacher text-[10px]"></i>
                    Affectation pédagogique
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Matière --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Matière <span class="text-red-400">*</span>
                        </label>
                        <select id="matiereSelect" name="matiere_id" required>
                            <option value="">Sélectionner une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}">
                                    {{ $matiere->nom }} (Coeff: {{ $matiere->coefficient }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Professeur --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Professeur <span class="text-red-400">*</span>
                        </label>
                        <select id="professeurSelect" name="professeur_id" required>
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $prof)
                                <option value="{{ $prof->id }}">
                                    {{ $prof->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            {{-- ═══ SECTION : LOCALISATION ═══ --}}
            <div class="mb-2 pt-6 border-t border-gray-100">
                <p class="form-section-title">
                    <i class="fas fa-location-dot text-[10px]"></i>
                    Classe et salle
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Classe --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Classe <span class="text-red-400">*</span>
                        </label>
                        <select id="classeSelect" name="classe_id" required>
                            <option value="">Sélectionner une classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}">
                                    {{ $classe->nom }} ({{ $classe->filiere->nom ?? 'Sans filière' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Salle --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Salle
                        </label>
                        <select id="salleSelect" name="salle_id">
                            <option value="">Sans salle</option>
                            @foreach($salles as $salle)
                                <option value="{{ $salle->id }}">
                                    {{ $salle->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="flex flex-col md:flex-row gap-3 mt-10 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.cours.index') }}"
                   class="flex-1 text-center py-3.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 text-sm font-medium transition">
                    Annuler
                </a>
                <button type="submit"
                        class="flex-1 bg-[#243f73] hover:bg-[#1d335d] text-white py-3.5 rounded-xl text-sm font-semibold shadow-sm transition">
                    <i class="fas fa-check mr-1.5 text-xs"></i>
                    Créer le cours
                </button>
            </div>

        </form>

    </div>
</div>

<style>
.form-section-title {
    display: flex; align-items: center; gap: 8px;
    font-size: .72rem; font-weight: 700;
    color: #94a3b8; text-transform: uppercase; letter-spacing: .08em;
    margin-bottom: 1.1rem;
}

/* ── Tom Select — style sobre ── */
.ts-wrapper .ts-control {
    min-height: 50px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 10px 14px;
    font-size: 14px;
    background-color: #fff;
    cursor: pointer;
    transition: border-color .15s, box-shadow .15s;
}

.ts-wrapper .ts-control:hover {
    border-color: #cbd5e1;
}

/* Supprimer le curseur clignotant */
.ts-wrapper.single .ts-control input {
    display: none !important;
}

.ts-wrapper.focus .ts-control {
    border-color: #243f73;
    box-shadow: 0 0 0 3px rgba(36,63,115,.08);
}

/* Liste déroulante */
.ts-dropdown {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-top: 6px;
    box-shadow: 0 10px 24px -6px rgba(15,23,42,.1),
                0 4px 8px -4px rgba(15,23,42,.06);
    overflow: hidden;
}

/* Options — sans puce décorative, simples et lisibles */
.ts-dropdown .option {
    padding: 11px 16px;
    font-size: 13.5px;
    color: #374151;
}

.ts-dropdown .option:hover {
    background: #f8fafc;
}

.ts-dropdown .active {
    background: #f0f3f9;
    color: #243f73;
    font-weight: 600;
}

.ts-dropdown .no-results {
    padding: 12px 16px;
    font-size: 13px;
    color: #9ca3af;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const config = {
        create: false,
        allowEmptyOption: true,
        maxOptions: 100,
        searchField: ['text'],
        placeholder: 'Sélectionner...',
        hideSelected: true,
        closeAfterSelect: true
    };

    new TomSelect('#matiereSelect', config);
    new TomSelect('#professeurSelect', config);
    new TomSelect('#classeSelect', config);
    new TomSelect('#salleSelect', config);
});
</script>

@endsection
