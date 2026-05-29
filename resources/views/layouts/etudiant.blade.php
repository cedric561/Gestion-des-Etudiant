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
                <p class="text-xs text-blue-300">Espace Étudiant</p>
            </div>
        </div>
    </div>

    <!-- NAV -->
    <nav class="flex-1 overflow-y-auto px-3 py-6 space-y-1">

        @php
            $menu = [
                [
                    'route' => 'etudiant.dashboard',
                    'icon' => 'fas fa-tachometer-alt',
                    'label' => 'Dashboard'
                ],
                [
                    'route' => 'etudiant.notes.index',
                    'icon' => 'fas fa-clipboard-list',
                    'label' => 'Mes Notes'
                ],
                [
                    'route' => 'etudiant.emploi.index',
                    'icon' => 'fas fa-calendar-alt',
                    'label' => 'Emploi du Temps'
                ],
                [
                    'route' => 'etudiant.matieres.index',
                    'icon' => 'fas fa-calendar-alt',
                    'label' => 'Matière'
                ],
            ];
        @endphp

        @foreach($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                      {{ request()->routeIs($item['route'].'*')
                            ? 'bg-blue-600 text-white shadow-md'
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
    @yield('etudiant-content')
@endsection
