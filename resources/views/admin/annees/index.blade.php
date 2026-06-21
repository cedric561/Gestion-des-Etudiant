@extends('layouts.admin')

@section('title', 'Années Académiques - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Années Académiques
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Gérez les périodes scolaires de votre établissement
            </p>
        </div>

        {{-- ACTION --}}
        <button onclick="document.getElementById('createModal').classList.remove('hidden')"
                class="h-11 px-5 bg-blue-600 hover:bg-blue-700
                       text-white rounded-xl flex items-center gap-2
                       text-sm font-medium shadow-sm transition">

            <i class="fas fa-plus text-xs"></i>
            Nouvelle Année

        </button>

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
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-100">

                    <tr>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                            N°
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                            Année
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase text-gray-500">
                            Statut
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-semibold uppercase text-gray-500">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($annees as $annee)

                        <tr class="hover:bg-blue-50/30 transition">

                            {{-- INDEX --}}
                            <td class="px-5 py-4 text-sm text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            {{-- LIBELLE --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-blue-100
                                                flex items-center justify-center text-blue-600">

                                        <i class="fas fa-calendar-alt text-sm"></i>

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $annee->libelle }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            Année académique
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4">

                                @if($annee->active)

                                    <span class="inline-flex items-center px-3 py-1
                                                 rounded-full bg-green-50
                                                 text-green-700 text-xs font-medium">

                                        ● Active

                                    </span>

                                @else

                                    <span class="inline-flex items-center px-3 py-1
                                                 rounded-full bg-gray-100
                                                 text-gray-600 text-xs">

                                        ● Inactive

                                    </span>

                                @endif

                            </td>

                            {{-- ACTIONS (VISIBLES) --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    @if(!$annee->active)

                                        <form action="{{ route('admin.annee.active') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="annee_id" value="{{ $annee->id }}">

                                            <button type="submit"
                                                    class="h-9 px-3 text-xs font-medium
                                                           bg-green-50 text-green-700
                                                           rounded-lg hover:bg-green-100 transition">

                                                Activer

                                            </button>

                                        </form>

                                    @else

                                        <span class="text-xs text-gray-400">
                                            Année en cours
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="py-16 text-center">

                                <div class="flex flex-col items-center text-gray-400">

                                    <div class="w-16 h-16 rounded-full bg-blue-50
                                                flex items-center justify-center mb-4">

                                        <i class="fas fa-calendar text-2xl text-blue-500"></i>

                                    </div>

                                    <p class="text-sm text-gray-500">
                                        Aucune année académique enregistrée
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

{{-- MODAL --}}
<div id="createModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md mx-4 rounded-2xl shadow-xl">

        <div class="p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-4">
                Nouvelle Année Académique
            </h2>

            <form method="POST" action="{{ route('admin.annees.store') }}">
                @csrf

                <div class="mb-4">

                    <label class="text-sm text-gray-600 mb-2 block">
                        Libellé
                    </label>

                    <input type="text"
                           name="libelle"
                           placeholder="2026-2027"
                           class="w-full h-11 px-4 border border-gray-200
                                  rounded-xl focus:ring-4 focus:ring-blue-100
                                  outline-none">

                </div>

                <div class="flex gap-3">

                    <button type="button"
                            onclick="document.getElementById('createModal').classList.add('hidden')"
                            class="flex-1 h-11 border border-gray-200
                                   rounded-xl text-sm">

                        Annuler

                    </button>

                    <button type="submit"
                            class="flex-1 h-11 bg-blue-600 text-white
                                   rounded-xl text-sm font-medium
                                   hover:bg-blue-700">

                        Créer

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
