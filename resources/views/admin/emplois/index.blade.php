@extends('layouts.admin')

@section('title', 'Emplois du Temps - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Emplois du Temps</h1>
        <p class="text-gray-600 mt-2">Sélectionnez une classe pour voir son emploi du temps</p>
    </div>

    <!-- Liste des Classes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($classes as $classe)
        <div class="bg-white border border-gray-200 hover:border-gray-300 rounded-2xl p-6 transition-all hover:shadow-md">

            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">{{ $classe->nom }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ $classe->filiere->nom ?? '—' }}</p>
                </div>

                <span class="inline-block px-3 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-lg">
                    {{ $classe->niveau }}
                </span>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-100 text-sm text-gray-500">
                Année : <span class="font-medium text-gray-700">{{ $classe->anneeAcademique->libelle ?? '—' }}</span>
            </div>

            <!-- Bouton principal -->
            <a href="{{ route('admin.emplois.by-classe', $classe) }}"
               class="mt-8 block w-full text-center border border-gray-300 hover:border-blue-600 hover:text-blue-600 text-gray-700 py-3.5 rounded-2xl font-medium transition-all">
                Voir l'emploi du temps
            </a>
        </div>
        @endforeach
    </div>

    @if($classes->isEmpty())
    <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
        <p class="text-gray-500">Aucune classe disponible pour cette année académique.</p>
    </div>
    @endif

</div>
@endsection
