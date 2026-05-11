@extends('layouts.etudiant')

@section('title', 'Mes Notes - EduGest')

@section('etudiant-content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Mes Notes</h1>

    @if($notes->count() > 0)
        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-5 text-left">Matière</th>
                        <th class="px-6 py-5 text-left">Type</th>
                        <th class="px-6 py-5 text-center">Note</th>
                        <th class="px-6 py-5 text-left">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($notes as $note)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium">{{ $note->cours->matiere->nom }}</td>
                        <td class="px-6 py-5">{{ $note->type }}</td>
                        <td class="px-6 py-5 text-center">
                            <span class="text-2xl font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $note->note }}
                            </span>
                            <span class="text-gray-400">/20</span>
                        </td>
                        <td class="px-6 py-5 text-gray-500">{{ $note->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-3xl shadow p-12 text-center">
            <p class="text-gray-500 text-lg">Aucune note disponible pour le moment.</p>
        </div>
    @endif
</div>
@endsection
