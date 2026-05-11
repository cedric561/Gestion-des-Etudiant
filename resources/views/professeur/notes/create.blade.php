@extends('layouts.professeur')

@section('title', 'Ajouter des Notes - EduGest')

@section('prof-content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Ajouter des Notes</h1>
        <p class="text-gray-600">Sélectionnez un cours et ajoutez les notes aux étudiants</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-8">
        <form method="POST" action="{{ route('professeur.notes.store') }}">
            @csrf

            <div class="mb-8">
                <label class="block text-sm font-medium mb-3">Cours enseigné *</label>
                <select name="cours_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                    <option value="">-- Choisir un cours --</option>
                    @foreach($cours as $cour)
                        <option value="{{ $cour->id }}">
                            {{ $cour->matiere->nom }} - {{ $cour->classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium mb-4">Sélectionner les étudiants et leurs notes</label>

                @foreach($cours as $cour)
                    @if($cour->classe && $cour->classe->etudiants->count() > 0)
                    <div class="mb-10">
                        <h4 class="font-semibold mb-4 text-lg border-b pb-2">
                            {{ $cour->matiere->nom }} • {{ $cour->classe->nom }}
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($cour->classe->etudiants as $etudiant)
                            <div class="border border-gray-200 rounded-xl p-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium">{{ $etudiant->user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $etudiant->matricule }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <input type="hidden" name="etudiant_id[]" value="{{ $etudiant->id }}">
                                        <input type="hidden" name="cours_id[]" value="{{ $cour->id }}">
                                        <input type="number"
                                               name="note[]"
                                               step="0.25"
                                               min="0"
                                               max="20"
                                               class="w-24 border border-gray-300 rounded-xl px-3 py-2 text-center"
                                               placeholder="Note">
                                        <input type="text"
                                               name="type[]"
                                               value="Examen"
                                               class="w-28 border border-gray-300 rounded-xl px-3 py-2 text-sm">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-medium hover:bg-blue-700">
                    Enregistrer toutes les Notes
                </button>
                <a href="{{ route('professeur.dashboard') }}" class="bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-medium">
                    Retour
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
