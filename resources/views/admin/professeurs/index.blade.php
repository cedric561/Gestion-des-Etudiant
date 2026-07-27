@extends('layouts.admin')

@section('title', 'Gestion des Professeurs - E-School')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">



        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6 mb-8">

            <!-- Titre -->
            <div class="min-w-0">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">
                    Gestion des Professeurs
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Gérez les enseignants, leurs spécialités et leurs informations.
                </p>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full xl:w-auto">

                <!-- Filtre spécialité -->
                <div class="relative w-full sm:w-72">

                    <button
                        type="button"
                        id="specialiteBtn"
                        class="w-full h-12 px-4 bg-white border border-slate-200 rounded-xl
                            flex items-center justify-between
                            text-sm font-medium text-slate-700
                            shadow-sm hover:border-blue-300
                            focus:ring-4 focus:ring-blue-100
                            transition">

                        <span class="truncate">
                            {{ request('specialite') ?? 'Toutes les spécialités' }}
                        </span>

                        <i id="specialiteIcon"
                        class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-300">
                        </i>

                    </button>

                    <!-- Dropdown -->
                    <div
                        id="specialiteMenu"
                        class="hidden absolute top-full left-0 mt-2 w-full z-50
                            bg-white rounded-xl border border-slate-200
                            shadow-xl overflow-hidden">

                        <a href="{{ route('admin.professeurs.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm
                                border-b border-slate-100
                                text-slate-700 hover:bg-blue-50 transition">

                            <i class="fas fa-layer-group text-slate-400"></i>
                            <span>Toutes les spécialités</span>

                        </a>

                        <div class="max-h-64 overflow-y-auto">

                            @foreach($specialites as $specialite)

                                <a href="{{ route('admin.professeurs.index', ['specialite' => $specialite]) }}"
                                class="flex items-center gap-3 px-4 py-3 text-sm transition
                                        {{ request('specialite') == $specialite
                                            ? 'bg-blue-50 text-blue-600 font-semibold'
                                            : 'text-slate-700 hover:bg-slate-50' }}">

                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500 flex-shrink-0"></span>

                                    <span class="truncate">
                                        {{ $specialite }}
                                    </span>

                                </a>

                            @endforeach

                        </div>

                    </div>

                </div>

                <!-- Import CSV -->
                <a href="{{ route('admin.professeurs.importForm') }}"
                class="h-12 px-5 bg-emerald-600 hover:bg-emerald-700
                        text-white rounded-xl
                        flex items-center justify-center gap-2
                        text-sm font-medium shadow-sm transition whitespace-nowrap">

                    <i class="fas fa-file-import"></i>
                    Importer CSV

                </a>

                <!-- Nouveau professeur -->
                <a href="{{ route('admin.professeurs.create') }}"
                class="h-12 px-5 bg-blue-600 hover:bg-blue-700
                        text-white rounded-xl
                        flex items-center justify-center gap-2
                        text-sm font-medium shadow-sm transition whitespace-nowrap">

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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('specialiteBtn');
    const menu = document.getElementById('specialiteMenu');
    const icon = document.getElementById('specialiteIcon');

    btn.addEventListener('click', function (e) {
        e.stopPropagation();

        menu.classList.toggle('hidden');

        icon.classList.toggle('rotate-180');
    });

    document.addEventListener('click', function () {
        menu.classList.add('hidden');
        icon.classList.remove('rotate-180');
    });

    menu.addEventListener('click', function (e) {
        e.stopPropagation();
    });

});
</script>

<script src="https://unpkg.com/alpinejs" defer></script>
@endsection
