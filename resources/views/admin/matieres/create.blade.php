@extends('layouts.admin')

@section('title', 'Nouvelle Matière')

@section('admin-content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Créer une Nouvelle Matière</h2>

        <form method="POST" action="{{ route('admin.matieres.store') }}">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Nom de la Matière <span class="text-red-500">*</span></label>
                <input type="text"
                       name="nom"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Ex: Mathématiques, Programmation Web..."
                       required>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium mb-2">Coefficient <span class="text-red-500">*</span></label>
                <input type="number"
                       name="coefficient"
                       value="1"
                       min="1"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
                <small class="text-gray-500">Coefficient utilisé pour le calcul des moyennes</small>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium hover:bg-blue-700 transition">
                    Enregistrer la Matière
                </button>
                <a href="{{ route('admin.matieres.index') }}"
                   class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium hover:bg-gray-300 transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
