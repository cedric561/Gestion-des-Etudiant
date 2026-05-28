@extends('layouts.etudiant')

@section('title', 'Mes Notes - MonEcole')

@section('etudiant-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Mes Notes</h1>
        <p class="text-gray-600">Historique de toutes tes notes</p>
    </div>

    @if($notes->count() > 0)
        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left">Matière</th>
                        <th class="px-6 py-4 text-left">Type</th>
                        <th class="px-6 py-4 text-center">Note</th>
                        <th class="px-6 py-4 text-left">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($notes as $note)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium">
                            {{ $note->cours->matiere->nom ?? 'Matière supprimée' }}
                        </td>
                        <td class="px-6 py-5 text-gray-600">
                            {{ $note->type ?? '—' }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            <span class="text-2xl font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $note->note }}
                            </span>
                            <span class="text-gray-400">/20</span>
                        </td>
                        <td class="px-6 py-5 text-gray-500">
                            {{ $note->created_at->format('d/m/Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $notes->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl shadow p-16 text-center">
            <p class="text-gray-500 text-lg">Aucune note enregistrée pour le moment.</p>
        </div>
    @endif
</div>
@endsection
