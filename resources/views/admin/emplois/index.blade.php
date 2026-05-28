@extends('layouts.admin')

@section('title', 'Emplois du Temps - MonEcole')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
            Emplois du Temps
        </h1>

        <p class="text-gray-600 mt-2">
            Sélectionnez une classe pour consulter son emploi du temps
        </p>
    </div>

    <!-- GRID -->
    @if($classes->count() > 0)

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($classes as $classe)

                <div class="group bg-white border border-gray-100 hover:border-blue-300
                            rounded-3xl p-6 transition-all duration-300
                            hover:shadow-lg hover:-translate-y-1">

                    <!-- HEADER CARD -->
                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 group-hover:text-blue-600 transition">
                                {{ $classe->nom }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $classe->filiere->nom ?? 'Filière non définie' }}
                            </p>
                        </div>

                        <span class="px-3 py-1 text-xs font-semibold
                                     bg-blue-50 text-blue-600 rounded-full">
                            {{ $classe->niveau }}
                        </span>

                    </div>

                    <!-- INFO -->
                    <div class="mt-6 pt-6 border-t border-gray-100 text-sm text-gray-600">

                        <div class="flex items-center justify-between">
                            <span>Année académique</span>
                            <span class="font-medium text-gray-800">
                                {{ $classe->anneeAcademique->libelle ?? '—' }}
                            </span>
                        </div>

                    </div>

                    <!-- BUTTON -->
                    <a href="{{ route('admin.emplois.by-classe', $classe) }}"
                       class="mt-6 inline-flex items-center justify-center w-full
                              bg-white border border-gray-200 text-gray-700
                              hover:bg-blue-600 hover:text-white hover:border-blue-600
                              py-3.5 rounded-2xl font-medium transition-all duration-300">

                        Voir l'emploi du temps

                        <i class="fas fa-arrow-right ml-2 text-sm"></i>

                    </a>

                </div>

            @endforeach

        </div>

    @else

        <!-- EMPTY STATE -->
        <div class="bg-white border border-dashed border-gray-300
                    rounded-3xl py-20 text-center">

            <div class="text-gray-400 mb-4">
                <i class="fas fa-calendar-times text-4xl"></i>
            </div>

            <h3 class="text-xl font-semibold text-gray-700">
                Aucune classe disponible
            </h3>

            <p class="text-gray-500 mt-2">
                Ajoutez des classes pour générer les emplois du temps
            </p>

        </div>

    @endif

</div>

@endsection
