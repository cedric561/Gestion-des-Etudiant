@extends('layouts.admin')

@section('title', 'Gestion des Cours - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row justify-between lg:items-end gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Gestion des Cours
            </h1>

            <p class="text-gray-600 mt-2">
                Gérez les cours et les affectations des professeurs.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 w-full lg:w-auto">

            <!-- FILTRE PROFESSEUR -->
            <div class="relative w-full sm:w-80"
                 x-data="{ open: false }">

                <!-- BUTTON -->
                <button type="button"
                        @click="open = !open"
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-3.5
                               flex items-center justify-between
                               hover:border-blue-400 hover:shadow-sm
                               focus:outline-none focus:ring-4 focus:ring-blue-100
                               transition">

                    <span class="text-gray-700 font-medium truncate">

                        @if(request('professeur_id'))

                            @php
                                $selectedProf = $professeurs->firstWhere('id', request('professeur_id'));
                            @endphp

                            {{ $selectedProf?->user?->name ?? 'Professeur' }}

                        @else

                            Tous les professeurs

                        @endif

                    </span>

                    <i class="fas fa-chevron-down text-gray-400 transition duration-200"
                       :class="open ? 'rotate-180 text-blue-500' : ''"></i>

                </button>

                <!-- OVERLAY -->
                <div x-show="open"
                     class="fixed inset-0 z-40"
                     @click="open = false">
                </div>

                <!-- DROPDOWN -->
                <div x-show="open"
                     x-transition
                     class="absolute left-0 right-0 top-full mt-2 z-50
                            bg-white border border-gray-200 rounded-xl
                            shadow-lg overflow-hidden">

                    <div class="max-h-60 overflow-y-auto">

                        <!-- TOUS -->
                        <a href="{{ route('admin.cours.index') }}"
                           class="flex items-center px-5 py-3
                                  hover:bg-blue-50 transition
                                  {{ !request('professeur_id')
                                      ? 'bg-blue-50 text-blue-600 font-semibold'
                                      : 'text-gray-700' }}">

                            <i class="fas fa-layer-group mr-3 text-sm"></i>

                            Tous les professeurs

                        </a>

                        <!-- LISTE -->
                        @foreach($professeurs as $prof)

                            <a href="{{ route('admin.cours.index', ['professeur_id' => $prof->id]) }}"
                               class="flex items-center justify-between px-5 py-3
                                      hover:bg-blue-50 transition
                                      {{ request('professeur_id') == $prof->id
                                          ? 'bg-blue-50 text-blue-600 font-semibold'
                                          : 'text-gray-700' }}">

                                <div class="flex items-center gap-3">

                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>

                                    {{ $prof->user->name }}

                                </div>

                                @if(request('professeur_id') == $prof->id)
                                    <i class="fas fa-check text-sm"></i>
                                @endif

                            </a>

                        @endforeach

                    </div>

                </div>

            </div>

            <!-- BUTTON -->
            <a href="{{ route('admin.cours.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl
                      flex items-center justify-center gap-3 font-medium
                      transition shadow-sm hover:shadow-md whitespace-nowrap">

                <i class="fas fa-plus"></i>

                Nouveau Cours

            </a>

        </div>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700
                    px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-3xl border border-gray-100
                shadow-sm overflow-hidden">

        <table class="w-full">

            <thead class="bg-blue-50 border-b border-gray-100">

                <tr>

                    <th class="px-8 py-5 text-left font-semibold text-gray-700">
                        Matière
                    </th>

                    <th class="px-8 py-5 text-left font-semibold text-gray-700">
                        Professeur
                    </th>

                    <th class="px-8 py-5 text-left font-semibold text-gray-700">
                        Classe
                    </th>

                    <th class="px-8 py-5 text-left font-semibold text-gray-700">
                        Salle
                    </th>

                    <th class="px-8 py-5 text-right font-semibold text-gray-700">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($cours as $cour)

                    <tr class="hover:bg-blue-50/40 transition group">

                        <td class="px-8 py-6 font-medium text-gray-800">
                            {{ $cour->matiere->nom ?? '—' }}
                        </td>

                        <td class="px-8 py-6 text-gray-700">
                            {{ $cour->professeur->user->name ?? '—' }}
                        </td>

                        <td class="px-8 py-6 text-gray-600">
                            {{ $cour->classe->nom ?? '—' }}
                        </td>

                        <td class="px-8 py-6 text-gray-600">
                            {{ $cour->salle->nom ?? '—' }}
                        </td>

                        <td class="px-8 py-6 text-right">

                            <div class="flex justify-end gap-2 opacity-0
                                        group-hover:opacity-100 transition">

                                <!-- EDIT -->
                                <a href="{{ route('admin.cours.edit', $cour) }}"
                                   class="p-3 text-amber-600 hover:bg-amber-100
                                          rounded-xl transition">

                                    <i class="fas fa-edit"></i>

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('admin.cours.destroy', $cour) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Supprimer ce cours ?')"
                                            class="p-3 text-red-600 hover:bg-red-100
                                                   rounded-xl transition">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="text-center py-16 text-gray-500">

                            Aucun cours trouvé pour ce professeur.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- PAGINATION -->
    <div class="mt-8">
        {{ $cours->links() }}
    </div>

</div>

<!-- ALPINE -->
<script src="https://unpkg.com/alpinejs" defer></script>

@endsection
