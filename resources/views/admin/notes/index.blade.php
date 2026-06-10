@extends('layouts.admin')

@section('title', 'Gestion des Notes - MonEcole')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-8">

        <h1 class="text-2xl font-semibold text-gray-900">
            Gestion des Notes
        </h1>


        <p class="text-sm text-gray-500 mt-1">
            Sélectionnez une classe pour gérer les notes par semestre
        </p>
        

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

                <!-- INFO -->
                <div class="mt-5 pt-5 border-t border-gray-100">

                    <p class="text-xs text-gray-500">Année académique</p>
                    <p class="text-sm font-medium text-gray-700 mt-1">
                        {{ $classe->anneeAcademique->libelle ?? '—' }}
                    </p>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('admin.notes.show-by-classe', $classe) }}"
                   class="mt-5 inline-flex items-center justify-center w-full
                          bg-gray-50 border border-gray-100
                          text-gray-700 text-sm font-medium
                          py-2.5 rounded-xl
                          hover:bg-indigo-600 hover:text-white
                          transition">

                    Gérer les notes

                    <i class="fas fa-arrow-right ml-2 text-xs"></i>

                </a>

            </div>

        @empty

            <div class="col-span-full text-center py-16">
                <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Aucune classe disponible</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
