@extends('layouts.professeur')

@section('title', 'Mes Évaluations')

@section('prof-content')

<div class="min-h-screen bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">

            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center shadow-sm border border-slate-200">
                        <i class="fas fa-clipboard-list text-slate-700"></i>
                    </div>

                    <h1 class="text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight">
                        Mes Évaluations
                    </h1>
                </div>

                <p class="text-sm text-slate-500 max-w-md">
                    Gérez vos contrôles, devoirs et examens avec une interface claire et structurée.
                </p>
            </div>

            <a href="{{ route('professeur.evaluations.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3
                      bg-slate-900 text-white rounded-2xl font-medium
                      hover:bg-slate-800 active:scale-[0.98]
                      transition shadow-md shadow-slate-900/10">

                <i class="fas fa-plus text-sm"></i>
                Nouvelle évaluation
            </a>

        </div>

        @if($evaluations->isEmpty())

            <!-- EMPTY STATE -->
            <div class="bg-white border border-slate-200/60 rounded-3xl p-16 text-center shadow-sm">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-file-alt text-xl text-slate-500"></i>
                </div>

                <h3 class="mt-6 text-lg font-semibold text-slate-900">
                    Aucune évaluation
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Crée ta première évaluation pour commencer à organiser tes cours.
                </p>

                <a href="{{ route('professeur.evaluations.create') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-3
                          bg-slate-900 text-white rounded-2xl hover:bg-slate-800 transition shadow-sm">
                    <i class="fas fa-plus"></i>
                    Créer une évaluation
                </a>

            </div>

        @else

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                @foreach($evaluations as $evaluation)

                    <!-- CARD -->
                    <div class="bg-white rounded-3xl border border-slate-200/60
                                shadow-sm hover:shadow-md transition-all duration-300
                                hover:-translate-y-[2px] overflow-hidden">

                        <!-- HEADER CARD -->
                        <div class="p-6 border-b border-slate-100">

                            <div class="flex items-start justify-between gap-4">

                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">
                                        {{ $evaluation->titre }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $evaluation->cours->matiere->nom ?? 'Matière' }}
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        {{ $evaluation->cours->classe->nom ?? 'Classe' }}
                                    </p>
                                </div>

                                <!-- STATUS -->
                                @if($evaluation->is_published)
                                    <span class="px-3 py-1 text-xs font-medium rounded-full
                                                 bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Publié
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full
                                                 bg-amber-50 text-amber-700 border border-amber-200">
                                        Brouillon
                                    </span>
                                @endif

                            </div>

                        </div>

                        <!-- BODY -->
                        <div class="p-6 space-y-3 text-sm">

                            <div class="flex justify-between">
                                <span class="text-slate-500">Type</span>
                                <span class="font-medium text-slate-800">
                                    {{ $evaluation->type }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-slate-500">Date</span>
                                <span class="font-medium text-slate-800">
                                    {{ $evaluation->date_evaluation
                                        ? \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y')
                                        : '—' }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-slate-500">Semestre</span>
                                <span class="font-medium text-slate-800">
                                    {{ $evaluation->semestre }}
                                </span>
                            </div>

                        </div>

                        <!-- ACTIONS -->
                        <div class="p-6 pt-0 space-y-3">

                            <div class="grid grid-cols-2 gap-3">

                                <a href="{{ route('professeur.notes.create-for-evaluation', $evaluation) }}"
                                   class="text-center py-3 rounded-2xl bg-slate-900 text-white text-sm font-medium
                                          hover:bg-slate-800 transition shadow-sm">
                                    Notes
                                </a>

                                <a href="{{ route('professeur.notes.show', $evaluation) }}"
                                   class="text-center py-3 rounded-2xl border border-slate-200 text-slate-700 text-sm font-medium
                                          hover:bg-slate-50 transition">
                                    Voir
                                </a>

                            </div>

                            <form action="{{ route('professeur.evaluations.publish', $evaluation) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="w-full py-3 rounded-2xl text-sm font-medium transition
                                        {{ $evaluation->is_published
                                            ? 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                                            : 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm' }}">
                                    {{ $evaluation->is_published ? 'Dépublier' : 'Publier' }}
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>
</div>

@endsection
