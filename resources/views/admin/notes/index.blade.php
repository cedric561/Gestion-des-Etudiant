@extends('layouts.admin')

@section('title', 'Gestion des Notes - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Notes</h1>
        <a href="{{ route('admin.notes.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Ajouter une Note
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($notes->count() > 0)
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
                    @foreach($notes as $note)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium">{{ $note->etudiant->user->name }}</td>
                        <td class="px-6 py-5">{{ $note->cours->matiere->nom }}</td>
                        <td class="px-6 py-5">{{ $note->type }}</td>
                        <td class="px-6 py-5 text-center font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $note->note }}/20
                        </td>
                        <td class="px-6 py-5 text-gray-500">{{ $note->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('admin.notes.edit', $note) }}" class="text-amber-600 hover:text-amber-700 px-3">Modifier</a>
                            <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Supprimer cette note ?')" class="text-red-600 hover:text-red-700 px-3">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-3xl shadow p-16 text-center">
            <p class="text-gray-500 text-lg">Aucune note enregistrée pour le moment dans cette année académique.</p>
        </div>
    @endif
    <div class="mt-6">
    {{ $notes->links() }}
</div>
</div>
@endsection
