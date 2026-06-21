@extends('layouts.admin')

@section('title', 'Gestion des Notes - EduGest')

@section('admin-content')

<div class="min-h-screen bg-slate-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- HEADER -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 mb-8">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>
                    <h1 class="text-3xl font-bold text-slate-900">
                        Gestion des Notes
                    </h1>

                    <p class="mt-2 text-slate-500">
                        Sélectionnez une classe pour consulter et gérer les notes des étudiants.
                    </p>
                </div>

                <!-- DROPDOWN -->
                <div class="relative w-full sm:w-80">

                    <button type="button"
                            id="dropdownButton"
                            class="w-full h-12 px-4 bg-white border border-slate-200 rounded-2xl
                                   flex items-center justify-between shadow-sm
                                   hover:border-[#243f73]/40
                                   focus:ring-4 focus:ring-blue-100 transition">

                        <span class="truncate text-sm font-medium text-slate-700">
                            {{ request('classe_id')
                                ? ($classes->firstWhere('id', request('classe_id'))->nom ?? 'Toutes les classes')
                                : 'Toutes les classes' }}
                        </span>

                        <i id="arrow"
                           class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200"></i>

                    </button>

                    <!-- MENU -->
                    <div id="dropdownMenu"
                         class="hidden absolute left-0 top-full mt-2 w-full
                                bg-white border border-slate-200
                                rounded-2xl shadow-xl z-50">

                        <div class="max-h-80 overflow-y-auto py-2">

                            <a href="{{ route('admin.notes.index') }}"
                               class="flex items-center gap-3 px-4 py-3 text-sm
                                      text-slate-700 hover:bg-slate-50 border-b border-slate-100">

                                <i class="fas fa-layer-group text-slate-500"></i>
                                Toutes les classes
                            </a>

                            @foreach($classes as $classe)

                                <a href="{{ route('admin.notes.index', ['classe_id' => $classe->id]) }}"
                                   class="flex items-center justify-between px-4 py-3 text-sm transition
                                          {{ request('classe_id') == $classe->id
                                              ? 'bg-blue-50 text-[#243f73] font-medium'
                                              : 'text-slate-700 hover:bg-slate-50' }}">

                                    <div class="flex items-center gap-3 min-w-0">

                                        <span class="w-2.5 h-2.5 rounded-full bg-[#243f73]"></span>

                                        <div class="min-w-0">
                                            <p class="truncate font-medium">
                                                {{ $classe->nom }}
                                            </p>

                                            <p class="text-xs text-slate-400 truncate">
                                                {{ $classe->filiere->nom ?? 'Sans filière' }}
                                            </p>
                                        </div>

                                    </div>

                                    @if(request('classe_id') == $classe->id)
                                        <i class="fas fa-check text-[#243f73]"></i>
                                    @endif

                                </a>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- CLASSES GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

            @forelse($filteredClasses ?? $classes as $classe)

                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm
                            hover:shadow-lg hover:border-[#243f73]/20
                            transition-all duration-300">

                    <div class="p-6">

                        <div class="flex justify-between items-start mb-5">

                            <div>
                                <h2 class="text-xl font-bold text-slate-900">
                                    {{ $classe->nom }}
                                </h2>

                                <p class="text-slate-500 mt-1">
                                    {{ $classe->filiere->nom ?? 'Filière non définie' }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#243f73]">
                                {{ $classe->niveau ?? 'N/A' }}
                            </span>

                        </div>

                        <div class="pt-4 border-t border-slate-100">

                            <p class="text-xs uppercase tracking-widest text-slate-400 mb-2">
                                Année Académique
                            </p>

                            <p class="font-medium text-slate-700">
                                {{ $classe->anneeAcademique->libelle ?? 'Non définie' }}
                            </p>

                        </div>

                    </div>

                    <div class="px-6 pb-6">

                        <a href="{{ route('admin.notes.show-by-classe', $classe) }}"
                           class="flex items-center justify-center w-full
                                  rounded-2xl py-3.5
                                  bg-[#243f73] hover:bg-[#1b315a]
                                  text-white font-semibold transition">

                            Gérer les notes

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-full">

                    <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-16 text-center">

                        <p class="text-slate-500">
                            Aucune classe trouvée pour ce filtre.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>
</div>

<!-- JS -->
<script>
    const button = document.getElementById('dropdownButton');
    const menu = document.getElementById('dropdownMenu');
    const arrow = document.getElementById('arrow');

    let open = false;

    button.addEventListener('click', (e) => {
        e.stopPropagation();
        open = !open;

        menu.classList.toggle('hidden', !open);
        arrow.classList.toggle('rotate-180', open);
    });

    document.addEventListener('click', () => {
        open = false;
        menu.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    });

    menu.addEventListener('click', (e) => {
        e.stopPropagation();
    });
</script>

@endsection
