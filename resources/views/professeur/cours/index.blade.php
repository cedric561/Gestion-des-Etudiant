@extends('layouts.professeur')

@section('title', 'Mes Cours - MonEcole')

@section('prof-content')

<style>
    .course-row { transition: border-color .15s, box-shadow .15s, background .15s; }
    .course-row:hover {
        border-color: #c7d2fe;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
        background: #fafafa;
    }
    .icon-tile {
        width: 46px; height: 46px; border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        background: #eef2ff; color: #4f46e5; flex-shrink: 0;
    }
    .meta-block { min-width: 64px; }
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: .7rem; font-weight: 600;
        padding: 4px 10px; border-radius: 9999px;
        background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7;
    }
    .status-dot { width: 5px; height: 5px; border-radius: 9999px; background: #22c55e; }
</style>

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="flex items-end justify-between mb-8 pb-6 border-b border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Mes cours</h1>
            <p class="text-sm text-gray-500 mt-1">Liste de tous vos cours assignés pour l'année en cours</p>
        </div>

        <div class="text-right">
            <p class="text-3xl font-bold text-gray-900 leading-none">{{ $cours->count() }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1 uppercase tracking-wide">cours au total</p>
        </div>
    </div>

    {{-- ═══════ LISTE DES COURS ═══════ --}}
    @forelse($cours as $cour)

        <div class="course-row w-full border border-gray-200 bg-white rounded-2xl mb-3">

            <div class="flex items-center justify-between px-6 py-5 gap-4 flex-wrap">

                {{-- LEFT --}}
                <div class="flex items-center gap-4 min-w-0">

                    <div class="icon-tile">
                        <i class="bi bi-book text-lg"></i>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-[15px] font-semibold text-gray-900 truncate">
                            {{ $cour->matiere->nom }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            Classe : <span class="text-gray-700 font-medium">{{ $cour->classe->nom }}</span>
                        </p>
                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="flex items-center gap-7 text-sm shrink-0">

                    <div class="meta-block text-center">
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide mb-0.5">Coef</p>
                        <p class="font-semibold text-gray-800">
                            {{ $cour->matiere->coefficient }}
                        </p>
                    </div>

                    <div class="meta-block text-center">
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide mb-0.5">Salle</p>
                        <p class="font-semibold text-gray-800">
                            {{ $cour->salle->nom ?? '—' }}
                        </p>
                    </div>

                    <span class="status-badge">
                        <span class="status-dot"></span>
                        Actif
                    </span>

                </div>

            </div>

        </div>

    @empty

        {{-- ═══════ EMPTY STATE ═══════ --}}
        <div class="border border-dashed border-gray-200 rounded-2xl p-16 text-center">
            <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-journal-x text-xl text-gray-400"></i>
            </div>
            <p class="text-gray-800 font-semibold text-sm">Aucun cours assigné</p>
            <p class="text-sm text-gray-500 mt-1">Vous n'avez pas encore de cours pour le moment.</p>
        </div>

    @endforelse

</div>

@endsection
