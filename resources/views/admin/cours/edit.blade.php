@extends('layouts.admin')

@section('title', 'Modifier le Cours - EduGest')

@section('admin-content')

<style>
    .form-select {
        transition: border-color .15s, box-shadow .15s;
    }
    .form-select:focus {
        outline: none;
        border-color: #243f73;
        box-shadow: 0 0 0 3px rgba(36,63,115,.08);
    }
    .form-section-title {
        display: flex; align-items: center; gap: 8px;
        font-size: .72rem; font-weight: 700;
        color: #94a3b8; text-transform: uppercase; letter-spacing: .08em;
        margin-bottom: 1.1rem;
    }
</style>

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="mb-8">
        <div class="flex items-center gap-2.5 mb-1.5">
            <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center">
                <i class="fas fa-pen text-slate-600 text-sm"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                Modifier le cours
            </h1>
        </div>

        <p class="text-sm text-gray-500 ml-11.5">
            {{ $cour->matiere->nom ?? 'Cours' }}
            <span class="text-gray-300 mx-1.5">•</span>
            {{ $cour->classe->nom ?? '—' }}
        </p>
    </div>

    {{-- ═══════ CARD ═══════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">

        <form method="POST" action="{{ route('admin.cours.update', $cour) }}">
            @csrf
            @method('PUT')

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
                        <select name="matiere_id"
                                class="form-select w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-700 bg-white"
                                required>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}"
                                    {{ $cour->matiere_id == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Professeur --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Professeur <span class="text-red-400">*</span>
                        </label>
                        <select name="professeur_id"
                                class="form-select w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-700 bg-white"
                                required>
                            @foreach($professeurs as $prof)
                                <option value="{{ $prof->id }}"
                                    {{ $cour->professeur_id == $prof->id ? 'selected' : '' }}>
                                    {{ $prof->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            {{-- ═══ SECTION : CLASSE ET SALLE ═══ --}}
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
                        <select name="classe_id"
                                class="form-select w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-700 bg-white"
                                required>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}"
                                    {{ $cour->classe_id == $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Salle --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Salle
                        </label>
                        <select name="salle_id"
                                class="form-select w-full border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-700 bg-white">
                            <option value="">Sans salle</option>
                            @foreach($salles as $salle)
                                <option value="{{ $salle->id }}"
                                    {{ $cour->salle_id == $salle->id ? 'selected' : '' }}>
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
                    Enregistrer les modifications
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
