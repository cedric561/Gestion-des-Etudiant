@extends('layouts.professeur')

@section('title', 'Notes - ' . $evaluation->titre)

@section('prof-content')

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold">{{ $evaluation->titre }}</h1>
        <p class="text-gray-600">{{ $evaluation->cours->matiere->nom }} • {{ $evaluation->cours->classe->nom }}</p>
    </div>

    @if($notes->isEmpty())
        <div class="bg-white rounded-3xl p-16 text-center text-gray-500">
            Aucune note saisie pour cette évaluation pour le moment.
        </div>
    @else
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left">Étudiant</th>
                        <th class="px-6 py-4 text-center">Note /20</th>
                        <th class="px-6 py-4 text-left">Commentaire</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($notes as $note)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium">{{ $note->etudiant->user->name ?? '—' }}</td>
                        <td class="px-6 py-5 text-center font-semibold
                            {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($note->note, 2) }}
                        </td>
                        <td class="px-6 py-5 text-gray-600">{{ $note->commentaire ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="mt-8">
        <a href="{{ route('professeur.evaluations.index') }}"
           class="inline-block px-6 py-3 border border-gray-300 rounded-2xl hover:bg-gray-50">
            ← Retour aux évaluations
        </a>
    </div>
</div>

@endsection
