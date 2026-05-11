@extends('layouts.admin')

@section('title', 'Gestion des Cours - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Cours</h1>
        <a href="{{ route('admin.cours.create') }}" class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Nouveau Cours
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
                    <th class="px-6 py-4 text-left">Matière</th>
                    <th class="px-6 py-4 text-left">Professeur</th>
                    <th class="px-6 py-4 text-left">Classe</th>
                    <th class="px-6 py-4 text-left">Salle</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($cours as $cour)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $cour->matiere->nom }}</td>
                    <td class="px-6 py-5">{{ $cour->professeur->user->name ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $cour->classe->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $cour->salle->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.cours.edit', $cour) }}" class="text-amber-600 hover:text-amber-700 px-4">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.cours.destroy', $cour) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer ce cours ?')"
                                    class="text-red-600 hover:text-red-700 px-4">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-500">
                        Aucun cours enregistré
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
