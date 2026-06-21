@extends('layouts.admin')

@section('title', "Classes - $annee->libelle - MonEcole")

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER + FILTRE -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Classes de {{ $annee->libelle }}
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Sélectionnez une classe ou ajoutez un étudiant
            </p>
        </div>

        <!-- FILTRE PAR CLASSE -->
<div class="relative w-full lg:w-80 z-50" id="filterDropdown">

    <!-- BUTTON -->
    <button type="button"
            id="filterButton"
            class="h-11 w-full px-5 bg-white border border-gray-200 rounded-2xl
                   flex items-center justify-between hover:border-indigo-400 transition">

        <span class="truncate text-sm font-medium text-gray-700">
            {{ request('classe_id')
                ? ($classes->firstWhere('id', request('classe_id'))->nom ?? 'Toutes les classes')
                : 'Toutes les classes' }}
        </span>

        <i id="filterIcon"
           class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200">
        </i>
    </button>

    <!-- DROPDOWN -->
    <div id="filterMenu"
         class="hidden absolute left-0 mt-2 w-full bg-white border border-gray-100
                rounded-2xl shadow-xl overflow-hidden z-50">

        <div class="max-h-72 overflow-y-auto py-2">

            <a href="{{ route('admin.etudiants.classes-by-annee', $annee) }}"
               class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b">
                <i class="fas fa-layer-group"></i>
                Toutes les classes
            </a>

            @foreach($classes as $classe)
                <a href="{{ route('admin.etudiants.classes-by-annee', $annee) }}?classe_id={{ $classe->id }}"
                   class="flex items-center justify-between px-5 py-3 text-sm transition
                          {{ request('classe_id') == $classe->id ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">

                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                        {{ $classe->nom }}
                    </div>

                    @if(request('classe_id') == $classe->id)
                        <i class="fas fa-check text-indigo-600"></i>
                    @endif

                </a>
            @endforeach

        </div>
    </div>

</div>

        <!-- Bouton Nouvel étudiant -->
        <a href="{{ route('admin.etudiants.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-sm transition whitespace-nowrap">
            <i class="fas fa-plus text-xs"></i>
            Nouvel étudiant
        </a>

    </div>

    <!-- GRID DES CLASSES -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        @forelse($filteredClasses ?? $classes as $classe)

            <div class="group bg-white border border-gray-100 rounded-2xl p-5 hover:border-indigo-200 hover:shadow-md transition-all duration-200">

                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-indigo-600 transition">
                            {{ $classe->nom }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $classe->filiere->nom ?? 'Filière non définie' }}
                        </p>
                    </div>

                    <span class="text-xs px-3 py-1 rounded-lg bg-gray-100 text-gray-600">
                        {{ $classe->niveau ?? '—' }}
                    </span>
                </div>

                <div class="mt-6 flex items-end justify-between">
                    <div>
                        <p class="text-3xl font-bold text-indigo-600">{{ $classe->etudiants_count }}</p>
                        <p class="text-xs text-gray-500">étudiants</p>
                    </div>

                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <i class="fas fa-users text-sm"></i>
                    </div>
                </div>

                <a href="{{ route('admin.etudiants.show-by-classe', $classe) }}"
                   class="mt-5 inline-flex items-center justify-center w-full bg-gray-50 border border-gray-100 text-gray-700 text-sm font-medium py-2.5 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                    Voir les étudiants
                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>

            </div>

        @empty
            <div class="col-span-full text-center py-16">
                <p class="text-gray-500">Aucune classe trouvée pour ce filtre.</p>
            </div>
        @endforelse

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const dropdown = document.getElementById('filterDropdown');
    const button = document.getElementById('filterButton');
    const menu = document.getElementById('filterMenu');
    const icon = document.getElementById('filterIcon');

    button.addEventListener('click', (e) => {
        e.stopPropagation();

        menu.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    });

    document.addEventListener('click', (e) => {

        if (!dropdown.contains(e.target)) {
            menu.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }

    });

});
</script>

@endsection
