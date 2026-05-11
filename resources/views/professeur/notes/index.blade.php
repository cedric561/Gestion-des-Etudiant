@extends('layouts.professeur')

@section('title', 'Mes Notes - EduGest')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Mes Notes Ajoutées</h1>
            <p class="text-gray-600">Historique des notes que vous avez saisies</p>
        </div>
        <a href="{{ route('professeur.notes.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Ajouter une Note
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left">Date</th>
                    <th class="px-6 py-5 text-left">Étudiant</th>
                    <th class="px-6 py-5 text-left">Matière</th>
                    <th class="px-6 py-5 text-left">Classe</th>
                    <th class="px-6 py-5 text-left">Type</th>
                    <th class="px-6 py-5 text-center">Note</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($notes as $note)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 text-gray-500">{{ $note->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-5 font-medium">{{ $note->etudiant->user->name }}</td>
                    <td class="px-6 py-5">{{ $note->cours->matiere->nom }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $note->cours->classe->nom }}</td>
                    <td class="px-6 py-5">{{ $note->type }}</td>
                    <td class="px-6 py-5 text-center">
                        <span class="font-bold text-lg {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($note->note, 2) }}/20
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-gray-500">
                        Vous n'avez pas encore ajouté de notes.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
