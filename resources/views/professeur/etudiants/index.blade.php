@extends('layouts.professeur')

@section('title', 'Mes Étudiants - MonEcole')

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-10">

        <div class="flex items-center gap-4">

            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center shadow-sm">
                <i class="bi bi-people text-[#243f73] text-2xl"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Mes Étudiants
                </h1>

                <p class="text-gray-500 mt-1 text-sm">
                    {{ $classes->count() }} classe(s) assignée(s)
                </p>
            </div>

        </div>

    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($classes as $classe)

            <!-- CARD -->
            <div class="bg-white border border-gray-100 rounded-3xl p-6
                        shadow-sm hover:shadow-md hover:border-gray-200
                        transition-all duration-300 group">

                <!-- TOP -->
                <div class="flex justify-between items-start mb-6">

                    <div>

                        <h3 class="text-lg font-semibold text-gray-800 group-hover:text-[#243f73] transition">
                            {{ $classe->nom }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $classe->filiere->nom ?? 'Filière non définie' }}
                        </p>

                    </div>

                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                 bg-blue-50 text-[#243f73] border border-blue-100">
                        {{ $classe->niveau ?? '—' }}
                    </span>

                </div>

                <!-- BODY -->
                <div class="flex items-end justify-between">

                    <div>

                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-[#243f73]">
                                {{ $classe->etudiants_count }}
                            </span>

                            <span class="text-gray-500 text-sm">
                                étudiants
                            </span>
                        </div>

                        <!-- BAR -->
                        <div class="mt-3 w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#243f73] rounded-full transition-all duration-500"
                                 style="width: {{ min($classe->etudiants_count * 2, 100) }}%">
                            </div>
                        </div>

                    </div>

                    <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center
                                group-hover:bg-[#243f73] transition">
                        <i class="bi bi-mortarboard text-[#243f73] group-hover:text-white text-lg transition"></i>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('professeur.etudiants.show-by-classe', $classe) }}"
                   class="mt-6 flex items-center justify-center gap-2 w-full
                          bg-gray-50 border border-gray-200 text-gray-700
                          hover:bg-[#243f73] hover:text-white hover:border-[#243f73]
                          py-3.5 rounded-2xl font-medium transition-all duration-300">

                    Voir les étudiants

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        @empty

            <!-- EMPTY STATE (full width) -->
            <div class="col-span-full bg-white border border-gray-100 rounded-3xl p-16 text-center shadow-sm">

                <div class="w-16 h-16 mx-auto bg-gray-50 rounded-2xl flex items-center justify-center mb-4">
                    <i class="bi bi-people-fill text-3xl text-gray-400"></i>
                </div>

                <h3 class="text-lg font-semibold text-gray-700">
                    Aucune classe assignée
                </h3>

                <p class="text-gray-500 mt-2 text-sm">
                    Vous n’êtes pas encore assigné à une classe cette année.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
