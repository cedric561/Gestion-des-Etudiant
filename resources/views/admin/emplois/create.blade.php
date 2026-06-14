@extends('layouts.admin')

@section('title', 'Ajouter un Créneau')

@section('admin-content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Ajouter un Créneau Horaire</h1>
        <p class="text-gray-600">Pour {{ request('classe_id') ? 'cette classe' : 'une classe' }}</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <form method="POST" action="{{ route('admin.emplois.store') }}">
            @csrf
            <input type="hidden" name="emploi_id" value="{{ $emploi?->id ?? '' }}">

            <div class="grid grid-cols-1 gap-6">

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>
                    <select name="classe_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100">
                        <option value="">-- Sélectionner une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Matière -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Matière *</label>
                    <select name="matiere_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100">
                        <option value="">-- Sélectionner une matière --</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                        @endforeach
                    </select>
                </div>



                <!-- Jour -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jour *</label>
                    <select name="jour" required class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100">
                        @foreach($jours as $jour)
                            <option value="{{ $jour }}">{{ $jour }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Heure Début -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure de début *</label>
                        <input type="time" name="heure_debut" required
                               class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100">
                    </div>

                    <!-- Heure Fin -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure de fin *</label>
                        <input type="time" name="heure_fin" required
                               class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold">
                    Enregistrer le Créneau
                </button>
                <a href="{{ route('admin.emplois.show-by-classe', request('classe_id')) }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
