@extends('layouts.admin')

@section('title', "Étudiants - $classe->nom - MonEcole")

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Étudiants de {{ $classe->nom }}
            </h1>

            <div class="flex flex-wrap items-center gap-2 mt-2 text-sm text-gray-500">

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                    {{ $classe->filiere->nom ?? 'Filière non définie' }}
                </span>

                <span>•</span>

                <span>
                    Année {{ $classe->anneeAcademique->libelle ?? '' }}
                </span>

            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">

            {{-- Retour --}}
            <a href="{{ route('admin.etudiants.classes-by-annee', $classe->annee_academique_id) }}"
               class="h-11 px-4 border border-gray-200 rounded-xl
                      flex items-center justify-center gap-2
                      text-gray-700 hover:bg-gray-50 transition">

                <i class="fas fa-arrow-left text-sm"></i>
                Retour aux classes

            </a>

            {{-- Ajouter --}}
            <a href="{{ route('admin.etudiants.create') }}"
               class="h-11 px-5 bg-blue-600 hover:bg-blue-700
                      text-white rounded-xl flex items-center
                      justify-center gap-2 text-sm font-medium
                      shadow-sm transition">

                <i class="fas fa-plus text-xs"></i>
                Nouvel Étudiant

            </a>

        </div>

    </div>

    {{-- Table --}}
    @if($etudiants->count() > 0)

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Matricule
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Étudiant
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Email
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

                        @foreach($etudiants as $etudiant)

                        <tr class="hover:bg-blue-50/30 transition">

                            {{-- Matricule --}}
                            <td class="px-5 py-4">

                                <span class="font-mono text-sm font-semibold text-blue-700">
                                    {{ $etudiant->matricule }}
                                </span>

                            </td>

                            {{-- Étudiant --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-blue-100
                                                flex items-center justify-center
                                                text-blue-600 font-semibold text-sm">

                                        {{ strtoupper(substr($etudiant->user->name, 0, 1)) }}

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $etudiant->user->name }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Étudiant
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- Email --}}
                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $etudiant->user->email }}
                            </td>

                            {{-- Filière --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center px-3 py-1 rounded-full
                                             bg-gray-100 text-gray-700 text-xs font-medium">

                                    {{ $etudiant->filiere->nom ?? '—' }}

                                </span>

                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.etudiants.edit', $etudiant) }}"
                                       class="w-9 h-9 rounded-lg border border-gray-200
                                              flex items-center justify-center
                                              text-amber-600 hover:bg-amber-50 transition">

                                        <i class="fas fa-edit text-sm"></i>

                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.etudiants.destroy', $etudiant) }}"
                                          method="POST"
                                          class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Supprimer cet étudiant ?')"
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

        {{-- Pagination --}}
        <div class="mt-5">
            {{ $etudiants->links() }}
        </div>

    @else

        {{-- Empty State --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm py-16">

            <div class="flex flex-col items-center justify-center text-center">

                <div class="w-16 h-16 rounded-full bg-blue-50
                            flex items-center justify-center mb-4">

                    <i class="fas fa-user-graduate text-2xl text-blue-500"></i>

                </div>

                <h3 class="text-lg font-semibold text-gray-700 mb-2">
                    Aucun étudiant trouvé
                </h3>

                <p class="text-sm text-gray-500 max-w-md">
                    Aucun étudiant n'est encore inscrit dans cette classe.
                </p>

            </div>

        </div>

    @endif

</div>
@endsection
