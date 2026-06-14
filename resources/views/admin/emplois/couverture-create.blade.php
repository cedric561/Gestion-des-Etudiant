@extends('layouts.admin')

@section('title', 'Nouvelle Couverture Emploi du Temps')

@section('admin-content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Créer une Couverture d'Emploi du Temps</h1>

    <div class="bg-white rounded-3xl shadow-sm p-8">
        <form method="POST" action="{{ route('admin.emplois.couverture.store') }}">
            @csrf

            <div class="space-y-6">
                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>
                    <select name="classe_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        <option value="">-- Sélectionner une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre de l'emploi du temps *</label>
                    <input type="text" name="titre" required placeholder="Semaine 1 - Janvier 2026"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="4" placeholder="Emploi du temps officiel de la semaine..."
                              class="w-full border border-gray-300 rounded-2xl px-5 py-4"></textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-4 rounded-2xl font-semibold hover:bg-blue-700">
                    Créer la Couverture
                </button>
                <a href="{{ route('admin.emplois.index') }}" class="flex-1 text-center py-4 border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
