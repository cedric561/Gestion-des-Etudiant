@extends('layouts.admin')

@section('title', 'Gestion des Notes - EduGest')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
            Gestion des Notes
        </h1>
        <p class="text-gray-600 mt-2">
            Sélectionnez une classe pour consulter et gérer les notes par semestre
        </p>
    </div>

    <!-- GRID DES CLASSES -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($classes as $classe)
            <div class="group bg-white border border-gray-100 hover:border-blue-300
                        rounded-3xl p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">

                <!-- En-tête -->
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 group-hover:text-blue-600 transition">
                            {{ $classe->nom }}
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $classe->filiere->nom ?? 'Filière non définie' }}
                        </p>
                    </div>

                    <span class="px-3 py-1 text-xs font-semibold bg-blue-50 text-blue-600 rounded-full">
                        {{ $classe->niveau ?? '—' }}
                    </span>
                </div>

                <!-- Année académique -->
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <p class="text-xs text-gray-500">Année académique</p>
                    <p class="font-medium text-gray-700 mt-1">
                        {{ $classe->anneeAcademique->libelle ?? '2026-2027' }}
                    </p>
                </div>

                <!-- Bouton -->
                <a href="{{ route('admin.notes.show-by-classe', $classe) }}"
                   class="mt-8 inline-flex items-center justify-center w-full
                          bg-white border border-gray-200 text-gray-700
                          hover:bg-blue-600 hover:text-white hover:border-blue-600
                          py-3.5 rounded-2xl font-medium transition-all duration-300">

                    Gérer les notes
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>

            </div>
        @empty
            <!-- État vide -->
            <div class="col-span-full bg-white border border-dashed border-gray-300 rounded-3xl py-20 text-center">
                <i class="fas fa-clipboard-list text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700">Aucune classe disponible</h3>
                <p class="text-gray-500 mt-2">Ajoutez des classes pour commencer à gérer les notes.</p>
            </div>
        @endforelse

    </div>

</div>

@endsection
