@extends('layouts.admin')

@section('title', 'Modifier le Cours - EduGest')

@section('admin-content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-10">
            Modifier le Cours
        </h2>

        <!-- Utilisation de url() comme dans l'étudiant qui marche -->
        <form method="POST" action="{{ route('admin.cours.update', $cour) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Matière -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Matière *</label>
                    <select name="matiere_id"
                            class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                            required>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}"
                                {{ $cour->matiere_id == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Professeur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Professeur *</label>
                    <select name="professeur_id"
                            class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                            required>
                        @foreach($professeurs as $prof)
                            <option value="{{ $prof->id }}"
                                {{ $cour->professeur_id == $prof->id ? 'selected' : '' }}>
                                {{ $prof->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Classe *</label>
                    <select name="classe_id"
                            class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                            required>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}"
                                {{ $cour->classe_id == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Salle -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Salle</label>
                    <select name="salle_id"
                            class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition">
                        <option value="">Sans salle</option>
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}"
                                {{ $cour->salle_id == $salle->id ? 'selected' : '' }}>
                                {{ $salle->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="flex gap-4 mt-10">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-medium transition">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('admin.cours.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
