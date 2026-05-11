@extends('layouts.admin')

@section('title', 'Dashboard - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <!-- En-tête -->
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-gray-800">Tableau de Bord</h1>
        <p class="text-gray-600 mt-2">Bienvenue dans l'espace d'administration</p>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Étudiants</p>
                    <p class="text-5xl font-bold text-blue-600 mt-2">{{ $stats['total_etudiants'] ?? 0 }}</p>
                </div>
                <i class="fas fa-users text-5xl text-blue-100"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Professeurs</p>
                    <p class="text-5xl font-bold text-green-600 mt-2">{{ $stats['total_professeurs'] ?? 0 }}</p>
                </div>
                <i class="fas fa-chalkboard-teacher text-5xl text-green-100"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Classes</p>
                    <p class="text-5xl font-bold text-cyan-600 mt-2">{{ $stats['total_classes'] ?? 0 }}</p>
                </div>
                <i class="fas fa-school text-5xl text-cyan-100"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Cours</p>
                    <p class="text-5xl font-bold text-amber-600 mt-2">{{ $stats['total_cours'] ?? 0 }}</p>
                </div>
                <i class="fas fa-book text-5xl text-amber-100"></i>
            </div>
        </div>
    </div>

    <!-- Année Active -->
    <div class="bg-white rounded-3xl shadow p-8 mb-8">
        <h3 class="text-xl font-semibold mb-3">Année Académique Active</h3>
        <p class="text-4xl font-bold text-blue-600">
            {{ $stats['annee_active']->libelle ?? 'Aucune année active' }}
        </p>
    </div>

    <!-- Derniers Étudiants -->
    @if(isset($derniers_etudiants) && $derniers_etudiants->count() > 0)
    <div class="bg-white rounded-3xl shadow p-8">
        <h3 class="text-xl font-semibold mb-6">Derniers Étudiants Inscrits</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($derniers_etudiants as $etudiant)
            <div class="border border-gray-200 rounded-2xl p-5 hover:border-blue-200 transition">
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
