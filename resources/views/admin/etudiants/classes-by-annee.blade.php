@extends('layouts.admin')

@section('title', "Classes -  $annee->libelle  - EduGest")

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-bold">Classes de {{ $annee->libelle }}</h1>
        <p class="text-gray-600">Sélectionnez une classe ou ajoutez un étudiant directement</p>
    </div>

    <a href="{{ route('admin.etudiants.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-3 font-medium">
        <i class="fas fa-plus"></i>
        Nouvel Étudiant
    </a>
</div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $classe)
        <div class="bg-white border border-blue-100 hover:border-blue-300 rounded-3xl p-8 transition-all">
            <div class="flex justify-between">
                <h3 class="font-semibold text-2xl">{{ $classe->nom }}</h3>
                <span class="px-4 py-1 bg-gray-100 text-xs font-medium rounded-full">{{ $classe->niveau ?? '—' }}</span>
            </div>

            <p class="text-gray-500 mt-2">{{ $classe->filiere->nom ?? 'Filière non définie' }}</p>

            <div class="mt-8 flex items-center justify-between">
                <div>
                    <span class="text-4xl font-bold text-blue-600">{{ $classe->etudiants_count }}</span>
                    <span class="text-gray-500"> étudiants</span>
                </div>
            </div>

            <a href="{{ route('admin.etudiants.show-by-classe', $classe) }}"
               class="mt-8 inline-flex items-center justify-center w-full
                      bg-blue-400 hover:bg-blue-700
                      text-white font-medium
                      py-3.5 rounded-2xl
                      transition duration-300">
                Voir les étudiants
            </a>
        </div>
        @empty
        <p class="col-span-full text-center py-12 text-gray-500">Aucune classe dans cette année.</p>
        @endforelse
    </div>
</div>
@endsection
