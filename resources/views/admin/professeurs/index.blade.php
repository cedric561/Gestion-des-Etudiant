@extends('layouts.admin')

@section('title', 'Gestion des Professeurs - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Gestion des Professeurs
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Gérez les enseignants et leurs spécialités
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">

            {{-- Select --}}
            <div class="relative w-full sm:w-72"
                 x-data="{ open: false }">

                <button type="button"
                        @click="open = !open"
                        class="w-full h-11 px-4 bg-white border border-gray-200 rounded-xl
                               flex items-center justify-between text-sm
                               hover:border-blue-400 focus:ring-4 focus:ring-blue-100
                               transition">

                    <span class="truncate text-gray-700 font-medium">
                        {{ request('specialite') ?? 'Toutes les spécialités' }}
                    </span>

                    <i class="fas fa-chevron-down text-xs text-gray-400 transition duration-200"
                       :class="open ? 'rotate-180 text-blue-500' : ''"></i>

                </button>

                {{-- Overlay --}}
                <div x-show="open"
                     x-transition.opacity
                     class="fixed inset-0 z-40"
                     @click="open = false">
                </div>

                {{-- Dropdown --}}
                <div x-show="open"
                     x-transition
                     class="absolute z-50 mt-2 w-full bg-white border border-gray-100
                            rounded-xl shadow-lg overflow-hidden">

                    <a href="{{ route('admin.professeurs.index') }}"
                       class="flex items-center gap-3 px-4 py-3 text-sm
                              text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">

                        <i class="fas fa-layer-group text-xs"></i>
                        Toutes les spécialités
                    </a>

                    @foreach($specialites as $specialite)

                        <a href="{{ route('admin.professeurs.index', ['specialite' => $specialite]) }}"
                           class="flex items-center justify-between px-4 py-3 text-sm transition
                                  {{ request('specialite') == $specialite
                                      ? 'bg-blue-50 text-blue-600 font-semibold'
                                      : 'text-gray-700 hover:bg-gray-50' }}">

                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                {{ $specialite }}
                            </div>

                            @if(request('specialite') == $specialite)
                                <i class="fas fa-check text-xs"></i>
                            @endif

                        </a>

                    @endforeach

                </div>

            </div>

            {{-- Button --}}
            <a href="{{ route('admin.professeurs.create') }}"
               class="h-11 px-5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl
                      flex items-center justify-center gap-2 text-sm font-medium
                      transition shadow-sm whitespace-nowrap">

                <i class="fas fa-plus text-xs"></i>
                Nouveau Professeur

            </a>

        </div>

    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="mb-5 px-4 py-3 rounded-xl border border-green-200
                    bg-green-50 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-100">

                    <tr class="text-left">

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Professeur
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Email
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Spécialité
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Téléphone
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($professeurs as $professeur)

                    <tr class="hover:bg-blue-50/40 transition">

                        {{-- Nom --}}
                        <td class="px-5 py-4">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-full bg-blue-100
                                            flex items-center justify-center
                                            text-blue-600 font-semibold text-sm">

                                    {{ strtoupper(substr($professeur->user->name, 0, 1)) }}

                                </div>

                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">
                                        {{ $professeur->user->name }}
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Professeur
                                    </p>
                                </div>

                            </div>

                        </td>

                        {{-- Email --}}
                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $professeur->user->email }}
                        </td>

                        {{-- Spécialité --}}
                        <td class="px-5 py-4">

                            <span class="inline-flex items-center px-3 py-1 rounded-full
                                         bg-blue-50 text-blue-700 text-xs font-medium">

                                {{ $professeur->specialite ?? 'Non définie' }}

                            </span>

                        </td>

                        {{-- Téléphone --}}
                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $professeur->telephone ?? '—' }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-5 py-4">

                            <div class="flex justify-end items-center gap-2">

                                <a href="{{ route('admin.professeurs.edit', $professeur) }}"
                                   class="w-9 h-9 rounded-lg border border-gray-200
                                          flex items-center justify-center
                                          text-amber-600 hover:bg-amber-50 transition">

                                    <i class="fas fa-edit text-sm"></i>

                                </a>

                                <form action="{{ route('admin.professeurs.destroy', $professeur) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Supprimer ce professeur ?')"
                                            class="w-9 h-9 rounded-lg border border-gray-200
                                                   flex items-center justify-center
                                                   text-red-600 hover:bg-red-50 transition">

                                        <i class="fas fa-trash text-sm"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="py-14 text-center">

                            <div class="flex flex-col items-center justify-center text-gray-400">

                                <i class="fas fa-users text-3xl mb-3"></i>

                                <p class="text-sm">
                                    Aucun professeur trouvé
                                </p>

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $professeurs->links() }}
    </div>

</div>

<script src="https://unpkg.com/alpinejs" defer></script>
@endsection
