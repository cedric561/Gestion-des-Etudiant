@extends('layouts.app')

@section('sidebar')

<style>
    body{
        font-family:'DM Sans',sans-serif;
    }

    .font-playfair{
        font-family:'Playfair Display',serif;
    }

    /* Scrollbar moderne */

    nav::-webkit-scrollbar{
        width:6px;
    }

    nav::-webkit-scrollbar-track{
        background:transparent;
    }

    nav::-webkit-scrollbar-thumb{
        background:#334155;
        border-radius:999px;
    }

    nav::-webkit-scrollbar-thumb:hover{
        background:#475569;
    }

</style>

<div class="h-screen w-72 flex flex-col bg-slate-900 border-r border-slate-800 shadow-xl">

    <!-- ===================================== -->
    <!-- LOGO -->
    <!-- ===================================== -->

    <div class="px-6 py-6 border-b border-slate-800">

        <div class="flex items-center gap-4">

            <div
                class="w-14 h-14
                       rounded-2xl
                       bg-gradient-to-br
                       from-emerald-600
                       to-teal-600
                       shadow-lg
                       flex items-center justify-center">

                <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>

            </div>

            <div>

                <h1 class="font-playfair text-3xl font-bold text-white">
                    E-<span class="text-yellow-400">School</span>
                </h1>

                <p class="text-xs uppercase tracking-widest text-slate-400">
                    Espace Professeur
                </p>

            </div>

        </div>

    </div>

    <!-- ===================================== -->
    <!-- MENU -->
    <!-- ===================================== -->

    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-2">

        @php

            $menu = [

                [
                    'route' => 'professeur.dashboard',
                    'icon'  => 'fas fa-chart-pie',
                    'label' => 'Dashboard'
                ],

                [
                    'route' => 'professeur.cours.index',
                    'icon'  => 'fas fa-book',
                    'label' => 'Mes Cours'
                ],

                [
                    'route' => 'professeur.etudiants.index',
                    'icon'  => 'fas fa-users',
                    'label' => 'Mes Classes'
                ],

                [
                    'route' => 'professeur.emploi.index',
                    'icon'  => 'fas fa-calendar-week',
                    'label' => 'Emploi du Temps'
                ],

            ];

        @endphp

        @foreach($menu as $item)

            <a href="{{ route($item['route']) }}"

               class="group

               flex items-center gap-4

               px-4 py-3

               rounded-xl

               transition-all duration-200

               {{ request()->routeIs($item['route'].'*')

               ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-lg'

               : 'text-slate-400 hover:bg-slate-800 hover:text-white hover:translate-x-1'

               }}">

                <i class="{{ $item['icon'] }}

                          w-5

                          text-center

                          transition-transform duration-200

                          group-hover:scale-110"></i>

                <span class="text-sm font-medium">

                    {{ $item['label'] }}

                </span>

            </a>

        @endforeach

    </nav>

    <!-- ===================================== -->
    <!-- FOOTER -->
    <!-- ===================================== -->

    <div class="border-t border-slate-800 p-4">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button

                type="submit"

                class="w-full

                       flex items-center

                       gap-3

                       px-4 py-3

                       rounded-xl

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

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@section('content')

    @yield('prof-content')

@endsection
