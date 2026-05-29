@extends('layouts.professeur')

@section('title', "Étudiants - $classe->nom - MonEcole")

@section('prof-content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Étudiants de {{ $classe->nom }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                {{ $classe->filiere->nom ?? 'Filière non définie' }}
            </p>
        </div>

        <a href="{{ route('professeur.etudiants.index') }}"
           class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center gap-2">

            <i class="fas fa-arrow-left text-xs"></i>
            Retour à mes classes

        </a>

    </div>

    {{-- TABLE --}}
    @if($etudiants->count() > 0)

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Matricule
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Nom complet
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Email
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Filière
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase text-gray-500">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($etudiants as $etudiant)

                            <tr class="hover:bg-blue-50/30 transition">

                                {{-- MATRICULE --}}
                                <td class="px-5 py-4 font-mono text-sm text-gray-700">
                                    {{ $etudiant->matricule }}
                                </td>

                                {{-- NOM --}}
                                <td class="px-5 py-4">

                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $etudiant->user->name }}
                                    </p>

                                </td>

                                {{-- EMAIL --}}
                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $etudiant->user->email }}
                                </td>

                                {{-- FILIERE --}}
                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $etudiant->filiere->nom ?? '—' }}
                                </td>

                                {{-- ACTION --}}
                                <td class="px-5 py-4 text-right">

                                    <a href="{{ route('professeur.notes.create') }}"
                                       class="inline-flex items-center gap-2
                                              bg-blue-600 hover:bg-blue-700
                                              text-white text-xs font-medium
                                              px-4 py-2 rounded-xl shadow-sm transition">

                                        <i class="fas fa-plus text-xs"></i>
                                        Ajouter note

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        <div class="mt-5">
            {{ $etudiants->links() }}
        </div>

    @else

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-14 text-center">

            <div class="text-gray-400 text-sm">
                Aucun étudiant inscrit dans cette classe.
            </div>

        </div>

    @endif

</div>
@endsection
