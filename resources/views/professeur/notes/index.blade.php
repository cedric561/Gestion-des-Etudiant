@extends('layouts.professeur')

@section('title', 'Mes Notes - MonEcole')

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-10">

        <div class="flex items-center gap-3 mb-2">

            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                <i class="bi bi-journal-check text-[#243f73] text-2xl"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Mes Notes Ajoutées
                </h1>

                <p class="text-gray-500 mt-1">
                    Sélectionnez une classe pour consulter les notes saisies
                </p>
            </div>

        </div>

    </div>

    @if($classes->isEmpty())

        <!-- EMPTY STATE -->
        <div class="bg-white border border-dashed border-gray-300 rounded-3xl p-16 text-center">

            <div class="w-16 h-16 mx-auto bg-gray-50 rounded-2xl flex items-center justify-center mb-4">
                <i class="bi bi-folder-x text-3xl text-gray-400"></i>
            </div>

            <h3 class="text-lg font-semibold text-gray-700">
                Aucune classe assignée
            </h3>

            <p class="text-gray-500 mt-2">
                Vous n'enseignez actuellement dans aucune classe.
            </p>

        </div>

    @else

        <!-- GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($classes as $classe)

                <div class="group bg-white border border-gray-100 hover:border-[#243f73]
                            rounded-3xl p-7 transition-all duration-300
                            hover:shadow-lg hover:-translate-y-1">

                    <!-- HEADER CARD -->
                    <div class="flex justify-between items-start mb-6">

                        <div>

                            <h3 class="text-2xl font-bold text-gray-800 group-hover:text-[#243f73] transition">
                                {{ $classe->nom }}
                            </h3>

                            <p class="text-gray-500 mt-1 text-sm">
                                {{ $classe->filiere->nom ?? 'Filière non définie' }}
                            </p>

                        </div>

                        <div class="flex flex-col items-end gap-2">

                            <span class="px-3 py-1 text-xs font-semibold rounded-xl bg-blue-50 text-[#243f73]">
                                {{ $classe->niveau }}
                            </span>

                            <div class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center">
                                <i class="bi bi-mortarboard text-gray-400"></i>
                            </div>

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <a href="{{ route('professeur.notes.show-by-classe', $classe) }}"
                       class="block w-full text-center bg-gray-50 hover:bg-[#243f73]
                              hover:text-white border border-gray-200 hover:border-[#243f73]
                              py-4 rounded-2xl font-medium transition-all duration-300">

                        Voir les notes

                        <i class="bi bi-arrow-right ml-2"></i>

                    </a>

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection
