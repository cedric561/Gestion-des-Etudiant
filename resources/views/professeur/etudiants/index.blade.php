@extends('layouts.professeur')

@section('title', 'Mes Étudiants - MonEcole')

@section('prof-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-10">
        <h1 class="text-3xl font-bold">Mes Étudiants</h1>
        <p class="text-gray-600">{{ $classes->count() }} classe(s) assignée(s)</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $classe)
        <div class="bg-white border border-gray-100 hover:border-blue-300 rounded-3xl p-6 transition-all">
            <div class="flex justify-between items-start">
                <h3 class="font-semibold text-xl">{{ $classe->nom }}</h3>
                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">{{ $classe->niveau ?? '—' }}</span>
            </div>

            <p class="text-gray-500 mt-2">{{ $classe->filiere->nom ?? 'Filière non définie' }}</p>

            <div class="mt-6 flex items-center justify-between">
                <div>
                    <span class="text-4xl font-bold text-blue-600">{{ $classe->etudiants_count }}</span>
                    <span class="text-gray-500 text-sm"> étudiants</span>
                </div>
            </div>

            <a href="{{ route('professeur.etudiants.show-by-classe', $classe) }}"
               class="mt-8 block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-medium">
                Voir les étudiants
            </a>
        </div>
        @empty
        <div class="col-span-full text-center py-16 text-gray-500">
            Vous n'avez pas encore de classe assignée.
        </div>
        @endforelse
    </div>
</div>
@endsection
