@extends('layouts.admin')

@section('title', 'Nouvelle Classe')

@section('admin-content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl shadow p-8">
        <h2 class="text-2xl font-bold mb-8">Créer une Nouvelle Classe</h2>

        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">

                <!-- Nom de la Classe -->
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Nom de la Classe <span class="text-red-500">*</span></label>
                    <input type="text" name="nom"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3"
                           placeholder="ex: 1A IDA" required>
                </div>

                <!-- Niveau (Select) -->
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium mb-2">Niveau <span class="text-red-500">*</span></label>
                    <select name="niveau" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner le niveau --</option>
                        <option value="BTS 1">BTS 1</option>
                        <option value="BTS 2">BTS 2</option>
                        <option value="Licence 1">Licence 1</option>
                        <option value="Licence 2">Licence 2</option>
                        <option value="Licence 3">Licence 3</option>
                        <option value="Master 1">Master 1</option>
                        <option value="Master 2">Master 2</option>
                        <option value="Doctorat">Doctorat</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>

                <!-- Filière -->
                <div class="col-span-2">
                    <label class="block text-sm font-medium mb-2">Filière <span class="text-red-500">*</span></label>
                    <select name="filiere_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner une filière --</option>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-medium hover:bg-blue-700">
                    Enregistrer la Classe
                </button>
                <a href="{{ route('admin.classes.index') }}"
                   class="bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-medium hover:bg-gray-300">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
