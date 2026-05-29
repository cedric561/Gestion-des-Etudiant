@extends('layouts.admin')

@section('title', 'Créer un Nouveau Cours - MonEcole')

@section('admin-content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Créer un Nouveau Cours</h1>
        <p class="text-gray-600 mt-2">Année académique : <strong>{{ $anneeActive->libelle ?? 'Non définie' }}</strong></p>
    </div>

    <div class="bg-white rounded-3xl shadow p-8">
        <form method="POST" action="{{ route('admin.cours.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Matière -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Matière *</label>
                    <select name="matiere_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        <option value="">-- Sélectionner une matière --</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}">{{ $matiere->nom }} (Coeff: {{ $matiere->coefficient }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Professeur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Professeur *</label>
                    <select name="professeur_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        <option value="">-- Sélectionner un professeur --</option>
                        @foreach($professeurs as $prof)
                            <option value="{{ $prof->id }}">{{ $prof->user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>
                    @if($classes->count() > 0)
                        <select name="classe_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                            <option value="">-- Sélectionner une classe --</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}">
                                    {{ $classe->nom }} ({{ $classe->filiere->nom ?? 'Sans filière' }})
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="bg-yellow-50 border border-yellow-300 text-yellow-700 p-5 rounded-2xl">
                            Aucune classe disponible pour cette année.<br>
                            <a href="{{ route('admin.classes.create') }}" class="underline">Créer une classe d'abord</a>
                        </div>
                    @endif
                </div>

                <!-- Salle -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Salle</label>
                    <select name="salle_id" class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        <option value="">-- Sans salle --</option>
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-10 flex gap-4">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold">
                    Créer le cours
                </button>
                <a href="{{ route('admin.cours.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
