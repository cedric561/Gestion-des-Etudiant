@extends('layouts.admin')

@section('title', 'Nouveau Cours')

@section('admin-content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Créer un Nouveau Cours</h2>

        <form method="POST" action="{{ route('admin.cours.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <!-- Matière -->
                <div>
                    <label class="block text-sm font-medium mb-2">Matière *</label>
                    <select name="matiere_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner une matière --</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}">{{ $matiere->nom }} (Coeff: {{ $matiere->coefficient }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Professeur -->
                <div>
                    <label class="block text-sm font-medium mb-2">Professeur *</label>
                    <select name="professeur_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner un professeur --</option>
                        @foreach($professeurs as $prof)
                            <option value="{{ $prof->id }}">{{ $prof->user->name }} - {{ $prof->specialite ?? '' }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium mb-2">Classe *</label>
                    <select name="classe_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">{{ $classe->nom }} ({{ $classe->filiere->nom ?? '' }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Salle -->
                <div>
                    <label class="block text-sm font-medium mb-2">Salle *</label>
                    <select name="salle_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">-- Sélectionner une salle --</option>
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}">{{ $salle->nom }} ({{ $salle->capacite }} places)</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-medium">
                    Enregistrer le Cours
                </button>
                <a href="{{ route('admin.cours.index') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl font-medium">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
