@extends('layouts.admin')

@section('title', 'Modifier Filière - EduGest')
@section('admin-content')

<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Modifier la Filière</h1>
        <p class="text-gray-600 mt-2">{{ $filiere->nom }}</p>
    </div>

    <div class="bg-white rounded-3xl shadow p-8">
        <form method="POST" action="{{ route('admin.filieres.update', $filiere) }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la Filière *</label>
                    <input type="text" name="nom" value="{{ old('nom', $filiere->nom) }}"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $filiere->description) }}</textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('admin.filieres.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
