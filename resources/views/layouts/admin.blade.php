<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>


</head>
<body>



@extends('layouts.app')

@section('sidebar')
<div class="bg-gradient-to-b from-gray-950 to-gray-900 text-white h-screen w-72 flex-shrink-0 flex flex-col shadow-2xl">

    <div class="p-6 border-b border-gray-800">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="bi bi-mortarboard-fill text-3xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-white">MonEcole</h1>
                <p class="text-indigo-400 text-xs font-medium -mt-1">Administration</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-8 px-4 custom-scrollbar">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.annees.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.annees.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-calendar w-5"></i>
                    <span class="font-medium">Années Académiques</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.filieres.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.filieres.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-graduation-cap w-5"></i>
                    <span class="font-medium">Filières</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.classes.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.classes.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-school w-5"></i>
                    <span class="font-medium">Classes</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.etudiants.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.etudiants.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium">Étudiants</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.professeurs.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.professeurs.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-chalkboard-teacher w-5"></i>
                    <span class="font-medium">Professeurs</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.matieres.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.matieres.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-book w-5"></i>
                    <span class="font-medium">Matières</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.salles.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.salles.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-door-open w-5"></i>
                    <span class="font-medium">Salles</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.cours.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.cours.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-book-open w-5"></i>
                    <span class="font-medium">Cours</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.emplois.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.emplois.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span class="font-medium">Emplois du Temps</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.notes.index') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.notes.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span class="font-medium">Notes</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.admins.index') }}"
                class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all {{ request()->routeIs('admin.admins.index') ? 'bg-indigo-600 text-white shadow-md' : 'hover:bg-gray-800 text-gray-300' }}">
                    <i class="fas fa-users-cog w-5"></i>
                    <span class="font-medium">Administrateurs</span>
                </a>
            </li>
        </ul>
    </nav>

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
    @yield('admin-content')
@endsection

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>



</body>
</html>
