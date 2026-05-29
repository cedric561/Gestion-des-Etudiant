@extends('layouts.professeur')

@section('title', 'Mes Cours - MonEcole')

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-10">

        <div class="flex items-center gap-3 mb-2">

            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                <i class="bi bi-easel2 text-[#243f73] text-2xl"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Mes Cours
                </h1>

                <p class="text-gray-500 mt-1">
                    Liste de tous vos cours assignés
                </p>
            </div>

        </div>

    </div>

    @forelse($cours as $cour)

        <!-- CARD LIST STYLE -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 mb-5
                    hover:shadow-md hover:border-[#243f73]
                    transition-all duration-300 group">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <!-- LEFT -->
                <div class="flex items-center gap-4">

                    <!-- ICON -->
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center">
                        <i class="bi bi-book text-[#243f73] text-2xl"></i>
                    </div>

                    <!-- INFOS -->
                    <div>

                        <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#243f73] transition">
                            {{ $cour->matiere->nom }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Classe : <span class="font-medium text-gray-700">{{ $cour->classe->nom }}</span>
                        </p>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="flex items-center gap-4">

                    <!-- COEFFICIENT -->
                    <div class="px-4 py-2 rounded-2xl bg-gray-50 border border-gray-100 text-center">

                        <p class="text-xs text-gray-500">Coefficient</p>

                        <p class="text-sm font-bold text-[#243f73]">
                            {{ $cour->matiere->coefficient }}
                        </p>

                    </div>

                    <!-- SALLE -->
                    <div class="px-4 py-2 rounded-2xl bg-gray-50 border border-gray-100 text-center">

                        <p class="text-xs text-gray-500">Salle</p>

                        <p class="text-sm font-medium text-gray-700">
                            {{ $cour->salle->nom ?? '—' }}
                        </p>

                    </div>

                    <!-- BADGE -->
                    <div class="hidden md:block">
                        <span class="px-4 py-2 text-xs font-semibold rounded-2xl
                                     bg-blue-50 text-[#243f73]">
                            Cours actif
                        </span>
                    </div>

                </div>

            </div>

        </div>

    @empty

        <!-- EMPTY STATE -->
        <div class="bg-white border border-dashed border-gray-300 rounded-3xl p-16 text-center">

            <div class="w-16 h-16 mx-auto bg-gray-50 rounded-2xl flex items-center justify-center mb-4">
                <i class="bi bi-journal-x text-3xl text-gray-400"></i>
            </div>

            <h3 class="text-lg font-semibold text-gray-700">
                Aucun cours assigné
            </h3>

            <p class="text-gray-500 mt-2">
                Vous n’avez pas encore de cours attribués pour cette année.
            </p>

        </div>

    @endforelse

</div>

@endsection
