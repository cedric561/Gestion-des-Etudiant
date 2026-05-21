@extends('layouts.admin')

@section('title', 'Gestion des Matières - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Matières</h1>
        <a href="{{ route('admin.matieres.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl flex items-center gap-2 font-medium">
            <i class="fas fa-plus"></i>
            Nouvelle Matière
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-left font-medium text-gray-600">#</th>
                    <th class="px-6 py-4 text-left font-medium text-gray-600">Nom de la Matière</th>
                    <th class="px-6 py-4 text-left font-medium text-gray-600">Coefficient</th>
                    <th class="px-6 py-4 text-right font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($matieres as $matiere)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5">{{ $loop->iteration }}</td>
                    <td class="px-6 py-5 font-medium text-gray-800">{{ $matiere->nom }}</td>
                    <td class="px-6 py-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
                            Coefficient : {{ $matiere->coefficient }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.matieres.edit', $matiere) }}"
                           class="inline-flex items-center px-4 py-2 text-amber-600 hover:bg-amber-50 rounded-xl">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.matieres.destroy', $matiere) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer cette matière ?')"
                                    class="inline-flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded-xl">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">
                        Aucune matière enregistrée pour le moment
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
