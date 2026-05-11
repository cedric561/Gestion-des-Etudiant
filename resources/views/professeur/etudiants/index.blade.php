@extends('layouts.professeur')

@section('title', 'Mes Étudiants - EduGest')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Mes Étudiants</h1>
            <p class="text-gray-600">{{ $etudiants->total() ?? 0 }} étudiants dans mes classes</p>
        </div>
        <a href="{{ route('professeur.notes.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Ajouter une Note
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left">Matricule</th>
                    <th class="px-6 py-5 text-left">Nom Complet</th>
                    <th class="px-6 py-5 text-left">Classe</th>
                    <th class="px-6 py-5 text-left">Filière</th>
                    <th class="px-6 py-5 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($etudiants as $etudiant)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-5 font-mono">{{ $etudiant->matricule }}</td>
                    <td class="px-6 py-5 font-medium">{{ $etudiant->user->name }}</td>
                    <td class="px-6 py-5">{{ $etudiant->classe->nom }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $etudiant->filiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-center">
                        <a href="{{ route('professeur.notes.create') }}"
                           class="inline-flex items-center gap-2 bg-blue-100 hover:bg-blue-200 text-blue-700 px-5 py-2 rounded-2xl text-sm font-medium">
                            <i class="fas fa-plus"></i> Note
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-16 text-gray-500">
                        Aucun étudiant dans vos classes pour le moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
