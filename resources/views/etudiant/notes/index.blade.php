@extends('layouts.etudiant')

@section('title', 'Mes Notes')

@section('etudiant-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-900">Mes Notes</h1>
        <p class="text-slate-600 mt-2">Toutes mes évaluations par semestre</p>
    </div>

    @if($notes->isEmpty())
        <div class="bg-white rounded-3xl shadow-sm p-20 text-center">
            <i class="bi bi-journal-x text-6xl text-slate-300 mb-4"></i>
            <p class="text-slate-500 text-lg">Aucune note disponible pour le moment.</p>
        </div>
    @else
        @foreach($notes as $semestre => $listeNotes)
            <div class="mb-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-semibold text-slate-900">{{ $semestre }}</h2>
                    <span class="text-sm px-4 py-2 bg-slate-100 text-slate-600 rounded-2xl font-medium">
                        {{ $listeNotes->count() }} évaluation(s)
                    </span>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-5 text-left font-semibold text-slate-700">Matière</th>
                                <th class="px-6 py-5 text-left font-semibold text-slate-700">Évaluation</th>
                                <th class="px-6 py-5 text-center font-semibold text-slate-700">Note /20</th>
                                <th class="px-6 py-5 text-left font-semibold text-slate-700 w-80">Observation</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($listeNotes as $note)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-5">
                                    <span class="font-medium text-slate-900">
                                        {{ $note->evaluation->cours->matiere->nom ?? 'Matière supprimée' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-slate-600">
                                    {{ $note->evaluation->titre }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-block px-5 py-2 rounded-2xl text-sm font-semibold
                                        {{ $note->note >= 10 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ number_format($note->note, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-slate-600 text-sm">
                                    @if($note->commentaire)
                                        <span class="italic text-slate-700">{{ $note->commentaire }}</span>
                                    @else
                                        <span class="text-slate-400">— Aucun commentaire</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @endif

</div>

@endsection
