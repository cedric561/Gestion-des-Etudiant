@extends('layouts.admin')

@section('title', 'Étudiants par Année - MonEcole')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-8">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Gestion des Étudiants
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Sélectionnez une année académique
            </p>
        </div>
        <div style="margin-right: -550px;">
            <a href="{{ route('admin.etudiants.import.form') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-2 py-2 rounded-xl flex items-center gap-4">
                <i class="fas fa-file-import"></i> Importer CSV
            </a>
          </div>

        <a href="{{ route('admin.etudiants.create') }}"
           class="inline-flex items-center gap-2
                  bg-indigo-600 hover:bg-indigo-700
                  text-white px-4 py-2.5 rounded-xl
                  text-sm font-medium shadow-sm
                  transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvel étudiant
        </a>


    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        @foreach($annees as $annee)

            <div class="group bg-white border border-gray-100
                        rounded-2xl p-5
                        hover:border-indigo-200 hover:shadow-md
                        transition-all duration-200">

                <!-- HEADER -->
                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-xs font-medium text-indigo-600">
                            Année académique
                        </p>

                        <h2 class="mt-1 text-lg font-semibold text-gray-900
                                   group-hover:text-indigo-600 transition">
                            {{ $annee->libelle }}
                        </h2>
                    </div>

                    <div class="w-10 h-10 rounded-xl bg-indigo-50
                                flex items-center justify-center
                                text-indigo-600">

                        <i class="fas fa-graduation-cap text-sm"></i>

                    </div>

                </div>

                <!-- COUNT -->
                <div class="mt-6 flex items-end justify-between">

                    <div>
                        <p class="text-3xl font-bold text-indigo-600">
                            {{ $annee->etudiants_count ?? 0 }}
                        </p>
                        <p class="text-xs text-gray-500">
                            étudiants
                        </p>
                    </div>

                    <span class="text-xs text-gray-400">
                        total
                    </span>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('admin.etudiants.classes-by-annee', $annee) }}"
                   class="mt-5 inline-flex items-center justify-center w-full
                          bg-gray-50 border border-gray-100
                          text-gray-700 text-sm font-medium
                          py-2.5 rounded-xl
                          hover:bg-indigo-600 hover:text-white
                          transition">

                    Voir les classes

                    <i class="fas fa-arrow-right ml-2 text-xs"></i>

                </a>

            </div>

        @endforeach

    </div>

</div>

@endsection
