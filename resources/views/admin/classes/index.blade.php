@extends('layouts.admin')

@section('title', 'Gestion des Classes - EduGest')

@section('admin-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row justify-between lg:items-end gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Gestion des Classes
            </h1>

            <p class="text-gray-600 mt-1">
                Année académique :
                <strong>{{ $anneeActive->libelle ?? 'Non définie' }}</strong>
            </p>
        </div>

        <div class="flex items-center gap-4 w-full lg:w-auto">

            <!-- FILTRE FILIÈRE -->
            <div class="relative w-full sm:w-80 z-50" x-data="{ open: false }">

                <!-- INPUT -->
                <button type="button"
                        @click="open = !open"
                        class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-3.5
                               flex items-center justify-between shadow-sm
                               hover:border-blue-400 hover:shadow-md
                               focus:outline-none focus:ring-4 focus:ring-blue-100
                               transition">

                    <span class="text-gray-700 font-medium truncate">
                        {{ request('filiere')
                            ? $filieres->firstWhere('id', request('filiere'))->nom ?? 'Toutes les filières'
                            : 'Toutes les filières' }}
                    </span>

                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"
                       :class="{ 'rotate-180 text-blue-500': open }"></i>

                </button>

                <!-- BACKDROP -->
                <div x-show="open"
                     x-cloak
                     @click="open = false"
                     class="fixed inset-0 z-40 bg-transparent">
                </div>

                <!-- DROPDOWN -->
                <div x-show="open"
                     x-cloak
                     x-transition
                     class="absolute left-0 mt-2 w-full z-50">

                    <div class="bg-white border border-gray-100 rounded-2xl shadow-2xl overflow-hidden">

                        <div class="max-h-56 overflow-y-auto">

                            <!-- ALL -->
                            <a href="{{ route('admin.classes.index') }}"
                               class="flex items-center px-5 py-4 text-gray-700
                                      hover:bg-blue-50 hover:text-blue-600 transition
                                      border-b border-gray-100">

                                <i class="fas fa-layer-group mr-3 text-sm"></i>
                                Toutes les filières

                            </a>

                            <!-- LIST -->
                            @foreach($filieres as $filiere)

                                <a href="{{ route('admin.classes.index', ['filiere' => $filiere->id]) }}"
                                   class="flex items-center justify-between px-5 py-4
                                          hover:bg-blue-50 transition
                                          {{ request('filiere') == $filiere->id
                                              ? 'bg-blue-50 text-blue-600 font-semibold'
                                              : 'text-gray-700' }}">

                                    <div class="flex items-center gap-3">
                                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                                        {{ $filiere->nom }}
                                    </div>

                                    @if(request('filiere') == $filiere->id)
                                        <i class="fas fa-check text-blue-600 text-sm"></i>
                                    @endif

                                </a>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

            <!-- BUTTON -->
            <a href="{{ route('admin.classes.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl
                      flex items-center gap-3 font-medium transition shadow-sm">

                <i class="fas fa-plus"></i>
                Nouvelle Classe

            </a>

        </div>

    </div>

    <!-- TABLE -->
    @if($classes->count() > 0)

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">

            <table class="w-full">

                <thead class="bg-blue-50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-left font-semibold text-gray-700">Nom</th>
                        <th class="px-8 py-5 text-left font-semibold text-gray-700">Niveau</th>
                        <th class="px-8 py-5 text-left font-semibold text-gray-700">Filière</th>
                        <th class="px-8 py-5 text-right font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($classes as $classe)

                        <tr class="hover:bg-blue-50/40 transition">

                            <td class="px-8 py-6 font-semibold text-gray-800">
                                {{ $classe->nom }}
                            </td>

                            <td class="px-8 py-6 text-gray-600">
                                {{ $classe->niveau }}
                            </td>

                            <td class="px-8 py-6 text-gray-700">
                                {{ $classe->filiere->nom ?? '—' }}
                            </td>

                            <td class="px-8 py-6 text-right">

                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('admin.classes.edit', $classe) }}"
                                       class="p-3 text-amber-600 hover:bg-amber-100 rounded-xl">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.classes.destroy', $classe) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Supprimer cette classe ?')"
                                                class="p-3 text-red-600 hover:bg-red-100 rounded-xl">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-8">
            {{ $classes->links() }}
        </div>

    @else

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-20 text-center">

            <h3 class="text-2xl font-semibold text-gray-800">
                Aucune classe trouvée
            </h3>

            <p class="text-gray-500 mt-3">
                Aucune classe ne correspond à votre filtre.
            </p>

        </div>

    @endif

</div>

<!-- Alpine.js -->
<script src="https://unpkg.com/alpinejs" defer></script>

<!-- x-cloak fix -->
<style>
    [x-cloak] {
        display: none !important;
    }
</style>

@endsection
