@extends('layouts.admin')

@section('title', 'Nouvelle Classe')

@section('admin-content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Créer une Nouvelle Classe</h2>

        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Nom de la Classe *</label>
                    <input type="text" name="nom" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Niveau *</label>
                    <input type="text" name="niveau" class="w-full border border-gray-300 rounded-xl px-4 py-3"
                           placeholder="ex: BTS 1, Licence 2" required>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-2">Filière *</label>
                    <select name="filiere_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner une filière --</option>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer la Classe
                </button>
                <a href="{{ route('admin.classes.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
