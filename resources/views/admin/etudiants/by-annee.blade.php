@extends('layouts.admin')

@section('title', 'Étudiants par Année - EduGest')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
                Gestion des Étudiants
            </h1>

            <p class="text-gray-600 mt-2">
                Sélectionnez une année académique pour consulter les étudiants
            </p>
        </div>

        <a href="{{ route('admin.etudiants.create') }}"
           class="inline-flex items-center justify-center gap-3
                  bg-blue-600 hover:bg-blue-700 text-white
                  px-6 py-3.5 rounded-2xl font-medium
                  transition shadow-sm hover:shadow-md">

            <i class="fas fa-plus"></i>
            Nouvel Étudiant
        </a>

    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($annees as $annee)

            <div class="group bg-white border border-gray-100
                        rounded-3xl p-7
                        hover:border-blue-300 hover:shadow-lg
                        transition-all duration-300 hover:-translate-y-1">

                <!-- HEADER -->
                <div class="flex items-start justify-between">

                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                            Année académique
                        </span>

                        <h2 class="mt-2 text-2xl font-bold text-gray-800 group-hover:text-blue-600 transition">
                            {{ $annee->libelle }}
                        </h2>
                    </div>

                    <!-- ICON -->
                    <div class="w-12 h-12 rounded-2xl bg-blue-50
                                flex items-center justify-center
                                group-hover:bg-blue-100 transition">

                        <i class="fas fa-graduation-cap text-blue-600"></i>

                    </div>

                </div>

                <!-- COUNT -->
                <div class="mt-10">

                    <p class="text-5xl font-extrabold text-blue-600">
                        {{ $annee->etudiants_count ?? 0 }}
                    </p>

                    <p class="text-gray-500 mt-2">
                        Étudiants inscrits
                    </p>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('admin.etudiants.classes-by-annee', $annee) }}"
                   class="mt-8 inline-flex items-center justify-center w-full
                          bg-white border border-gray-200
                          text-gray-700 font-medium
                          py-3.5 rounded-2xl
                          hover:bg-blue-600 hover:text-white hover:border-blue-600
                          transition-all duration-300">

                    Voir les classes

                    <i class="fas fa-arrow-right ml-2 text-sm"></i>

                </a>

            </div>

        @endforeach

    </div>

</div>

@endsection
