@extends('layouts.admin')

@section('title', 'Dashboard - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-gray-800">
            Bienvenue, <span class="text-indigo-600">{{ auth()->user()->name }}</span>
        </h1>
        <p class="text-gray-600 mt-2">
            Année Académique :
            <strong class="text-indigo-600">{{ $stats['annee_active']->libelle ?? 'Non définie' }}</strong>
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <div class="bg-white rounded-3xl shadow hover:shadow-xl transition-all duration-300 p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Étudiants</p>
                    <p class="text-5xl font-bold text-blue-600 mt-3">{{ $stats['total_etudiants'] }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-user-graduate text-3xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow hover:shadow-xl transition-all duration-300 p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Professeurs</p>
                    <p class="text-5xl font-bold text-emerald-600 mt-3">{{ $stats['total_professeurs'] }}</p>
                </div>
                <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-3xl text-emerald-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow hover:shadow-xl transition-all duration-300 p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Classes</p>
                    <p class="text-5xl font-bold text-violet-600 mt-3">{{ $stats['total_classes'] }}</p>
                </div>
                <div class="w-14 h-14 bg-violet-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-school text-3xl text-violet-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow hover:shadow-xl transition-all duration-300 p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Cours</p>
                    <p class="text-5xl font-bold text-amber-600 mt-3">{{ $stats['total_cours'] }}</p>
                </div>
                <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-book text-3xl text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Derniers Étudiants -->
    @if($derniers_etudiants->count() > 0)
    <div class="bg-white rounded-3xl shadow p-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-semibold text-gray-800">Derniers Étudiants Inscrits</h3>
            <a href="{{ route('admin.etudiants.index') }}"
               class="text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-2">
                Voir tous <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($derniers_etudiants as $etudiant)
            <div class="bg-gray-50 hover:bg-white border border-gray-100 rounded-2xl p-5 transition-all hover:shadow-md">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-xl">
                        {{ strtoupper(substr($etudiant->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 truncate">{{ $etudiant->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $etudiant->matricule }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            {{ $etudiant->classe->nom ?? '—' }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
