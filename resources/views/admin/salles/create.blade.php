@extends('layouts.admin')

@section('title', 'Nouvelle Salle')

@section('admin-content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Créer une Nouvelle Salle</h2>
        
        <form method="POST" action="{{ route('admin.salles.store') }}">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Nom de la Salle *</label>
                <input type="text" name="nom" placeholder="ex: Salle A-101, Amphi B" 
                       class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium mb-2">Capacité (nombre de places) *</label>
                <input type="number" name="capacite" min="1" 
                       class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer la Salle
                </button>
                <a href="{{ route('admin.salles.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection