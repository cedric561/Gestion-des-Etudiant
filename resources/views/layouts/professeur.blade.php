@extends('layouts.app')

@section('sidebar')
<div class="bg-gray-900 text-white h-screen w-64 flex-shrink-0 overflow-y-auto flex flex-col">

    <!-- Header -->
    <div class="p-6 border-b border-gray-800">
        <h2 class="text-3xl font-bold">EduGest</h2>
        <p class="text-gray-400 text-sm">Espace Professeur</p>
    </div>

    <!-- Navigation -->
    <nav class="mt-6 px-3 flex-1">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('professeur.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('professeur.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.cours.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('professeur.cours.index') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-book"></i> Mes Cours
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.etudiants.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('professeur.etudiants.index') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-users"></i> Mes Étudiants
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.notes.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('professeur.notes.create') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-edit"></i> Ajouter une Note
                </a>
            </li>
            <li>
                <a href="{{ route('professeur.emploi.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('professeur.emploi.index') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-calendar-alt"></i> Emploi du Temps
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer avec Déconnexion -->
    <div class="p-4 border-t border-gray-800 mt-auto">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-gray-800 hover:text-red-500 transition">
            <i class="fas fa-sign-out-alt"></i>
            <span class="font-medium">Déconnexion</span>
        </a>
    </div>
</div>
@endsection

@section('content')
    @yield('prof-content')
@endsection

<!-- Formulaire caché pour logout -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>
