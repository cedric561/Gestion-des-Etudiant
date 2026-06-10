@extends('layouts.admin')

@section('title', 'Gestion des Classes - MonEcole')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Gestion des Classes
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Année académique :
                <span class="inline-flex items-center px-3 py-1 rounded-full
                             bg-blue-50 text-blue-700 text-sm font-medium">

                    {{ $anneeActive->libelle ?? 'Non définie' }}

                </span>
            </p>

        </div>


        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">

            {{-- FILTRE --}}
            <div class="relative w-full sm:w-72 z-50" x-data="{ open: false }">

                {{-- BUTTON --}}
                <button type="button"
                        @click="open = !open"
                        class="h-11 w-full px-4 bg-white border border-gray-200
                               rounded-xl flex items-center justify-between
                               hover:border-blue-400 focus:ring-4 focus:ring-blue-100
                               transition">

                    <span class="truncate text-sm font-medium text-gray-700">

                        {{ request('filiere')
                            ? ($filieres->firstWhere('id', request('filiere'))->nom ?? 'Toutes les filières')
                            : 'Toutes les filières' }}

                    </span>

                    <i class="fas fa-chevron-down text-xs text-gray-400 transition duration-200"
                       :class="open ? 'rotate-180 text-blue-500' : ''"></i>

                </button>

                {{-- BACKDROP --}}
                <div x-show="open"
                     x-cloak
                     @click="open = false"
                     class="fixed inset-0 z-40"></div>

                {{-- DROPDOWN --}}
                <div x-show="open"
                     x-transition
                     x-cloak
                     class="absolute left-0 mt-2 w-full z-50">

                    <div class="bg-white border border-gray-100 rounded-xl shadow-lg overflow-hidden">

                        <div class="max-h-60 overflow-y-auto">

                            {{-- ALL --}}
                            <a href="{{ route('admin.classes.index') }}"
                               class="flex items-center gap-3 px-4 py-3 text-sm transition
                                      border-b border-gray-100
                                      hover:bg-gray-50 text-gray-700">

                                <i class="fas fa-layer-group text-xs"></i>
                                Toutes les filières

                            </a>

                            {{-- LIST --}}
                            @foreach($filieres as $filiere)

                                <a href="{{ route('admin.classes.index', ['filiere' => $filiere->id]) }}"
                                   class="flex items-center justify-between px-4 py-3 text-sm transition
                                          {{ request('filiere') == $filiere->id
                                              ? 'bg-blue-50 text-blue-600 font-semibold'
                                              : 'text-gray-700 hover:bg-gray-50' }}">

                                    <div class="flex items-center gap-2">

                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>

                                        {{ $filiere->nom }}

                                    </div>

                                    @if(request('filiere') == $filiere->id)
                                        <i class="fas fa-check text-xs"></i>
                                    @endif

                                </a>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>
            <a  href="{{ route('admin.classes.importForm') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-2 py-2 rounded-xl flex items-center gap-4">
                    <i class="fas fa-file-import"></i> Importer CSV
                </a>

            {{-- BUTTON --}}
            <a href="{{ route('admin.classes.create') }}"
               class="h-11 px-5 bg-blue-600 hover:bg-blue-700
                      text-white rounded-xl flex items-center
                      justify-center gap-2 text-sm font-medium
                      shadow-sm transition whitespace-nowrap">

                <i class="fas fa-plus text-xs"></i>
                Nouvelle Classe

            </a>

        </div>

    </div>

    {{-- TABLE --}}
    @if($classes->count() > 0)

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Classe
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Niveau
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Filière
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($classes as $classe)

                            <tr class="hover:bg-blue-50/30 transition">

                                {{-- NOM --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-10 h-10 rounded-full bg-blue-100
                                                    flex items-center justify-center
                                                    text-blue-600">

                                            <i class="fas fa-school text-sm"></i>

                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">
                                                {{ $classe->nom }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                Classe
                                            </p>
                                        </div>

                                    </div>

                                </td>

                                {{-- NIVEAU --}}
                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $classe->niveau }}
                                </td>

                                {{-- FILIERE --}}
                                <td class="px-5 py-4">

                                    <span class="inline-flex items-center px-3 py-1
                                                 rounded-full bg-blue-50
                                                 text-blue-700 text-xs font-medium">

                                        {{ $classe->filiere->nom ?? '—' }}

                                    </span>

                                </td>

                                {{-- ACTIONS --}}
                                <td class="px-5 py-4">

                                    <div class="flex justify-end items-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.classes.edit', $classe) }}"
                                           class="w-9 h-9 rounded-lg border border-gray-200
                                                  flex items-center justify-center
                                                  text-amber-600 hover:bg-amber-50 transition">

                                            <i class="fas fa-edit text-sm"></i>

                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.classes.destroy', $classe) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Supprimer cette classe ?')"
                                                    class="w-9 h-9 rounded-lg border border-gray-200
                                                           flex items-center justify-center
                                                           text-red-600 hover:bg-red-50 transition">

                                                <i class="fas fa-trash text-sm"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        <div class="mt-5">
            {{ $classes->links() }}
        </div>

    @else

        {{-- EMPTY --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm py-16">

            <div class="flex flex-col items-center justify-center text-center">

                <div class="w-16 h-16 rounded-full bg-blue-50
                            flex items-center justify-center mb-4">

                    <i class="fas fa-school text-2xl text-blue-500"></i>

                </div>

                <h3 class="text-lg font-semibold text-gray-700 mb-2">
                    Aucune classe trouvée
                </h3>

                <p class="text-sm text-gray-500">
                    Aucune classe ne correspond à votre filtre.
                </p>

            </div>

        </div>

    @endif


</div>



<script src="https://unpkg.com/alpinejs" defer></script>

<style>
    [x-cloak] { display: none !important; }
</style>

@endsection
