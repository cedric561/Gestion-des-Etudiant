@extends('layouts.etudiant')

@section('title', 'Mes Notes - MonEcole')

@section('etudiant-content')
<div class="max-w-7xl mx-auto">

    <h1 class="text-3xl font-bold mb-10">Mes Notes</h1>

    <div class="mb-12">
        <h2 class="text-2xl font-semibold text-blue-700 mb-5 flex items-center gap-3">
            <span class="inline-block w-4 h-4 bg-blue-500 rounded-full"></span>
            Semestre 1
        </h2>

        @php
            $notesSem1 = $notes->where('semestre', 'Semestre 1');
        @endphp

        @if($notesSem1->count() > 0)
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
                        @foreach($notesSem1 as $note)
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
            <div class="bg-white rounded-3xl shadow p-12 text-center text-gray-500">
                Aucune note enregistrée pour le Semestre 1.
            </div>
        @endif
    </div>

    <div>
        <h2 class="text-2xl font-semibold text-emerald-700 mb-5 flex items-center gap-3">
            <span class="inline-block w-4 h-4 bg-emerald-500 rounded-full"></span>
            Semestre 2
        </h2>

        @php
            $notesSem2 = $notes->where('semestre', 'Semestre 2');
        @endphp

        @if($notesSem2->count() > 0)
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
                        @foreach($notesSem2 as $note)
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
            <div class="bg-white rounded-3xl shadow p-12 text-center text-gray-500">
                Aucune note enregistrée pour le Semestre 2.
            </div>
        @endif
    </div>

</div>
@endsection
