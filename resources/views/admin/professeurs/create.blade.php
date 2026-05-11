@extends('layouts.admin')

@section('title', 'Nouveau Professeur')

@section('admin-content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Ajouter un Nouveau Professeur</h2>

        <form method="POST" action="{{ route('admin.professeurs.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Nom complet *</label>
                    <input type="text" name="name" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Email *</label>
                    <input type="email" name="email" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Spécialité *</label>
                    <input type="text" name="specialite" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Téléphone</label>
                    <input type="text" name="telephone" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-2">Adresse</label>
                    <textarea name="adresse" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Mot de passe *</label>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded-xl px-4 py-3" required minlength="8">
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer le Professeur
                </button>
                <a href="{{ route('admin.professeurs.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
