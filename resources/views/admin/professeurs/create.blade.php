@extends('layouts.admin')

@section('title', 'Nouveau Professeur')

@section('admin-content')

<div class="max-w-5xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">
            Ajouter un Nouveau Professeur
        </h1>

        <p class="text-gray-600 mt-2">
            Remplissez les informations du professeur
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white border border-gray-100 shadow-sm rounded-3xl p-8 lg:p-10">

        <form method="POST" action="{{ route('admin.professeurs.store') }}">
            @csrf

            <!-- GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- NOM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet *
                    </label>

                    <input type="text"
                           name="name"
                           required
                           placeholder="Ex: Jean Dupont"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:outline-none focus:ring-4 focus:ring-blue-100
                                  focus:border-blue-500 transition">
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email *
                    </label>

                    <input type="email"
                           name="email"
                           required
                           placeholder="professeur@email.com"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:outline-none focus:ring-4 focus:ring-blue-100
                                  focus:border-blue-500 transition">
                </div>

                <!-- SPECIALITE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Spécialité *
                    </label>

                    <input type="text"
                           name="specialite"
                           required
                           placeholder="Ex: Informatique, Mathématiques..."
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:outline-none focus:ring-4 focus:ring-blue-100
                                  focus:border-blue-500 transition">
                </div>

                <!-- TELEPHONE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Téléphone
                    </label>

                    <input type="text"
                           name="telephone"
                           placeholder="+225 01 02 03 04 05"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:outline-none focus:ring-4 focus:ring-blue-100
                                  focus:border-blue-500 transition">
                </div>

                <!-- ADRESSE -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse
                    </label>

                    <textarea name="adresse"
                              rows="4"
                              placeholder="Adresse complète..."
                              class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                     focus:outline-none focus:ring-4 focus:ring-blue-100
                                     focus:border-blue-500 transition"></textarea>
                </div>

                <!-- PASSWORD -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe *
                    </label>

                    <input type="password"
                           name="password"
                           required
                           minlength="8"
                           placeholder="••••••••"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:outline-none focus:ring-4 focus:ring-blue-100
                                  focus:border-blue-500 transition">
                </div>

            </div>

            <!-- ACTIONS -->
            <div class="mt-10 flex flex-col sm:flex-row gap-4">

                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white
                               py-4 rounded-2xl font-semibold transition">

                    Enregistrer le Professeur

                </button>

                <a href="{{ route('admin.professeurs.index') }}"
                   class="flex-1 text-center border border-gray-200 hover:bg-gray-50
                          py-4 rounded-2xl font-medium transition">

                    Annuler

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
