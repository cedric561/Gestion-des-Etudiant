@extends('layouts.admin')

@section('title', 'Gestion des Étudiants - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Étudiants</h1>
        <a href="{{ route('admin.etudiants.create') }}" class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Nouvel Étudiant
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left">Matricule</th>
                    <th class="px-6 py-4 text-left">Nom Complet</th>
                    <th class="px-6 py-4 text-left">Email</th>
                    <th class="px-6 py-4 text-left">Classe</th>
                    <th class="px-6 py-4 text-left">Filière</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($etudiants as $etudiant)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-mono font-medium">{{ $etudiant->matricule }}</td>

                    <!-- Nom tronqué -->
                    <td class="px-6 py-5 font-medium max-w-xs truncate" title="{{ $etudiant->user->name }}">
                        {{ Str::limit($etudiant->user->name, 28) }}
                    </td>

                    <!-- Email tronqué -->
                    <td class="px-6 py-5 text-gray-600 max-w-xs truncate" title="{{ $etudiant->user->email }}">
                        {{ Str::limit($etudiant->user->email, 32) }}
                    </td>

                    <!-- Classe -->
                    <td class="px-6 py-5">{{ $etudiant->classe->nom ?? '—' }}</td>

                    <!-- Filière tronquée -->
                    <td class="px-6 py-5 max-w-xs truncate" title="{{ $etudiant->filiere->nom ?? '' }}">
                        {{ Str::limit($etudiant->filiere->nom ?? '—', 35) }}
                    </td>

                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.etudiants.edit', $etudiant) }}" class="text-amber-600 hover:text-amber-700 px-4">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.etudiants.destroy', $etudiant) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cet étudiant ?')"
                                    class="text-red-600 hover:text-red-700 px-4">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-gray-500">
                        Aucun étudiant enregistré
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
