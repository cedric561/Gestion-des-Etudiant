@extends('layouts.app')

@section('sidebar')

<style>
    body {
        font-family: 'DM Sans', sans-serif;
    }

    .font-playfair {
        font-family: 'Playfair Display', serif;
    }

    /* Scrollbar */
    nav::-webkit-scrollbar {
        width: 6px;
    }

    nav::-webkit-scrollbar-track {
        background: transparent;
    }

    nav::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 20px;
    }

    nav::-webkit-scrollbar-thumb:hover {
        background: #475569;
    }
</style>

<div class="h-screen w-72 flex flex-col bg-slate-900 border-r border-slate-800 shadow-xl">

    <!-- ============================= -->
    <!-- LOGO -->
    <!-- ============================= -->

    <div class="px-6 py-6 border-b border-slate-800">

        <div class="flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 shadow-lg flex items-center justify-center">

                <a href="{{ route('admin.dashboard') }}"> <i class="fas fa-graduation-cap text-white text-2xl"></i>
                 </a>

            </div>
            

            <div>

                <h1 class="font-playfair text-3xl font-bold text-white">
                    E-<span class="text-yellow-400">School</span>
                </h1>

                <p class="text-xs uppercase tracking-widest text-slate-400">
                    Administration
                </p>

            </div>

        </div>

    </div>

    <!-- ============================= -->
    <!-- MENU -->
    <!-- ============================= -->

    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-2">

        @php

            $menu = [

                ['route' => 'admin.dashboard', 'icon' => 'fas fa-chart-pie', 'label' => 'Dashboard'],

                ['route' => 'admin.annees.index', 'icon' => 'fas fa-calendar-alt', 'label' => 'Années Académiques'],

                ['route' => 'admin.filieres.index', 'icon' => 'fas fa-graduation-cap', 'label' => 'Filières'],

                ['route' => 'admin.classes.index', 'icon' => 'fas fa-school', 'label' => 'Classes'],

                ['route' => 'admin.etudiants.index', 'icon' => 'fas fa-user-graduate', 'label' => 'Étudiants'],

                ['route' => 'admin.professeurs.index', 'icon' => 'fas fa-chalkboard-teacher', 'label' => 'Professeurs'],

                ['route' => 'admin.matieres.index', 'icon' => 'fas fa-book', 'label' => 'Matières'],

                ['route' => 'admin.salles.index', 'icon' => 'fas fa-door-open', 'label' => 'Salles'],

                ['route' => 'admin.cours.index', 'icon' => 'fas fa-book-open', 'label' => 'Cours'],

                ['route' => 'admin.emplois.index', 'icon' => 'fas fa-calendar-week', 'label' => 'Emplois du temps'],

                ['route' => 'admin.notes.index', 'icon' => 'fas fa-clipboard-check', 'label' => 'Notes'],

                ['route' => 'admin.admins.index', 'icon' => 'fas fa-user-shield', 'label' => 'Administrateurs'],

            ];

        @endphp

        @foreach($menu as $item)

            <a href="{{ route($item['route']) }}"

                class="group flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-200

                {{ request()->routeIs($item['route'].'*')

                ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg'

                : 'text-slate-400 hover:bg-slate-800 hover:text-white hover:translate-x-1'

                }}">

                <i class="{{ $item['icon'] }} w-5 text-center text-base"></i>

                <span class="font-medium text-sm">

                    {{ $item['label'] }}

                </span>

            </a>

        @endforeach

    </nav>

    <!-- ============================= -->
    <!-- FOOTER -->
    <!-- ============================= -->

    <div class="border-t border-slate-800 p-4">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"

                class="w-full flex items-center gap-3 rounded-xl px-4 py-3

                text-red-400

                hover:bg-red-500/10

                hover:text-red-300

                transition-all duration-200">

                <i class="fas fa-sign-out-alt"></i>

                <span class="font-medium">

                    Déconnexion

                </span>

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
