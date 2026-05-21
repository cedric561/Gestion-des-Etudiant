@extends('layouts.admin')

@section('title', 'Gestion des Salles - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Salles</h1>
        <a href="{{ route('admin.salles.create') }}" class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Nouvelle Salle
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
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Nom de la Salle</th>
                    <th class="px-6 py-4 text-left">Capacité</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($salles as $salle)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5">{{ $loop->iteration }}</td>
                    <td class="px-6 py-5 font-medium">{{ $salle->nom }}</td>
                    <td class="px-6 py-5">
                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                            {{ $salle->capacite }} places
                        </span>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.salles.edit', $salle) }}" class="text-amber-600 hover:text-amber-700 px-4">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.salles.destroy', $salle) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cette salle ?')"
                                    class="text-red-600 hover:text-red-700 px-4">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">
                        Aucune salle enregistrée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
