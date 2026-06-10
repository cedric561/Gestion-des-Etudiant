@extends('layouts.admin')

@section('title', 'Gestion des Salles - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Gestion des Salles
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Gérez les salles de classe et leurs capacités
            </p>

        </div>
        <a style="margin-right:-500px;" href="{{ route('admin.salles.importForm') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-2 py-2 rounded-xl flex items-center gap-4">
                    <i class="fas fa-file-import"></i> Importer CSV
                </a>
        {{-- ACTION --}}
        <a href="{{ route('admin.salles.create') }}"
           class="py-3 px-2 bg-blue-600 hover:bg-blue-700
                  text-white rounded-xl flex items-center
                  gap-4 text-sm font-medium
                  shadow-sm transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvelle Salle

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
                            Salle
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Capacité
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($salles as $salle)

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

                                        <i class="fas fa-door-open text-sm"></i>

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $salle->nom }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Salle de classe
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- CAPACITE --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center px-3 py-1
                                             rounded-full bg-blue-50
                                             text-blue-700 text-xs font-medium">

                                    {{ $salle->capacite }} places

                                </span>

                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.salles.edit', $salle) }}"
                                       class="w-9 h-9 rounded-lg border border-gray-200
                                              flex items-center justify-center
                                              text-amber-600 hover:bg-amber-50 transition">

                                        <i class="fas fa-edit text-sm"></i>

                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.salles.destroy', $salle) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Supprimer cette salle ?')"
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

                                        <i class="fas fa-door-closed text-2xl text-blue-500"></i>

                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-700 mb-2">
                                        Aucune salle trouvée
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Aucune salle n’a encore été enregistrée.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
    <div class="mt-6">
        {{ $salles->links() }}
    </div>

</div>
@endsection
