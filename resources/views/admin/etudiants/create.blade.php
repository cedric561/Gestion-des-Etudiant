@extends('layouts.admin')

@section('title', 'Nouvel Étudiant')

@section('admin-content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Ajouter un Nouvel Étudiant</h2>

        <form method="POST" action="{{ route('admin.etudiants.store') }}">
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
                    <label class="block text-sm font-medium mb-2">Matricule *</label>
                    <input type="text" name="matricule" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Date de naissance</label>
                    <input type="date" name="date_naissance" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Téléphone</label>
                    <input type="text" name="telephone" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Mot de passe</label>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-2">Adresse</label>
                    <textarea name="adresse" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-3"></textarea>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-2">Classe *</label>
                    <select name="classe_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">
                                {{ $classe->nom }} ({{ $classe->filiere->nom ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer l'Étudiant
                </button>
                <a href="{{ route('admin.etudiants.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
