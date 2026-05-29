@extends('layouts.admin')

@section('title', 'Filières - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Gestion des Filières
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Organisez les filières de votre établissement
            </p>
        </div>

        <a href="{{ route('admin.filieres.create') }}"
           class="h-11 px-5 bg-blue-600 hover:bg-blue-700
                  text-white rounded-xl flex items-center
                  justify-center gap-2 text-sm font-medium
                  shadow-sm transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvelle Filière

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
    @if($filieres->count() > 0)

        <div class="bg-white border border-gray-100
                    rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Filière
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Description
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($filieres as $filiere)

                            <tr class="hover:bg-blue-50/20 transition">

                                {{-- NOM --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-10 h-10 rounded-full bg-blue-100
                                                    flex items-center justify-center
                                                    text-blue-600">

                                            <i class="fas fa-layer-group text-sm"></i>

                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">
                                                {{ $filiere->nom }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                Filière
                                            </p>
                                        </div>

                                    </div>

                                </td>

                                {{-- DESCRIPTION --}}
                                <td class="px-5 py-4 text-sm text-gray-600">

                                    @if($filiere->description)
                                        {{ $filiere->description }}
                                    @else
                                        <span class="text-gray-400 italic">
                                            Aucune description
                                        </span>
                                    @endif

                                </td>

                                {{-- ACTIONS (VISIBLES TOUJOURS) --}}
                                <td class="px-5 py-4">

                                    <div class="flex justify-end items-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.filieres.edit', $filiere) }}"
                                           class="w-9 h-9 rounded-lg border border-gray-200
                                                  flex items-center justify-center
                                                  text-amber-600 hover:bg-amber-50 transition"
                                           title="Modifier">

                                            <i class="fas fa-edit text-sm"></i>

                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.filieres.destroy', $filiere) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Supprimer cette filière ?')"
                                                    class="w-9 h-9 rounded-lg border border-gray-200
                                                           flex items-center justify-center
                                                           text-red-600 hover:bg-red-50 transition"
                                                    title="Supprimer">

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

    @else

        {{-- EMPTY STATE --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm py-16">

            <div class="flex flex-col items-center justify-center text-center">

                <div class="w-16 h-16 rounded-full bg-blue-50
                            flex items-center justify-center mb-4">

                    <i class="fas fa-layer-group text-2xl text-blue-500"></i>

                </div>

                <h3 class="text-lg font-semibold text-gray-700 mb-2">
                    Aucune filière enregistrée
                </h3>

                <p class="text-sm text-gray-500 max-w-md">
                    Commencez par créer une filière pour organiser vos formations.
                </p>

                <a href="{{ route('admin.filieres.create') }}"
                   class="mt-5 inline-flex items-center gap-2 px-5 py-3
                          bg-blue-600 hover:bg-blue-700 text-white
                          rounded-xl text-sm font-medium transition">

                    <i class="fas fa-plus text-xs"></i>
                    Créer une filière

                </a>

            </div>

        </div>

    @endif

</div>
@endsection
