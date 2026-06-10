@extends('layouts.admin')

@section('title', "Étudiants - $annee->libelle ")

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">Étudiants {{ $annee->libelle }}</h1>
            <p class="text-gray-600">{{ $etudiants->total() }} étudiants au total</p>
        </div>

        <a href="{{ route('admin.etudiants.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2">
            <i class="fas fa-plus"></i> Nouvel Étudiant
        </a>
        
    </div>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left">Matricule</th>
                    <th class="px-6 py-5 text-left">Nom Complet</th>
                    <th class="px-6 py-5 text-left">Email</th>
                    <th class="px-6 py-5 text-left">Classe</th>
                    <th class="px-6 py-5 text-left">Filière</th>
                    <th class="px-6 py-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($etudiants as $etudiant)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $etudiant->matricule }}</td>
                    <td class="px-6 py-5">{{ $etudiant->user->name }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $etudiant->user->email }}</td>
                    <td class="px-6 py-5">{{ $etudiant->classe->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $etudiant->filiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-gray-500">
                        Aucun étudiant inscrit pour cette année.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $etudiants->links() }}
    </div>
</div>
@endsection
