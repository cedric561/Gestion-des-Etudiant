@extends('layouts.app')

@section('sidebar')
<style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>

<div class="h-screen w-72 flex flex-col bg-gray-950 text-gray-200 shadow-2xl">

    <!-- BRAND -->
    <div class="px-6 py-6 border-b border-gray-800">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center">
                <i class="bi bi-mortarboard text-3xl text-yellow-400"></i>
            </div>

            <div>
                <h1 class="font-playfair text-3xl font-bold">
                    Mon<span class="text-yellow-400">Ecole</span>
                </h1>
                <p class="text-xs text-indigo-300">Administration</p>
            </div>
        </div>
    </div>

    <!-- NAV -->
    <nav class="flex-1 overflow-y-auto px-3 py-6 space-y-1">

        @php
            $menu = [
                ['route' => 'admin.dashboard', 'icon' => 'fas fa-tachometer-alt', 'label' => 'Dashboard'],
                ['route' => 'admin.annees.index', 'icon' => 'fas fa-calendar', 'label' => 'Années Académiques'],
                ['route' => 'admin.filieres.index', 'icon' => 'fas fa-graduation-cap', 'label' => 'Filières'],
                ['route' => 'admin.classes.index', 'icon' => 'fas fa-school', 'label' => 'Classes'],
                ['route' => 'admin.etudiants.index', 'icon' => 'fas fa-users', 'label' => 'Étudiants'],
                ['route' => 'admin.professeurs.index', 'icon' => 'fas fa-chalkboard-teacher', 'label' => 'Professeurs'],
                ['route' => 'admin.matieres.index', 'icon' => 'fas fa-book', 'label' => 'Matières'],
                ['route' => 'admin.salles.index', 'icon' => 'fas fa-door-open', 'label' => 'Salles'],
                ['route' => 'admin.cours.index', 'icon' => 'fas fa-book-open', 'label' => 'Cours'],
                ['route' => 'admin.emplois.index', 'icon' => 'fas fa-calendar-alt', 'label' => 'Emplois du temps'],
                ['route' => 'admin.notes.index', 'icon' => 'fas fa-clipboard-list', 'label' => 'Notes'],
                ['route' => 'admin.admins.index', 'icon' => 'fas fa-users-cog', 'label' => 'Administrateurs'],
            ];
        @endphp

        @foreach($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                      {{ request()->routeIs($item['route'].'*')
                            ? 'bg-indigo-600 text-white shadow-md'
                            : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

                <i class="{{ $item['icon'] }} w-5 text-center"></i>
                <span class="text-sm font-medium">{{ $item['label'] }}</span>
            </a>
        @endforeach

    </nav>

    <!-- FOOTER -->
    <div class="px-4 py-4 border-t border-gray-800">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl
                       text-red-400 hover:bg-red-900/20 hover:text-red-300 transition">

                <i class="fas fa-sign-out-alt w-5"></i>
                <span class="text-sm font-medium">Déconnexion</span>

            </button>
        </form>

    </div>

</div>
@endsection

@section('content')
    @yield('admin-content')

    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
@endsection
