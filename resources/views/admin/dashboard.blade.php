@extends('layouts.app')

@section('title', 'Dashboard - EduGest')

@section('sidebar')
<div class="bg-gray-900 text-white h-screen sidebar overflow-y-auto flex-shrink-0">
    <div class="p-6 border-b border-gray-800">
        <h2 class="text-3xl font-bold tracking-tight">EduGest</h2>
        <p class="text-gray-400 text-sm">Administration</p>
    </div>

    <nav class="mt-6 px-3">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg bg-gray-800 text-white">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.annees.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-calendar w-5"></i>
                    <span>Années Académiques</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.filieres.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-graduation-cap w-5"></i>
                    <span>Filières</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.classes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-school w-5"></i>
                    <span>Classes</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.etudiants.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-users w-5"></i>
                    <span>Étudiants</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.professeurs.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-chalkboard-teacher w-5"></i>
                    <span>Professeurs</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.matieres.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-book w-5"></i>
                    <span>Matières</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.salles.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-door-open w-5"></i>
                    <span>Salles</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.cours.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-book-open w-5"></i>
                    <span>Cours</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.emplois.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span>Emplois du Temps</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.notes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span>Notes</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
@endsection

@section('content')
<div>
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Tableau de Bord</h1>
    <p class="text-gray-600 mb-8">Bienvenue dans l'espace administrateur</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Étudiants</p>
            <p class="text-4xl font-bold text-blue-600 mt-2">{{ $stats['total_etudiants'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Professeurs</p>
            <p class="text-4xl font-bold text-green-600 mt-2">{{ $stats['total_professeurs'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Classes</p>
            <p class="text-4xl font-bold text-cyan-600 mt-2">{{ $stats['total_classes'] ?? 0 }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-sm text-gray-500">Cours</p>
            <p class="text-4xl font-bold text-amber-600 mt-2">{{ $stats['total_cours'] ?? 0 }}</p>
        </div>
    </div>
</div>
@endsection
