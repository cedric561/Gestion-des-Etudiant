@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Modifier la Classe
    </h2>

    <!-- Formulaire -->
    <form method="POST" action="{{ route('admin.classes.update', $classe) }}">
        @csrf
        @method('PUT')

        <!-- Nom de la classe -->
        <div class="mb-5">
            <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                Nom de la classe
            </label>
            <input type="text" name="nom" id="nom"
                   value="{{ old('nom', $classe->nom) }}"
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('nom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Niveau -->
        <div class="mb-5">
            <label for="niveau" class="block text-sm font-medium text-gray-700 mb-2">
                Niveau
            </label>
            <input type="text" name="niveau" id="niveau"
                   value="{{ old('niveau', $classe->niveau) }}"
                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('niveau')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Filière -->
        <div class="mb-5">
            <label for="filiere_id" class="block text-sm font-medium text-gray-700 mb-2">
                Filière
            </label>
            <select name="filiere_id" id="filiere_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">-- Sélectionner une filière --</option>
                @foreach($filieres as $filiere)
                    <option value="{{ $filiere->id }}"
                        {{ old('filiere_id', $classe->filiere_id) == $filiere->id ? 'selected' : '' }}>
                        {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>
            @error('filiere_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Année académique -->
        <div class="mb-5">
            <label for="annee_academique_id" class="block text-sm font-medium text-gray-700 mb-2">
                Année académique
            </label>
            <select name="annee_academique_id" id="annee_academique_id"
                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">-- Sélectionner une année --</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee->id }}"
                        {{ old('annee_academique_id', $classe->annee_academique_id) == $annee->id ? 'selected' : '' }}>
                        {{ $annee->nom }}
                    </option>
                @endforeach
            </select>
            @error('annee_academique_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Boutons -->
        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('admin.classes.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Annuler
            </a>
            <button type="submit"
                    class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
