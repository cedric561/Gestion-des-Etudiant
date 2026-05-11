@extends('layouts.app')

@section('sidebar')
<div class="bg-gray-900 text-white h-screen w-64 flex-shrink-0 overflow-y-auto flex flex-col">
    <!-- Header -->
    <div class="p-6 border-b border-gray-800">
        <h2 class="text-3xl font-bold">EduGest</h2>
        <p class="text-gray-400 text-sm">Espace Étudiant</p>
    </div>

    <!-- Navigation -->
    <nav class="mt-6 px-3 flex-1">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('etudiant.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('etudiant.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('etudiant.notes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('etudiant.notes.index') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-clipboard-list"></i> Mes Notes
                </a>
            </li>
            <li>
                <a href="{{ route('etudiant.emploi.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('etudiant.emploi.index') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-calendar-alt"></i> Emploi du Temps
                </a>
            </li>
            <li>
                <a href="{{ route('etudiant.matieres.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('etudiant.matieres.index') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-book"></i> Mes Matières
                </a>
            </li>
            <li>
                <a href="{{ route('etudiant.informations') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('etudiant.informations') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-info-circle"></i> Mes Informations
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
    @yield('etudiant-content')
@endsection

<!-- Formulaire caché logout -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>
