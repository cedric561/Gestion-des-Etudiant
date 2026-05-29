@extends('layouts.admin')

@section('title', "Notes - $classe->nom - MonEcole")

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">

        <div>

            <h1 class="text-2xl font-bold text-gray-800">
                Notes de {{ $classe->nom }}
            </h1>

            <div class="flex flex-wrap items-center gap-2 mt-2">

                <span class="inline-flex items-center px-3 py-1 rounded-full
                             bg-blue-50 text-blue-700 text-sm font-medium">

                    {{ $classe->filiere->nom ?? 'Filière non définie' }}

                </span>

            </div>

        </div>

        {{-- RETOUR --}}
        <a href="{{ route('admin.notes.index') }}"
           class="h-11 px-4 border border-blue-400 rounded-xl
                  flex items-center justify-center gap-2
                  text-gray-900 hover:bg-gray-50 transition w-fit">

            <i class="fas fa-arrow-left text-sm"></i>

            Retour aux classes

        </a>

    </div>

    {{-- SEMESTRE 1 --}}
    <div class="mb-8">

        <div class="flex items-center gap-3 mb-4">

            <div class="w-10 h-10 rounded-xl bg-emerald-50
                        flex items-center justify-center">

                <i class="fas fa-graduation-cap text-emerald-600"></i>

            </div>

            <div>

                <h2 class="text-lg font-semibold text-gray-800">
                    Semestre 1
                </h2>

                <p class="text-sm text-gray-500">
                    Résultats et évaluations du premier semestre
                </p>

            </div>

        </div>

        @include('admin.notes.partials.table', ['notes' => $notesSem1])

    </div>

    {{-- SEMESTRE 2 --}}
    <div>

        <div class="flex items-center gap-3 mb-4">

            <div class="w-10 h-10 rounded-xl bg-amber-50
                        flex items-center justify-center">

                <i class="fas fa-book-open text-amber-600"></i>

            </div>

            <div>

                <h2 class="text-lg font-semibold text-gray-800">
                    Semestre 2
                </h2>

                <p class="text-sm text-gray-500">
                    Résultats et évaluations du deuxième semestre
                </p>

            </div>

        </div>

        @include('admin.notes.partials.table', ['notes' => $notesSem2])

    </div>

</div>
@endsection
