@extends('layouts.admin')

@section('title', 'Dashboard - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-gray-800">Tableau de Bord</h1>
        <p class="text-gray-600">
            Année Académique : <strong>{{ $stats['annee_active']->libelle ?? 'Non définie' }}</strong>
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl shadow p-6">
            <p class="text-sm text-gray-500">Étudiants</p>
            <p class="text-5xl font-bold text-blue-600 mt-2">{{ $stats['total_etudiants'] }}</p>
        </div>
        <div class="bg-white rounded-3xl shadow p-6">
            <p class="text-sm text-gray-500">Professeurs</p>
            <p class="text-5xl font-bold text-green-600 mt-2">{{ $stats['total_professeurs'] }}</p>
        </div>
        <div class="bg-white rounded-3xl shadow p-6">
            <p class="text-sm text-gray-500">Classes</p>
            <p class="text-5xl font-bold text-cyan-600 mt-2">{{ $stats['total_classes'] }}</p>
        </div>
        <div class="bg-white rounded-3xl shadow p-6">
            <p class="text-sm text-gray-500">Cours</p>
            <p class="text-5xl font-bold text-amber-600 mt-2">{{ $stats['total_cours'] }}</p>
        </div>
    </div>

    @if($derniers_etudiants->count() > 0)
    <div class="mt-12">
        <h3 class="text-xl font-semibold mb-6">Derniers Étudiants Inscrits</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($derniers_etudiants as $etudiant)
            <div class="bg-white rounded-2xl shadow p-5">
                <p class="font-medium">{{ $etudiant->user->name }}</p>
                <p class="text-sm text-gray-500">{{ $etudiant->matricule }}</p>
                <p class="text-xs text-gray-400 mt-2">{{ $etudiant->classe->nom ?? '—' }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
