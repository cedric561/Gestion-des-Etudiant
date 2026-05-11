@extends('layouts.admin')

@section('title', 'Gestion des Classes - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Classes</h1>
        <a href="{{ route('admin.classes.create') }}" class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Nouvelle Classe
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
                    <th class="px-6 py-4 text-left">Nom de la Classe</th>
                    <th class="px-6 py-4 text-left">Niveau</th>
                    <th class="px-6 py-4 text-left">Filière</th>
                    <th class="px-6 py-4 text-left">Année Académique</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($classes as $classe)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $classe->nom }}</td>
                    <td class="px-6 py-5">{{ $classe->niveau }}</td>
                    <td class="px-6 py-5">{{ $classe->filiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $classe->anneeAcademique->libelle ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.classes.edit', $classe) }}" class="text-amber-600 hover:text-amber-700 px-4">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.classes.destroy', $classe) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cette classe ?')"
                                    class="text-red-600 hover:text-red-700 px-4">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-500">
                        Aucune classe enregistrée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
