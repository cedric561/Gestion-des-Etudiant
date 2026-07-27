@extends('layouts.admin')

@section('title', 'Modifier le Créneau')

@section('admin-content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Modifier le Créneau</h1>
        <p class="text-gray-600 mt-1">{{ $creneau->emploiDuTemps->titre ?? 'Emploi du temps' }}</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <form method="POST" action="{{ route('admin.creneaux.update', $creneau) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">

                <!-- Matière -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Matière *</label>
                    <select name="matiere_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ old('matiere_id', $creneau->matiere_id) == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Professeur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Professeur *</label>
                    <select name="professeur_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        @foreach($professeurs as $prof)
                            <option value="{{ $prof->id }}" {{ old('professeur_id', $creneau->professeur_id) == $prof->id ? 'selected' : '' }}>
                                {{ $prof->user->name }} @if($prof->specialite)({{ $prof->specialite }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Jour -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jour *</label>
                    <select name="jour" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        @foreach($jours as $jour)
                            <option value="{{ $jour }}" {{ old('jour', $creneau->jour) == $jour ? 'selected' : '' }}>
                                {{ $jour }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Heures -->
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure de début *</label>
                        <input type="time" name="heure_debut" required value="{{ old('heure_debut', $creneau->heure_debut) }}"
                               class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure de fin *</label>
                        <input type="time" name="heure_fin" required value="{{ old('heure_fin', $creneau->heure_fin) }}"
                               class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                    </div>
                </div>

                <!-- Salle -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Salle *</label>
                    <select name="salle_id" required class="w-full border border-gray-300 rounded-2xl px-5 py-4">
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}" {{ old('salle_id', $creneau->salle_id) == $salle->id ? 'selected' : '' }}>
                                {{ $salle->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('admin.emplois.timetable', $creneau->emploi_du_temps_id) }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
