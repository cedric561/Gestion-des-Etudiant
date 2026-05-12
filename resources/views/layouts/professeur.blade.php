@extends('layouts.app')

@section('sidebar')
<div class="bg-gradient-to-b from-gray-950 to-gray-900 text-white h-screen w-72 flex-shrink-0 flex flex-col shadow-2xl">

    <!-- Header / Logo -->
    <div class="p-6 border-b border-gray-800">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="bi bi-mortarboard-fill text-3xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-white">EduGest</h1>
                <p class="text-blue-400 text-xs font-medium -mt-1">Espace Professeur</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-8 px-4 custom-scrollbar">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('professeur.dashboard') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('professeur.dashboard') ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.cours.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('professeur.cours.index') ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-book w-5"></i>
                    <span class="font-medium">Mes Cours</span>
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.etudiants.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('professeur.etudiants.index') ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium">Mes Étudiants</span>
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.notes.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('professeur.notes.index') ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span class="font-medium">Liste des Notes</span>
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.notes.create') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('professeur.notes.create') ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-edit w-5"></i>
                    <span class="font-medium">Ajouter une Note</span>
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.emploi.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('professeur.emploi.index') ? 'bg-blue-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span class="font-medium">Emploi du Temps</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer Déconnexion -->
    <div class="p-4 border-t border-gray-800 mt-auto">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center gap-4 px-5 py-4 rounded-2xl text-red-400 hover:bg-red-900/30 hover:text-red-500 transition-all">
            <i class="fas fa-sign-out-alt"></i>
            <span class="font-medium">Déconnexion</span>
        </a>
    </div>
</div>
@endsection

@section('content')
    @yield('prof-content')
@endsection

<!-- Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>
