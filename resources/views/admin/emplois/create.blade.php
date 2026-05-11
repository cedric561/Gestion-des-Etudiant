@extends('layouts.admin')

@section('title', 'Ajouter un Horaire')

@section('admin-content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Ajouter un Créneau Horaire</h2>

        <form method="POST" action="{{ route('admin.emplois.store') }}">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Cours *</label>
                <select name="cours_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                    <option value="">-- Sélectionner un cours --</option>
                    @foreach($cours as $c)
                        <option value="{{ $c->id }}">
                            {{ $c->matiere->nom }} - {{ $c->classe->nom }} ({{ $c->professeur->user->name ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Jour *</label>
                    <select name="jour" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Jour --</option>
                        <option value="Lundi">Lundi</option>
                        <option value="Mardi">Mardi</option>
                        <option value="Mercredi">Mercredi</option>
                        <option value="Jeudi">Jeudi</option>
                        <option value="Vendredi">Vendredi</option>
                        <option value="Samedi">Samedi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Heure de début *</label>
                    <input type="time" name="heure_debut" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Heure de fin *</label>
                    <input type="time" name="heure_fin" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer l'Horaire
                </button>
                <a href="{{ route('admin.emplois.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
