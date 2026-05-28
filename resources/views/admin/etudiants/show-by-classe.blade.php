@extends('layouts.admin')

@section('title', "Étudiants -  $classe->nom  - EduGest")

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Étudiants de {{ $classe->nom }}</h1>
            <p class="text-gray-600">{{ $classe->filiere->nom ?? 'Filière non définie' }} • Année {{ $classe->anneeAcademique->libelle ?? '' }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.etudiants.classes-by-annee', $classe->annee_academique_id) }}"
               class="text-blue-600 hover:underline flex items-center gap-2">
                ← Retour aux classes
            </a>
            <a href="{{ route('admin.etudiants.create') }}"
               class="bg-blue-600 text-white px-5 py-3 rounded-2xl flex items-center gap-2 hover:bg-blue-700">
                <i class="fas fa-plus"></i> Nouvel Étudiant
            </a>
        </div>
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
                        <td class="px-6 py-5 font-mono font-medium">{{ $etudiant->matricule }}</td>
                        <td class="px-6 py-5 font-medium">{{ $etudiant->user->name }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $etudiant->user->email }}</td>
                        <td class="px-6 py-5">{{ $etudiant->filiere->nom ?? '—' }}</td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('admin.etudiants.edit', $etudiant) }}" class="text-amber-600 hover:text-amber-700 px-3">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.etudiants.destroy', $etudiant) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Supprimer cet étudiant ?')"
                                        class="text-red-600 hover:text-red-700 px-3">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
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
            <p class="text-gray-500 text-lg">Aucun étudiant inscrit dans cette classe pour le moment.</p>
        </div>
    @endif
</div>
@endsection
