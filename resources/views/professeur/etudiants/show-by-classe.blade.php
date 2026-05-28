@extends('layouts.professeur')

@section('title', "Étudiants -  $classe->nom  - MonEcole")

@section('prof-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Étudiants de {{ $classe->nom }}</h1>
            <p class="text-gray-600">{{ $classe->filiere->nom ?? 'Filière non définie' }}</p>
        </div>
        <a href="{{ route('professeur.etudiants.index') }}"
           class="text-blue-600 hover:underline flex items-center gap-2">
            ← Retour à mes classes
        </a>
    </div>

    @if($etudiants->count() > 0)
        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left">Matricule</th>
                        <th class="px-6 py-4 text-left">Nom Complet</th>
                        <th class="px-6 py-4 text-left">Email</th>
                        <th class="px-6 py-4 text-left">Filière</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($etudiants as $etudiant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-mono">{{ $etudiant->matricule }}</td>
                        <td class="px-6 py-5 font-medium">{{ $etudiant->user->name }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $etudiant->user->email }}</td>
                        <td class="px-6 py-5">{{ $etudiant->filiere->nom ?? '—' }}</td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('professeur.notes.create') }}"
                               class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2 rounded-2xl text-sm hover:bg-blue-700">
                                <i class="fas fa-plus"></i>
                                Ajouter Note
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $etudiants->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl shadow p-16 text-center">
            <p class="text-gray-500 text-lg">Aucun étudiant inscrit dans cette classe.</p>
        </div>
    @endif
</div>
@endsection
