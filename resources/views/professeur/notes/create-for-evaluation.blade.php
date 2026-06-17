@extends('layouts.professeur')

@section('title', 'Saisie des Notes - ' . $evaluation->titre)

@section('prof-content')

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">{{ $evaluation->titre }}</h1>
        <p class="text-gray-600">
            {{ $evaluation->cours->matiere->nom ?? 'Matière' }} •
            {{ $evaluation->cours->classe->nom ?? 'Classe' }}
        </p>
    </div>

    <form method="POST" action="{{ route('professeur.notes.store-for-evaluation', $evaluation) }}">
        @csrf

        @if($etudiants->isEmpty())
            <div class="bg-yellow-50 border border-yellow-200 rounded-3xl p-12 text-center">
                <p class="text-yellow-700">Aucun étudiant trouvé dans cette classe.</p>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">Étudiant</th>
                            <th class="px-6 py-4 text-center font-semibold">Note /20</th>
                            <th class="px-6 py-4 text-left font-semibold">Commentaire</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($etudiants as $etudiant)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-5 font-medium">
                                {{ $etudiant->user->name ?? 'Étudiant sans nom' }}
                            </td>
                            <td class="px-6 py-5 text-center">
                                <input type="number"
                                       name="notes[{{ $etudiant->id }}]"
                                       value="{{ $notesExistantes[$etudiant->id] ?? '' }}"
                                       step="0.25" min="0" max="20"
                                       class="w-28 text-center border border-gray-300 rounded-xl py-3 focus:ring-2 focus:ring-blue-500">
                            </td>
                            <td class="px-6 py-5">
                                <input type="text"
                                       name="commentaires[{{ $etudiant->id }}]"
                                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                                       placeholder="Commentaire optionnel...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-10 flex gap-4">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition">
                    Enregistrer toutes les notes
                </button>
                <a href="{{ route('professeur.evaluations.index') }}"
                   class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-medium transition">
                    Annuler
                </a>
            </div>
        @endif
    </form>
</div>

@endsection
