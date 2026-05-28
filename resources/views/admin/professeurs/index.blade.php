@extends('layouts.admin')

@section('title', 'Gestion des Professeurs - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex flex-col lg:flex-row justify-between lg:items-end gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Gestion des Professeurs
            </h1>
            <p class="text-gray-600 mt-1">
                Gérez les enseignants et leurs spécialités
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 w-full lg:w-auto">

            <!-- SELECT CUSTOM MODERNE -->
            <div class="relative w-full sm:w-80"
                 x-data="{ open: false }">

                <!-- Input -->
                <button type="button"
                        @click="open = !open"
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-3.5
                               flex items-center justify-between
                               shadow-sm hover:border-blue-400 hover:shadow-md
                               focus:outline-none focus:ring-4 focus:ring-blue-100
                               transition duration-200">

                    <span class="text-gray-700 font-medium truncate">
                        {{ request('specialite') ?? 'Toutes les spécialités' }}
                    </span>

                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"
                       :class="open ? 'rotate-180 text-blue-500' : ''"></i>

                </button>

                <!-- Overlay (ferme le menu) -->
                <div x-show="open"
                     x-transition.opacity
                     class="fixed inset-0 z-40"
                     @click="open = false">
                </div>

                <!-- Menu Dropdown -->
                <div x-show="open"
                     x-transition
                     class="absolute z-50 mt-3 w-full bg-white border border-gray-100
                            rounded-2xl shadow-2xl overflow-hidden">

                    <!-- Toutes -->
                    <a href="{{ route('admin.professeurs.index') }}"
                       class="flex items-center px-5 py-4 text-gray-700
                              hover:bg-blue-50 hover:text-blue-600
                              transition border-b border-gray-100">

                        <i class="fas fa-layer-group mr-3 text-sm"></i>
                        Toutes les spécialités

                    </a>

                    <!-- Liste -->
                    @foreach($specialites as $specialite)

                        <a href="{{ route('admin.professeurs.index', ['specialite' => $specialite]) }}"
                           class="flex items-center justify-between px-5 py-4
                                  hover:bg-blue-50 transition
                                  {{ request('specialite') == $specialite
                                      ? 'bg-blue-50 text-blue-600 font-semibold'
                                      : 'text-gray-700' }}">

                            <div class="flex items-center gap-3">

                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>

                                {{ $specialite }}

                            </div>

                            @if(request('specialite') == $specialite)
                                <i class="fas fa-check text-blue-600 text-sm"></i>
                            @endif

                        </a>

                    @endforeach

                </div>
            </div>

            <!-- Bouton -->
            <a href="{{ route('admin.professeurs.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl
                      flex items-center justify-center gap-3 font-medium
                      transition shadow-sm hover:shadow-md whitespace-nowrap">

                <i class="fas fa-plus"></i>
                Nouveau Professeur

            </a>

        </div>
    </div>

    <!-- Success -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl mb-8">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">

        <table class="w-full">

            <thead class="bg-blue-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-left font-semibold text-gray-700">Nom Complet</th>
                    <th class="px-8 py-5 text-left font-semibold text-gray-700">Email</th>
                    <th class="px-8 py-5 text-left font-semibold text-gray-700">Spécialité</th>
                    <th class="px-8 py-5 text-left font-semibold text-gray-700">Téléphone</th>
                    <th class="px-8 py-5 text-right font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-gray-100">

                @forelse($professeurs as $professeur)

                <tr class="hover:bg-blue-50/40 transition group">

                    <td class="px-4 py-4 font-semibold text-gray-800">
                        {{ $professeur->user->name }}
                    </td>

                    <td class="px-8 py-4 text-gray-600">
                        {{ $professeur->user->email }}
                    </td>

                    <td class="px-8 py-4">
                        {{ $professeur->specialite ?? '—' }}
                    </td>

                    <td class="px-8 py-4 text-gray-600">
                        {{ $professeur->telephone ?? '—' }}
                    </td>

                    <td class="px-8 py-6 text-right">

                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition">

                            <a href="{{ route('admin.professeurs.edit', $professeur) }}"
                               class="p-3 text-amber-600 hover:bg-amber-100 rounded-xl">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.professeurs.destroy', $professeur) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Supprimer ce professeur ?')"
                                        class="p-3 text-red-600 hover:bg-red-100 rounded-xl">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5" class="py-20 text-center text-gray-500">
                        Aucun professeur trouvé.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-8">
        {{ $professeurs->links() }}
    </div>

</div>

<!-- IMPORTANT : Alpine.js (obligatoire pour le dropdown) -->
<script src="https://unpkg.com/alpinejs" defer></script>

@endsection
