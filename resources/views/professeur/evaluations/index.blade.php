@extends('layouts.professeur')

@section('title', 'Mes Évaluations')

@section('prof-content')

<div class="min-h-screen bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 py-8">

        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">
                    Mes Évaluations
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Gérez vos contrôles, devoirs et examens.
                </p>
            </div>

            <a href="{{ route('professeur.evaluations.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-slate-900 text-white rounded-xl font-medium hover:bg-slate-800 transition">
                <i class="fas fa-plus text-sm"></i>
                Nouvelle évaluation
            </a>

        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Total évaluations</p>
                <h3 class="mt-2 text-3xl font-bold text-slate-900">
                    {{ $evaluations->count() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Publiées</p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                    {{ $evaluations->where('is_published', true)->count() }}
                </h3>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">Brouillons</p>
                <h3 class="mt-2 text-3xl font-bold text-amber-600">
                    {{ $evaluations->where('is_published', false)->count() }}
                </h3>
            </div>

        </div>

        @if($evaluations->isEmpty())

            <!-- Empty State -->
            <div class="bg-white border border-dashed border-slate-300 rounded-3xl p-16 text-center">

                <div class="w-16 h-16 mx-auto flex items-center justify-center rounded-2xl bg-slate-100 mb-5">
                    <i class="fas fa-file-alt text-2xl text-slate-500"></i>
                </div>

                <h3 class="text-lg font-semibold text-slate-800">
                    Aucune évaluation disponible
                </h3>

                <p class="mt-2 text-slate-500">
                    Commencez par créer votre première évaluation.
                </p>

                <a href="{{ route('professeur.evaluations.create') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-3 bg-slate-900 text-white rounded-xl hover:bg-slate-800 transition">
                    <i class="fas fa-plus"></i>
                    Créer une évaluation
                </a>

            </div>

        @else

            <!-- Liste -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                @foreach($evaluations as $evaluation)

                    <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden hover:shadow-lg transition duration-300">

                        <!-- Bandeau -->
                        <div class="px-6 py-4 border-b border-slate-100">

                            <div class="flex items-start justify-between gap-4">

                                <div>
                                    <h3 class="font-semibold text-lg text-slate-900">
                                        {{ $evaluation->titre }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $evaluation->cours->matiere->nom ?? 'Matière' }}
                                    </p>

                                    <p class="text-sm text-slate-500">
                                        {{ $evaluation->cours->classe->nom ?? 'Classe' }}
                                    </p>
                                </div>

                                @if($evaluation->is_published)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                        Publié
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                        Brouillon
                                    </span>
                                @endif

                            </div>

                        </div>

                        <!-- Infos -->
                        <div class="p-6">

                            <div class="space-y-4">

                                <div class="flex justify-between">
                                    <span class="text-sm text-slate-500">Type</span>
                                    <span class="text-sm font-medium text-slate-800">
                                        {{ $evaluation->type }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm text-slate-500">Date</span>
                                    <span class="text-sm font-medium text-slate-800">
                                        {{ $evaluation->date_evaluation
                                            ? \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y')
                                            : 'Non définie' }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm text-slate-500">Semestre</span>
                                    <span class="text-sm font-medium text-slate-800">
                                        {{ $evaluation->semestre }}
                                    </span>
                                </div>

                            </div>

                            <!-- Actions -->
                            <div class="grid grid-cols-2 gap-3 mt-6">

                                <a href="{{ route('professeur.notes.create-for-evaluation', $evaluation) }}"
                                   class="text-center py-3 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
                                    Saisir notes
                                </a>

                                <a href="{{ route('professeur.notes.show', $evaluation) }}"
                                   class="text-center py-3 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                                    Voir notes
                                </a>

                            </div>

                            <form action="{{ route('professeur.evaluations.publish', $evaluation) }}"
                                  method="POST"
                                  class="mt-3">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="w-full py-3 rounded-xl text-sm font-medium transition
                                        {{ $evaluation->is_published
                                            ? 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                                            : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                    {{ $evaluation->is_published
                                        ? 'Dépublier'
                                        : 'Publier aux étudiants' }}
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
