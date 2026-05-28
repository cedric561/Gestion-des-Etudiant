@extends('layouts.admin')

@section('title', 'Nouvelle Filière')

@section('admin-content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">
            Créer une Nouvelle Filière
        </h1>

        <p class="text-gray-600 mt-2">
            Ajoutez une filière pour organiser vos formations
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white border border-gray-100 shadow-sm rounded-3xl p-8">

        <form method="POST" action="{{ route('admin.filieres.store') }}">
            @csrf

            <!-- NOM -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la Filière *
                </label>

                <input type="text"
                       name="nom"
                       required
                       placeholder="Ex: Informatique, Gestion..."
                       class="w-full border border-gray-200 rounded-2xl px-5 py-4
                              focus:outline-none focus:ring-4 focus:ring-blue-100
                              focus:border-blue-500 transition">
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          placeholder="Décrivez la filière..."
                          class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                 focus:outline-none focus:ring-4 focus:ring-blue-100
                                 focus:border-blue-500 transition resize-none"></textarea>
            </div>

            <!-- ACTIONS -->
            <div class="flex flex-col sm:flex-row gap-4">

                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white
                               py-4 rounded-2xl font-semibold transition">

                    Enregistrer la Filière

                </button>

                <a href="{{ route('admin.filieres.index') }}"
                   class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                          py-4 rounded-2xl font-medium transition">

                    Annuler

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
