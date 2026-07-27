@extends('layouts.professeur')

@section('title', 'Notes - ' . $evaluation->titre)

@section('prof-content')

<div class="w-full px-6 py-10 space-y-10">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

        <div>
            <div class="text-xs font-semibold tracking-widest text-blue-600 uppercase">
                ÉVALUATION
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mt-2 tracking-tight">
                {{ $evaluation->titre }}
            </h1>

            <p class="mt-3 text-sm text-slate-500">
                {{ $evaluation->cours->matiere->nom ?? 'Matière' }}
                <span class="mx-2">•</span>
                {{ $evaluation->cours->classe->nom ?? 'Classe' }}
            </p>
        </div>

        <a href="{{ route('professeur.evaluations.index') }}"
           class="inline-flex items-center gap-2 rounded-xl px-5 py-3
                  border border-slate-300 text-slate-700
                  hover:bg-slate-100 transition">

            <i class="fas fa-arrow-left"></i>
            Retour

        </a>

    </div>

    <!-- EMPTY STATE -->
    @if($notes->isEmpty())

        <div class="bg-white border border-slate-200 p-20 text-center">

            <div class="text-slate-400 text-4xl mb-4">
                📄
            </div>

            <h2 class="text-xl font-semibold text-slate-800">
                Aucune note enregistrée
            </h2>

            <p class="text-slate-500 mt-2">
                Les résultats apparaîtront ici dès la saisie des notes.
            </p>

        </div>

    @else

        <!-- LIST -->
        <div class="bg-white border border-slate-200 overflow-hidden">

            <!-- HEADER TABLE -->
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">

                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider">
                    Résultats des étudiants
                </h2>

                <span class="text-xs px-2 py-1 border border-slate-300 text-slate-500">
                    {{ $notes->count() }} étudiant(s)
                </span>

            </div>

            <!-- ROWS -->
            <div class="divide-y divide-slate-200">

                @foreach($notes->sortByDesc('note') as $note)

                @php
                    $valeur = $note->note;
                    $pass = $valeur !== null && $valeur >= 10;
                @endphp

                <div class="px-6 py-5 flex items-center gap-8 hover:bg-slate-50 transition">

                    <!-- ETUDIANT -->
                    <div class="flex items-center gap-4 min-w-[280px]">

                        <div class="w-10 h-10 bg-blue-600 text-white flex items-center justify-center font-bold rounded-xl">
                            {{ strtoupper(substr($note->etudiant->user->name ?? 'E', 0, 1)) }}
                        </div>

                        <div>
                            <p class="font-semibold text-slate-900">
                                {{ $note->etudiant->user->name ?? 'Étudiant' }}
                            </p>

                            <p class="text-xs text-slate-500 font-mono">
                                {{ $note->etudiant->matricule ?? '—' }}
                            </p>
                        </div>

                    </div>

                    <!-- TYPE -->
                    <div class="min-w-[140px]">

                        <span class="px-3 py-1 border border-slate-300 rounded-lg text-xs text-slate-600">
                            {{ $note->type ?? $evaluation->type ?? 'Évaluation' }}
                        </span>

                    </div>

                    <!-- NOTE -->
                    <div class="text-center min-w-[140px]">

                        @if($valeur !== null)

                            <div class="flex flex-col items-center gap-1">

                                <span class="text-sm font-bold
                                    {{ $pass ? 'text-green-700' : 'text-red-600' }}">
                                    {{ number_format($valeur, 2) }}/20
                                </span>

                                <div class="w-28 h-1 bg-slate-200 rounded-full overflow-hidden">

                                    <div class="h-full {{ $pass ? 'bg-green-600' : 'bg-red-600' }}"
                                         style="width: {{ min(100, ($valeur / 20) * 100) }}%">
                                    </div>

                                </div>

                            </div>

                        @else

                            <span class="text-slate-300">—</span>

                        @endif

                    </div>

                    <!-- COMMENTAIRE -->
                    <div class="flex-1 text-sm text-slate-600">

                        @if($note->commentaire)
                            {{ $note->commentaire }}
                        @else
                            <span class="text-slate-400">Aucun commentaire</span>
                        @endif

                    </div>

                    <!-- ACTIONS -->
                    <div class="flex items-center gap-2 shrink-0">

                        <a href="{{ route('professeur.notes.edit', $note) }}"
                           class="inline-flex items-center gap-2 px-4 py-2
                                  rounded-xl border border-slate-200
                                  bg-slate-50 text-slate-700
                                  hover:bg-slate-100 transition">

                            <i class="fas fa-pen"></i>

                            <span class="hidden xl:inline">
                                Modifier
                            </span>

                        </a>

                        <form action="{{ route('professeur.notes.destroy', $note) }}"
                              method="POST"
                              onsubmit="return confirm('Supprimer cette note ?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2
                                           rounded-xl border border-red-200
                                           bg-red-50 text-red-600
                                           hover:bg-red-100 transition">

                                <i class="fas fa-trash"></i>

                                <span class="hidden xl:inline">
                                    Supprimer
                                </span>

                            </button>

                        </form>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    @endif

</div>

@endsection
