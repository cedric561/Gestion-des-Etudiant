@extends('layouts.app')

@section('sidebar')
<div class="bg-gray-900 text-white h-screen w-64 flex-shrink-0 overflow-y-auto">
    <div class="p-6 border-b border-gray-800">
        <h2 class="text-3xl font-bold">EduGest</h2>
        <p class="text-gray-400 text-sm">Espace Professeur</p>
    </div>

    <nav class="mt-6 px-3">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('professeur.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('professeur.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800">
                    <i class="fas fa-book"></i> Mes Cours
                </a>
            </li>

            <li>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800">
                    <i class="fas fa-calendar-alt"></i> Emploi du Temps
                </a>
            </li>

            <li>
                <a href="{{ route('professeur.notes.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800">
                    <i class="fas fa-edit"></i> Ajouter des Notes
                </a>
            </li>

            <li>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800">
                    <i class="fas fa-users"></i> Mes Étudiants
                </a>
            </li>
        </ul>
    </nav>
</div>
@endsection

@section('content')
    @yield('prof-content')
@endsection
