@extends('layouts.admin')

@section('title', 'Notes par Classe - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Notes</h1>
        <p class="text-gray-600 mt-2">Sélectionnez une classe pour consulter les notes par semestre</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $classe)
        <div class="bg-white border border-gray-100 hover:border-gray-300 rounded-3xl p-6 transition-all hover:shadow-md">
            
            <!-- En-tête avec badge -->
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="font-semibold text-xl text-gray-800">{{ $classe->nom }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $classe->filiere->nom ?? 'Filière non définie' }}</p>
                </div>
                <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">
                    {{ $classe->niveau ?? '—' }}
                </span>
            </div>

            <!-- Description -->
            <p class="text-gray-600 text-sm line-clamp-2 min-h-[42px]">
                {{ $classe->description ?? 'Aucune description disponible' }}
            </p>

            <!-- Année académique -->
            <div class="mt-6 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-500">Année académique</p>
                <p class="font-medium text-gray-700">{{ $classe->anneeAcademique->libelle ?? '2026-2027' }}</p>
            </div>

            <!-- Bouton -->
            <a href="{{ route('admin.notes.show-by-classe', $classe) }}" 
               class="mt-8 block w-full text-center border border-gray-300 hover:bg-gray-50 hover:border-gray-400 py-3.5 rounded-2xl font-medium transition-all">
                Voir les notes de cette classe
            </a>
        </div>
        @empty
        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-dashed border-gray-200">
            <p class="text-gray-500">Aucune classe enregistrée pour cette année académique.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection