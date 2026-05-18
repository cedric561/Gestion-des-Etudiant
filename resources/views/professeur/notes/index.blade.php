@extends('layouts.professeur')

@section('title', 'Mes Notes - EduGest')

@section('prof-content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">Mes Notes Ajoutées</h1>
            <p class="text-gray-600">Historique des notes que vous avez saisies</p>
        </div>
        <a href="{{ route('professeur.notes.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2">
            <i class="fas fa-plus"></i> Ajouter une Note
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- ===================== SEMESTRE 1 ===================== -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-5 flex items-center gap-3">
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
                            <th class="px-6 py-5 text-left">Date</th>
                            <th class="px-6 py-5 text-left">Étudiant</th>
                            <th class="px-6 py-5 text-left">Matière</th>
                            <th class="px-6 py-5 text-left">Classe</th>
                            <th class="px-6 py-5 text-left">Type</th>
                            <th class="px-6 py-5 text-center">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($notesSem1 as $note)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-5 text-gray-500">{{ $note->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-5 font-medium">{{ $note->etudiant->user->name ?? '—' }}</td>
                            <td class="px-6 py-5">{{ $note->cours->matiere->nom ?? '—' }}</td>
                            <td class="px-6 py-5">{{ $note->cours->classe->nom ?? '—' }}</td>
                            <td class="px-6 py-5">{{ $note->type }}</td>
                            <td class="px-6 py-5 text-center font-bold text-lg {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($note->note, 2) }}/20
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow p-12 text-center">
                <p class="text-gray-500">Aucune note enregistrée pour le Semestre 1.</p>
            </div>
        @endif
    </div>

    <!-- ===================== SEMESTRE 2 ===================== -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-5 flex items-center gap-3">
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
                            <th class="px-6 py-5 text-left">Date</th>
                            <th class="px-6 py-5 text-left">Étudiant</th>
                            <th class="px-6 py-5 text-left">Matière</th>
                            <th class="px-6 py-5 text-left">Classe</th>
                            <th class="px-6 py-5 text-left">Type</th>
                            <th class="px-6 py-5 text-center">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($notesSem2 as $note)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-5 text-gray-500">{{ $note->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-5 font-medium">{{ $note->etudiant->user->name ?? '—' }}</td>
                            <td class="px-6 py-5">{{ $note->cours->matiere->nom ?? '—' }}</td>
                            <td class="px-6 py-5">{{ $note->cours->classe->nom ?? '—' }}</td>
                            <td class="px-6 py-5">{{ $note->type }}</td>
                            <td class="px-6 py-5 text-center font-bold text-lg {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($note->note, 2) }}/20
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow p-12 text-center">
                <p class="text-gray-500">Aucune note enregistrée pour le Semestre 2.</p>
            </div>
        @endif
    </div>

</div>
@endsection
