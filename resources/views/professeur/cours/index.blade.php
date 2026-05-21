@extends('layouts.professeur')

@section('title', 'Mes Cours - MonEcole')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Mes Cours</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($cours as $cour)
        <div class="bg-white rounded-3xl shadow p-6 hover:shadow-lg transition">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-semibold text-xl">{{ $cour->matiere->nom }}</h3>
                    <p class="text-gray-600 mt-1">{{ $cour->classe->nom }}</p>
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
                    Coeff. {{ $cour->matiere->coefficient }}
                </span>
            </div>

            <div class="mt-6 text-sm text-gray-500">
                Salle : <span class="font-medium text-gray-700">{{ $cour->salle->nom ?? 'Non assignée' }}</span>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-20 text-gray-500">
            Aucun cours assigné pour cette année académique.
        </div>
        @endforelse
    </div>
</div>
@endsection
