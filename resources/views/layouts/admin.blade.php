@extends('layouts.app')

@section('sidebar')
<div class="bg-gray-900 text-white h-screen w-64 flex-shrink-0 overflow-y-auto">
    <div class="p-6 border-b border-gray-800">
        <h2 class="text-3xl font-bold">EduGest</h2>
        <p class="text-gray-400 text-sm">Administration</p>
    </div>

    <nav class="mt-6 px-3">
        <ul class="space-y-1">
            <li><a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.annees.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.annees.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-calendar"></i> Années Académiques</a></li>
            <li><a href="{{ route('admin.filieres.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.filieres.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-graduation-cap"></i> Filières</a></li>
            <li><a href="{{ route('admin.classes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.classes.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-school"></i> Classes</a></li>
            <li><a href="{{ route('admin.etudiants.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.etudiants.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-users"></i> Étudiants</a></li>
            <li><a href="{{ route('admin.professeurs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.professeurs.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> Professeurs</a></li>
            <li><a href="{{ route('admin.matieres.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.matieres.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-book"></i> Matières</a></li>
            <li><a href="{{ route('admin.salles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.salles.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-door-open"></i> Salles</a></li>
            <li><a href="{{ route('admin.cours.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.cours.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-book-open"></i> Cours</a></li>
            <li><a href="{{ route('admin.emplois.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.emplois.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-calendar-alt"></i> Emplois du Temps</a></li>
            <li><a href="{{ route('admin.notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.notes.index') ? 'bg-gray-800' : '' }}">
                <i class="fas fa-clipboard-list"></i> Notes</a></li>
        </ul>
    </nav>
</div>
@endsection

@section('content')
    @yield('admin-content')
@endsection
