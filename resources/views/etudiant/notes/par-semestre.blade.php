@extends('layouts.etudiant')

@section('title', 'Notes - ' . $semestre)

@section('etudiant-content')

<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">{{ $semestre }}</h1>
        <p class="text-slate-600 mt-1">
            Moyenne générale :
            <span class="font-semibold text-lg text-slate-900">
                {{ number_format($moyenneGenerale ?? 0, 2) }}/20
            </span>
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-5 text-left font-semibold text-slate-700">Matière</th>
                    <th class="px-6 py-5 text-left font-semibold text-slate-700">Évaluation</th>
                    <th class="px-6 py-5 text-center font-semibold text-slate-700">Note /20</th>
                    <th class="px-6 py-5 text-left font-semibold text-slate-700">Commentaire du Professeur</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($notes as $note)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-5">
                        <span class="font-medium text-slate-900">
                            {{ $note->evaluation->cours->matiere->nom ?? '—' }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-slate-600">
                        {{ $note->evaluation->titre }}
                    </td>
                    <td class="px-6 py-5 text-center">
                        <span class="inline-flex items-center justify-center px-4 py-1.5 rounded-2xl text-sm font-semibold
                            {{ $note->note >= 10 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ number_format($note->note, 2) }}
                        </span>
                    </td>
                    <td class="px-6 py-5 text-slate-600 text-sm">
                        @if($note->commentaire)
                            <span class="italic">"{{ $note->commentaire }}"</span>
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-16 text-center text-slate-400">
                        Aucune note disponible pour ce semestre.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
