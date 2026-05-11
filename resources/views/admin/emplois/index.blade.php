@extends('layouts.admin')

@section('title', 'Emplois du Temps - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Emplois du Temps</h1>
        <a href="{{ route('admin.emplois.create') }}" class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Ajouter un Horaire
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
                    <th class="px-6 py-4 text-left">Jour</th>
                    <th class="px-6 py-4 text-left">Horaire</th>
                    <th class="px-6 py-4 text-left">Matière</th>
                    <th class="px-6 py-4 text-left">Professeur</th>
                    <th class="px-6 py-4 text-left">Classe</th>
                    <th class="px-6 py-4 text-left">Salle</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($emplois as $emploi)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $emploi->jour }}</td>
                    <td class="px-6 py-5">{{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->matiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->professeur->user->name ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->classe->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->salle->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.emplois.edit', $emploi) }}" class="text-amber-600 hover:text-amber-700 px-4">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.emplois.destroy', $emploi) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cet horaire ?')"
                                    class="text-red-600 hover:text-red-700 px-4">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12 text-gray-500">
                        Aucun emploi du temps programmé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
