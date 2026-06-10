@extends('layouts.admin')

@section('title', "Classes - $annee->libelle - MonEcole")

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-8">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Classes de {{ $annee->libelle }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Sélectionnez une classe ou ajoutez un étudiant
            </p>
        </div>
          

        <a href="{{ route('admin.etudiants.create') }}"
           class="inline-flex items-center gap-2
                  bg-indigo-600 hover:bg-indigo-700
                  text-white px-4 py-2.5 rounded-xl
                  text-sm font-medium shadow-sm transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvel étudiant

        </a>

    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        @forelse($classes as $classe)

            <div class="group bg-white border border-gray-100
                        rounded-2xl p-5
                        hover:border-indigo-200 hover:shadow-md
                        transition-all duration-200">

                <!-- HEADER -->
                <div class="flex items-start justify-between">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900
                                   group-hover:text-indigo-600 transition">
                            {{ $classe->nom }}
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $classe->filiere->nom ?? 'Filière non définie' }}
                        </p>
                    </div>

                    <span class="text-xs px-3 py-1 rounded-lg
                                 bg-gray-100 text-gray-600">
                        {{ $classe->niveau ?? '—' }}
                    </span>

                </div>

                <!-- COUNT -->
                <div class="mt-6 flex items-end justify-between">

                    <div>
                        <p class="text-3xl font-bold text-indigo-600">
                            {{ $classe->etudiants_count }}
                        </p>
                        <p class="text-xs text-gray-500">
                            étudiants
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-xl bg-indigo-50
                                flex items-center justify-center
                                text-indigo-600">

                        <i class="fas fa-users text-sm"></i>

                    </div>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('admin.etudiants.show-by-classe', $classe) }}"
                   class="mt-5 inline-flex items-center justify-center w-full
                          bg-gray-50 border border-gray-100
                          text-gray-700 text-sm font-medium
                          py-2.5 rounded-xl
                          hover:bg-indigo-600 hover:text-white
                          transition">

                    Voir les étudiants

                    <i class="fas fa-arrow-right ml-2 text-xs"></i>

                </a>

            </div>

        @empty

            <div class="col-span-full text-center py-16">
                <p class="text-gray-500">Aucune classe dans cette année.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
