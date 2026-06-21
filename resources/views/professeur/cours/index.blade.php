@extends('layouts.professeur')

@section('title', 'Mes Cours - MonEcole')

@section('prof-content')

<div class="max-w-6xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-gray-900">Mes Cours</h1>
        <p class="text-sm text-gray-500">Liste de tous vos cours assignés</p>
    </div>

    @forelse($cours as $cour)

        <!-- RECTANGLE COURS -->
        <div class="w-full border border-gray-300 bg-white rounded-xl mb-4">

            <div class="flex items-center justify-between px-6 py-5">

                <!-- LEFT -->
                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-lg border border-gray-200 flex items-center justify-center bg-gray-50">
                        <i class="bi bi-book text-gray-700 text-xl"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-semibold text-gray-800">
                            {{ $cour->matiere->nom }}
                        </h2>

                        <p class="text-sm text-gray-500">
                            Classe : <span class="text-gray-700 font-medium">{{ $cour->classe->nom }}</span>
                        </p>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="flex items-center gap-6 text-sm">

                    <div class="text-center">
                        <p class="text-xs text-gray-500">Coef</p>
                        <p class="font-semibold text-gray-800">
                            {{ $cour->matiere->coefficient }}
                        </p>
                    </div>

                    <div class="text-center">
                        <p class="text-xs text-gray-500">Salle</p>
                        <p class="font-semibold text-gray-800">
                            {{ $cour->salle->nom ?? '—' }}
                        </p>
                    </div>

                    <span class="px-3 py-1 text-xs border border-gray-300 rounded-md text-gray-600">
                        Actif
                    </span>

                </div>

            </div>

        </div>

    @empty

        <!-- EMPTY -->
        <div class="border border-dashed border-gray-300 rounded-xl p-12 text-center">
            <i class="bi bi-journal-x text-3xl text-gray-400"></i>
            <p class="text-gray-600 mt-3 font-medium">Aucun cours assigné</p>
            <p class="text-sm text-gray-500">Vous n’avez pas encore de cours.</p>
        </div>

    @endforelse

</div>

@endsection
