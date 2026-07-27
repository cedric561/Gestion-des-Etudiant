@extends('layouts.admin')

@section('title', 'Gestion des Cours - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

        {{-- HEADER --}}
<div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6 mb-8">

    {{-- TITRE --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">
            Gestion des Cours
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Gérez les cours et les affectations des professeurs
        </p>
    </div>

    {{-- ACTIONS --}}
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full xl:w-auto">

        {{-- FILTRE PROFESSEUR --}}
        <div class="relative w-full sm:w-80">

            <button
                type="button"
                id="professeurBtn"
                class="w-full h-12 px-4 bg-white border border-slate-200 rounded-xl
                       flex items-center justify-between
                       text-sm font-medium text-slate-700
                       shadow-sm hover:border-blue-300
                       focus:ring-4 focus:ring-blue-100
                       transition">

                <span class="truncate">

                    @if(request('professeur_id'))

                        @php
                            $selectedProf = $professeurs->firstWhere('id', request('professeur_id'));
                        @endphp

                        {{ $selectedProf?->user?->name ?? 'Professeur' }}

                    @else

                        Tous les professeurs

                    @endif

                </span>

                <i id="professeurIcon"
                   class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-300">
                </i>

            </button>

            {{-- MENU --}}
            <div
                id="professeurMenu"
                class="hidden absolute top-full left-0 mt-2 w-full z-50
                       bg-white border border-slate-200 rounded-xl
                       shadow-xl overflow-hidden">

                <div class="max-h-72 overflow-y-auto">

                    {{-- TOUS --}}
                    <a href="{{ route('admin.cours.index') }}"
                       class="flex items-center gap-3 px-4 py-3 text-sm transition
                              {{ !request('professeur_id')
                                  ? 'bg-blue-50 text-blue-600 font-semibold'
                                  : 'text-slate-700 hover:bg-slate-50' }}">

                        <i class="fas fa-layer-group text-xs"></i>

                        Tous les professeurs

                    </a>

                    @foreach($professeurs as $prof)

                        <a href="{{ route('admin.cours.index', ['professeur_id' => $prof->id]) }}"
                           class="flex items-center justify-between
                                  px-4 py-3 text-sm transition
                                  {{ request('professeur_id') == $prof->id
                                      ? 'bg-blue-50 text-blue-600 font-semibold'
                                      : 'text-slate-700 hover:bg-slate-50' }}">

                            <div class="flex items-center gap-3">

                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>

                                <span class="truncate">
                                    {{ $prof->user->name }}
                                </span>

                            </div>

                            @if(request('professeur_id') == $prof->id)
                                <i class="fas fa-check text-xs"></i>
                            @endif

                        </a>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- BOUTON AJOUT --}}
        <a href="{{ route('admin.cours.create') }}"
           class="h-12 px-5 bg-blue-600 hover:bg-blue-700
                  text-white rounded-xl flex items-center
                  justify-center gap-2 text-sm font-medium
                  shadow-sm transition whitespace-nowrap">

            <i class="fas fa-plus text-xs"></i>

            Nouveau Cours

        </a>

    </div>

</div>

    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="mb-5 flex items-center gap-3
                    px-4 py-3 rounded-xl border border-green-200
                    bg-green-50 text-green-700 text-sm">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif

    {{-- TABLE --}}
    <div class="bg-white border border-gray-100
                rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-100">

                    <tr>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Matière
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Professeur
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Classe
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Salle
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($cours as $cour)

                        <tr class="hover:bg-blue-50/30 transition">

                            {{-- MATIERE --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-blue-100
                                                flex items-center justify-center
                                                text-blue-600">

                                        <i class="fas fa-book text-sm"></i>

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $cour->matiere->nom ?? '—' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Cours
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- PROF --}}
                            <td class="px-5 py-4 text-sm text-gray-700">
                                {{ $cour->professeur->user->name ?? '—' }}
                            </td>

                            {{-- CLASSE --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center px-3 py-1
                                             rounded-full bg-gray-100
                                             text-gray-700 text-xs font-medium">

                                    {{ $cour->classe->nom ?? '—' }}

                                </span>

                            </td>

                            {{-- SALLE --}}
                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $cour->salle->nom ?? '—' }}
                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.cours.edit', $cour) }}"
                                       class="w-9 h-9 rounded-lg border border-gray-200
                                              flex items-center justify-center
                                              text-amber-600 hover:bg-amber-50 transition">

                                        <i class="fas fa-edit text-sm"></i>

                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.cours.destroy', $cour) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Supprimer ce cours ?')"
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

                            <td colspan="5" class="py-16 text-center">

                                <div class="flex flex-col items-center justify-center text-gray-400">

                                    <div class="w-16 h-16 rounded-full bg-blue-50
                                                flex items-center justify-center mb-4">

                                        <i class="fas fa-book-open text-2xl text-blue-500"></i>

                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-700 mb-2">
                                        Aucun cours trouvé
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Aucun cours n'est associé à ce professeur.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-5">
        {{ $cours->links() }}
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const btn = document.getElementById('professeurBtn');
    const menu = document.getElementById('professeurMenu');
    const icon = document.getElementById('professeurIcon');

    btn.addEventListener('click', (e) => {
        e.stopPropagation();

        menu.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    });

    menu.addEventListener('click', (e) => {
        e.stopPropagation();
    });

    document.addEventListener('click', () => {
        menu.classList.add('hidden');
        icon.classList.remove('rotate-180');
    });

});
</script>

<script src="https://unpkg.com/alpinejs" defer></script>
@endsection
