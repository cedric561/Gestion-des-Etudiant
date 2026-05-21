@extends('layouts.admin')

@section('title', 'Étudiants par Année - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Étudiants par Année Académique</h1>
        <p class="text-gray-600">Sélectionnez une année pour voir ses étudiants</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($annees as $annee)
        <div class="bg-white border border-gray-200 hover:border-blue-300 rounded-3xl p-8 transition-all">
            <div class="text-center">
                <h3 class="text-3xl font-bold text-gray-800">{{ $annee->libelle }}</h3>
                <p class="text-5xl font-bold text-blue-600 mt-4">{{ $annee->etudiants_count }}</p>
                <p class="text-gray-500">Étudiants</p>
            </div>

            <a href="{{ route('admin.etudiants.show-by-annee', $annee) }}"
               class="mt-10 block w-full text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium">
                Voir les étudiants de cette année
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
