@extends('layouts.admin')

@section('title', 'Gestion des Matières - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Gestion des Matières
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Créez et gérez les matières de l’établissement
            </p>
        </div>

        {{-- ACTION --}}
        <a href="{{ route('admin.matieres.create') }}"
           class="h-11 px-5 bg-blue-600 hover:bg-blue-700
                  text-white rounded-xl flex items-center
                  justify-center gap-2 text-sm font-medium
                  shadow-sm transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvelle Matière

        </a>

    </div>

    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="mb-5 px-4 py-3 rounded-xl
                    bg-green-50 border border-green-200
                    text-green-700 text-sm flex items-center gap-2">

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
                            N°
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Matière
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Coefficient
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($matieres as $matiere)

                        <tr class="hover:bg-blue-50/30 transition">

                            {{-- INDEX --}}
                            <td class="px-5 py-4 text-sm text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            {{-- NOM --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-blue-100
                                                flex items-center justify-center
                                                text-blue-600">

                                        <i class="fas fa-book text-sm"></i>

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $matiere->nom }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Matière scolaire
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- COEFFICIENT --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center px-3 py-1
                                             rounded-full bg-blue-50
                                             text-blue-700 text-xs font-medium">

                                    Coefficient : {{ $matiere->coefficient }}

                                </span>

                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.matieres.edit', $matiere) }}"
                                       class="w-9 h-9 rounded-lg border border-gray-200
                                              flex items-center justify-center
                                              text-amber-600 hover:bg-amber-50 transition">

                                        <i class="fas fa-edit text-sm"></i>

                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.matieres.destroy', $matiere) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Supprimer cette matière ?')"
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

                            <td colspan="4" class="py-16 text-center">

                                <div class="flex flex-col items-center justify-center text-gray-400">

                                    <div class="w-16 h-16 rounded-full bg-blue-50
                                                flex items-center justify-center mb-4">

                                        <i class="fas fa-book-open text-2xl text-blue-500"></i>

                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-700 mb-2">
                                        Aucune matière trouvée
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Aucune matière n’a encore été ajoutée.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
