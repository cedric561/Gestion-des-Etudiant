@extends('layouts.professeur')

@section('title', "Notes - $classe->nom")

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">

        <div>

            <div class="flex items-center gap-3 mb-2">

                <div class="w-11 h-11 rounded-2xl
                            bg-gradient-to-br from-blue-600 to-indigo-600
                            flex items-center justify-center
                            shadow-lg">

                    <i class="bi bi-journal-check text-white text-lg"></i>

                </div>

                <div>

                    <h1 class="text-2xl font-bold text-gray-800 tracking-tight">
                        Notes de {{ $classe->nom }}
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $classe->filiere->nom ?? '—' }}
                    </p>

                </div>

            </div>

        </div>

        <a href="{{ route('professeur.notes.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700
                  text-white text-sm font-medium px-5 py-3 rounded-2xl
                  shadow-sm hover:shadow-md transition duration-200">

            <i class="bi bi-plus-lg text-sm"></i>

            Ajouter une note

        </a>

    </div>

    {{-- SEMESTRE 1 --}}
    <div class="mb-10">

        <div class="flex items-center gap-3 mb-4">

            <span class="w-3 h-3 rounded-full bg-blue-500"></span>

            <h2 class="text-lg font-semibold text-gray-800">
                Semestre 1
            </h2>

        </div>

        @if($notesSem1->count() > 0)

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full">

                        {{-- HEADER --}}
                        <thead class="bg-gray-50 border-b border-gray-100">

                            <tr>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                    Date
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                    Étudiant
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                    Matière
                                </th>

                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                    Type
                                </th>

                                <th class="px-5 py-4 text-center text-xs font-semibold uppercase text-gray-500">
                                    Note
                                </th>

                                <th class="px-5 py-4 text-center text-xs font-semibold uppercase text-gray-500">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        {{-- BODY --}}
                        <tbody class="divide-y divide-gray-100">

                            @foreach($notesSem1 as $note)

                                <tr class="hover:bg-blue-50/30 transition duration-200">

                                    {{-- DATE --}}
                                    <td class="px-5 py-4 text-sm text-gray-500">
                                        {{ $note->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    {{-- ETUDIANT --}}
                                    <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                        {{ $note->etudiant->user->name ?? '—' }}
                                    </td>

                                    {{-- MATIERE --}}
                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $note->cours->matiere->nom ?? '—' }}
                                    </td>

                                    {{-- TYPE --}}
                                    <td class="px-5 py-4 text-sm text-gray-600">
                                        {{ $note->type }}
                                    </td>

                                    {{-- NOTE --}}
                                    <td class="px-5 py-4 text-center">

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                                            {{ $note->note >= 10
                                                ? 'bg-green-50 text-green-600'
                                                : 'bg-red-50 text-red-600' }}">

                                            {{ number_format($note->note, 2) }}/20

                                        </span>

                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center justify-center gap-2">

                                            {{-- MODIFIER --}}
                                            <a href="{{ route('professeur.notes.edit', $note) }}"
                                               class="w-10 h-10 rounded-xl bg-blue-50 hover:bg-blue-100
                                                      text-blue-600 flex items-center justify-center
                                                      transition duration-200">

                                                <i class="bi bi-pencil-square text-lg"></i>

                                            </a>

                                            {{-- SUPPRIMER --}}
                                            <form action="{{ route('professeur.notes.destroy', $note) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Supprimer cette note ?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="w-10 h-10 rounded-xl bg-red-50 hover:bg-red-100
                                                               text-red-600 flex items-center justify-center
                                                               transition duration-200">

                                                    <i class="bi bi-trash3 text-lg"></i>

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

        @else

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-12 text-center">

                <div class="text-gray-400 text-sm">
                    Aucune note enregistrée pour ce semestre.
                </div>

            </div>

        @endif

    </div>

    {{-- SEMESTRE 2 --}}
<div>

    <div class="flex items-center gap-3 mb-4">

        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>

        <h2 class="text-lg font-semibold text-gray-800">
            Semestre 2
        </h2>

    </div>

    @if($notesSem2->count() > 0)

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    {{-- HEADER --}}
                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Date
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Étudiant
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Matière
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                                Type
                            </th>

                            <th class="px-5 py-4 text-center text-xs font-semibold uppercase text-gray-500">
                                Note
                            </th>

                            <th class="px-5 py-4 text-center text-xs font-semibold uppercase text-gray-500">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    {{-- BODY --}}
                    <tbody class="divide-y divide-gray-100">

                        @foreach($notesSem2 as $note)

                            <tr class="hover:bg-emerald-50/30 transition duration-200">

                                {{-- DATE --}}
                                <td class="px-5 py-4 text-sm text-gray-500">
                                    {{ $note->created_at->format('d/m/Y H:i') }}
                                </td>

                                {{-- ETUDIANT --}}
                                <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                    {{ $note->etudiant->user->name ?? '—' }}
                                </td>

                                {{-- MATIERE --}}
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ $note->cours->matiere->nom ?? '—' }}
                                </td>

                                {{-- TYPE --}}
                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $note->type }}
                                </td>

                                {{-- NOTE --}}
                                <td class="px-5 py-4 text-center">

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                                        {{ $note->note >= 10
                                            ? 'bg-green-50 text-green-600'
                                            : 'bg-red-50 text-red-600' }}">

                                        {{ number_format($note->note, 2) }}/20

                                    </span>

                                </td>

                                {{-- ACTIONS --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        {{-- MODIFIER --}}
                                        <a href="{{ route('professeur.notes.edit', $note) }}"
                                           class="w-10 h-10 rounded-xl bg-blue-50 hover:bg-blue-100
                                                  text-blue-600 flex items-center justify-center
                                                  transition duration-200">

                                            <i class="bi bi-pencil-square text-lg"></i>

                                        </a>

                                        {{-- SUPPRIMER --}}
                                        <form action="{{ route('professeur.notes.destroy', $note) }}"
                                              method="POST"
                                              onsubmit="return confirm('Supprimer cette note ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-10 h-10 rounded-xl bg-red-50 hover:bg-red-100
                                                           text-red-600 flex items-center justify-center
                                                           transition duration-200">

                                                <i class="bi bi-trash3 text-lg"></i>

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

    @else

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-12 text-center">

            <div class="text-gray-400 text-sm">
                Aucune note enregistrée pour ce semestre.
            </div>

        </div>

    @endif

</div>

</div>

@endsection
