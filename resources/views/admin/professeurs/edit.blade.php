@extends('layouts.admin')

@section('title', 'Modifier Professeur - EduGest')

@section('admin-content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-10">
            Modifier le Professeur
        </h2>

        <form method="POST" action="{{ route('admin.professeurs.update', $professeur) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nom complet -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                    <input type="text" name="name"
                           value="{{ old('name', $professeur->user->name) }}"
                           required
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email"
                           value="{{ old('email', $professeur->user->email) }}"
                           required
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                </div>

                <!-- Spécialité -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Spécialité *</label>
                    <input type="text" name="specialite"
                           value="{{ old('specialite', $professeur->specialite) }}"
                           required
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="text" name="telephone"
                           value="{{ old('telephone', $professeur->telephone) }}"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                </div>

                <!-- Adresse -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                    <textarea name="adresse" rows="3"
                              class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                     focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                        {{ old('adresse', $professeur->adresse) }}
                    </textarea>
                </div>

            </div>

            <!-- Boutons -->
            <div class="mt-10 flex gap-4">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('admin.professeurs.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
