@extends('layouts.admin')

@section('title', 'Modifier Étudiant - EduGest')

@section('admin-content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-10">
            Modifier l'Étudiant
        </h2>

        <form method="POST" action="{{ route('admin.etudiants.update', $etudiant) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nom complet -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                    <input type="text" name="name"
                           value="{{ old('name', $etudiant->user->name) }}"
                           required
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email"
                           value="{{ old('email', $etudiant->user->email) }}"
                           required
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                </div>

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>
                    <select name="classe_id"
                            class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                            required>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}"
                                {{ old('classe_id', $etudiant->classe_id) == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }} ({{ $classe->filiere->nom ?? 'Sans filière' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Mot de passe (optionnel) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe (optionnel)</label>
                    <input type="password" name="password"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                           placeholder="Laisser vide pour ne pas changer">
                </div>

            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('admin.etudiants.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
