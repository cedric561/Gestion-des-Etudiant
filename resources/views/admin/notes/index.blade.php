@extends('layouts.admin')

@section('title', 'Liste des Notes - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">

    <!-- Header avec Filtre -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Liste des Notes</h1>

        <div class="flex items-center gap-4 w-full sm:w-auto">

            <!-- Filtre par Classe -->
            <form method="GET" class="flex-1 sm:flex-none">
                <select name="classe_id" onchange="this.form.submit()"
                        class="w-full sm:w-72 border border-gray-300 rounded-2xl px-5 py-3.5
                               focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                               transition-all appearance-none bg-white">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}"
                                {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tableau des Notes -->
    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left">Étudiant</th>
                    <th class="px-6 py-5 text-left">Matière</th>
                    <th class="px-6 py-5 text-left">Type</th>
                    <th class="px-6 py-5 text-center">Note</th>
                    <th class="px-6 py-5 text-left">Date</th>
                    <th class="px-6 py-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($notes as $note)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $note->etudiant->user->name ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $note->cours->matiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $note->type }}</td>
                    <td class="px-6 py-5 text-center font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($note->note, 2) }}/20
                    </td>
                    <td class="px-6 py-5 text-gray-500">{{ $note->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.notes.edit', $note) }}" class="text-amber-600 hover:text-amber-700 px-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Supprimer cette note ?')" class="text-red-600 hover:text-red-700 px-3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-gray-500">
                        Aucune note trouvée pour cette classe.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $notes->links() }}
    </div>
</div>
@endsection
