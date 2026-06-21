@extends('layouts.admin')

@section('title', 'Emplois du Temps')

@section('admin-content')

<div class="min-h-screen bg-slate-50">

    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- HEADER -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 mb-8">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <!-- TEXTE -->
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Gestion des Emplois du Temps
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        Consultez et gérez les emplois du temps des différentes classes.
                    </p>
                </div>

                <!-- FILTRE -->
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

                            <!-- ALL -->
                            <a href="{{ route('admin.emplois.index') }}"
                               class="flex items-center gap-3 px-4 py-3 text-sm
                                      text-slate-700 hover:bg-slate-50 border-b border-slate-100">

                                <i class="fas fa-layer-group text-slate-500"></i>
                                Toutes les classes
                            </a>

                            <!-- LIST -->
                            @foreach($classes as $classe)

                                <a href="{{ route('admin.emplois.index', ['classe_id' => $classe->id]) }}"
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

        <!-- CARTES -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            @forelse($filteredClasses ?? $classes as $classe)

                <div class="group bg-white border border-slate-200 rounded-2xl p-5 shadow-sm
                            transition-all duration-300 hover:-translate-y-1 hover:shadow-lg
                            hover:border-[#243f73]/20">

                    <!-- HEADER -->
                    <div class="flex items-start justify-between">

                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 group-hover:text-[#243f73] transition">
                                {{ $classe->nom }}
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                {{ $classe->filiere->nom ?? 'Filière non définie' }}
                            </p>
                        </div>

                        @if($classe->emploisDuTemps->where('is_active', true)->count() > 0)
                            <span class="px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-100">
                                Actif
                            </span>
                        @endif

                    </div>

                    <!-- INFO -->
                    <div class="mt-4 pt-4 border-t border-slate-100">

                        <div class="flex items-center justify-between text-sm">

                            <span class="text-slate-500">
                                Emplois disponibles
                            </span>

                            <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-semibold">
                                {{ $classe->emploisDuTemps->count() }}
                            </span>

                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="mt-5">

                        <a href="{{ route('admin.emplois.show-by-classe', $classe) }}"
                           class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium
                                  text-[#243f73] bg-[#243f73]/5 border border-[#243f73]/10
                                  transition-all duration-300 hover:bg-[#243f73] hover:text-white hover:border-[#243f73]">

                            <i class="fas fa-calendar-alt text-xs"></i>
                            Voir l'emploi du temps

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-full">
                    <div class="bg-white border border-slate-200 rounded-xl p-10 text-center shadow-sm">

                        <div class="w-16 h-16 mx-auto flex items-center justify-center rounded-full bg-slate-100 mb-4">
                            <i class="fas fa-calendar-alt text-2xl text-slate-400"></i>
                        </div>

                        <h3 class="text-lg font-semibold text-slate-700">
                            Aucune classe trouvée
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Ajoutez des classes pour commencer à gérer les emplois du temps.
                        </p>

                    </div>
                </div>

            @endforelse

        </div>

    </div>
</div>

<!-- JS DROPDOWN -->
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
