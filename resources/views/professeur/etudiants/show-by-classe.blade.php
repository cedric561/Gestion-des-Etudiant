@extends('layouts.professeur')

@section('title', "Étudiants - $classe->nom - MonEcole")

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Étudiants de {{ $classe->nom }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                {{ $classe->filiere->nom ?? 'Filière non définie' }}
            </p>
        </div>

        <a href="{{ route('professeur.etudiants.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-indigo-600 transition">

            <i class="fas fa-arrow-left text-xs"></i>
            Retour aux classes

        </a>

    </div>

    {{-- TABLE --}}
    @if($etudiants->count() > 0)

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    {{-- HEADER TABLE --}}
                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Matricule
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Nom complet
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Email
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Filière
                            </th>

                        </tr>

                    </thead>

                    {{-- BODY --}}
                    <tbody class="divide-y divide-gray-100">

                        @foreach($etudiants as $etudiant)

                            <tr class="hover:bg-indigo-50/30 transition">

                                {{-- MATRICULE --}}
                                <td class="px-6 py-4">
                                    <span class="font-mono text-sm text-gray-700 bg-gray-50 px-2 py-1 rounded-lg">
                                        {{ $etudiant->matricule }}
                                    </span>
                                </td>

                                {{-- NOM --}}
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-900">
                                            {{ $etudiant->user->name }}
                                        </span>
                                    </div>
                                </td>

                                {{-- EMAIL --}}
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $etudiant->user->email }}
                                </td>

                                {{-- FILIERE --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full
                                                 bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $etudiant->filiere->nom ?? '—' }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        <div class="mt-6">
            {{ $etudiants->links() }}
        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-16 text-center">

            <div class="w-14 h-14 mx-auto bg-gray-50 rounded-2xl flex items-center justify-center mb-4">
                <i class="fas fa-user-graduate text-gray-400 text-xl"></i>
            </div>

            <h3 class="text-lg font-semibold text-gray-800">
                Aucun étudiant
            </h3>

            <p class="text-gray-500 mt-2 text-sm">
                Cette classe ne contient aucun étudiant pour le moment.
            </p>

        </div>

    @endif

</div>

@endsection
