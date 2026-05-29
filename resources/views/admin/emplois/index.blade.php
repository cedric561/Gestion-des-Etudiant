@extends('layouts.admin')

@section('title', 'Emplois du Temps - MonEcole')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
            Emplois du Temps
        </h1>

        <p class="text-gray-500 mt-2">
            Sélectionnez une classe pour consulter son emploi du temps
        </p>
    </div>

    @if($classes->count() > 0)

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @foreach($classes as $classe)

                <div class="group bg-white border border-gray-100 rounded-2xl p-5
                            hover:border-indigo-200 hover:shadow-md
                            transition-all duration-300 hover:-translate-y-1">

                    <!-- HEADER -->
                    <div class="flex items-start justify-between">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900
                                       group-hover:text-indigo-600 transition">
                                {{ $classe->nom }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $classe->filiere->nom ?? 'Filière non définie' }}
                            </p>
                        </div>

                        <span class="px-3 py-1 text-xs font-medium
                                     bg-indigo-50 text-indigo-600 rounded-full">
                            {{ $classe->niveau ?? '—' }}
                        </span>

                    </div>

                    <!-- INFOS -->
                    <div class="mt-5 text-sm text-gray-600 flex justify-between border-t pt-4 border-gray-100">

                        <span>Année</span>

                        <span class="font-medium text-gray-800">
                            {{ $classe->anneeAcademique->libelle ?? '—' }}
                        </span>

                    </div>

                    <!-- BUTTON -->
                    <a href="{{ route('admin.emplois.by-classe', $classe) }}"
                       class="mt-5 inline-flex items-center justify-center w-full
                              bg-gray-50 border border-gray-200
                              text-gray-700 font-medium
                              py-2.5 rounded-xl
                              hover:bg-indigo-600 hover:text-white hover:border-indigo-600
                              transition-all duration-300">

                        Voir l'emploi du temps
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>

                    </a>

                </div>

            @endforeach

        </div>

    @else

        <!-- EMPTY STATE -->
        <div class="bg-white border border-dashed border-gray-300
                    rounded-2xl py-16 text-center">

            <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>

            <h3 class="text-lg font-semibold text-gray-700">
                Aucune classe disponible
            </h3>

            <p class="text-gray-500 mt-2">
                Ajoutez des classes pour générer les emplois du temps
            </p>

        </div>

    @endif

</div>

@endsection
