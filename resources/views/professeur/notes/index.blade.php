@extends('layouts.professeur')

@section('title', 'Mes Notes - MonEcole')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    
    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Mes Notes Ajoutées</h1>
        <p class="text-gray-600 mt-2">Sélectionnez une classe pour voir les notes que vous avez saisies</p>
    </div>

    <!-- Grid des Classes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($classes as $classe)
        <div class="bg-white border border-gray-200 hover:border-blue-300 rounded-3xl p-7 transition-all hover:shadow-md">
            
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800">{{ $classe->nom }}</h3>
                    <p class="text-gray-500 mt-1">{{ $classe->filiere->nom ?? '—' }}</p>
                </div>
                <span class="px-4 py-1.5 text-xs font-medium bg-gray-100 text-gray-600 rounded-2xl">
                    {{ $classe->niveau }}
                </span>
            </div>

            <a href="{{ route('professeur.notes.show-by-classe', $classe) }}" 
            class="block w-full text-center border border-gray-300 hover:bg-gray-50 hover:border-blue-500 py-4 rounded-2xl font-medium transition-all">
                Voir les notes de cette classe
            </a>
        </div>
        @endforeach
    </div>

    @if($classes->isEmpty())
    <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
        <p class="text-gray-500 text-lg">Vous n'enseignez dans aucune classe cette année.</p>
    </div>
    @endif

</div>
@endsection