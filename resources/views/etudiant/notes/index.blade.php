@extends('layouts.etudiant')

@section('title', 'Mes Notes')

@section('etudiant-content')

<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- HEADER --}}
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-900">Mes Notes</h1>
        <p class="text-slate-500 mt-1 text-sm">
            Toutes mes évaluations par semestre
        </p>
    </div>

    @if($notes->isEmpty())

        <div class="bg-white rounded-3xl shadow-sm p-16 text-center border border-slate-100">
            <i class="bi bi-journal-x text-5xl text-slate-300 mb-4 block"></i>
            <p class="text-slate-500 text-lg">Aucune note disponible pour le moment.</p>
        </div>

    @else

        @foreach($notes as $semestre => $listeNotes)

            @php
                $semestreIcons = [
                    'Semestre 1' => ['icon' => 'bi-mortarboard-fill', 'color' => 'text-emerald-500', 'bg' => 'bg-emerald-50'],
                    'Semestre 2' => ['icon' => 'bi-book-fill', 'color' => 'text-amber-500', 'bg' => 'bg-amber-50'],
                    'Semestre 3' => ['icon' => 'bi-award-fill', 'color' => 'text-violet-500', 'bg' => 'bg-violet-50'],
                    'Semestre 4' => ['icon' => 'bi-trophy-fill', 'color' => 'text-blue-500', 'bg' => 'bg-blue-50'],
                ];
                $meta = $semestreIcons[$semestre] ?? ['icon' => 'bi-journal-text', 'color' => 'text-slate-500', 'bg' => 'bg-slate-50'];
            @endphp

            {{-- SEMESTRE HEADER --}}
            <div class="mb-10">

                <div class="flex items-center gap-3 mb-4">

                    <div class="w-11 h-11 rounded-2xl {{ $meta['bg'] }} flex items-center justify-center">
                        <i class="bi {{ $meta['icon'] }} text-lg {{ $meta['color'] }}"></i>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-900">
                            {{ $semestre }}
                        </h2>
                        <p class="text-xs text-slate-500">
                            Résultats et évaluations
                        </p>
                    </div>

                </div>

                {{-- TABLE --}}
                <div class="bg-white rounded-3xl border border-slate-200/60 shadow-sm overflow-hidden">

                    <table class="w-full text-sm">

                        {{-- HEADER TABLE --}}
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>

                                <th class="px-6 py-4 text-left font-medium">Matière</th>
                                <th class="px-6 py-4 text-left font-medium">Type</th>
                                <th class="px-6 py-4 text-center font-medium">Note</th>
                                <th class="px-6 py-4 text-left font-medium">Date</th>
                                <th class="px-6 py-4 text-left font-medium w-64">Observation</th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                        @foreach($listeNotes as $note)

                            @php
                                $matiere = $note->evaluation->cours->matiere->nom ?? 'Supprimée';

                                // Icône matière dynamique
                                $icons = [
                                    'bi-book', 'bi-journal-text', 'bi-easel', 'bi-calculator',
                                    'bi-globe', 'bi-code-slash', 'bi-lightbulb', 'bi-pen'
                                ];
                                $icon = $icons[abs(crc32($matiere)) % count($icons)];

                                $colors = ['text-blue-600 bg-blue-50',
                                            'text-emerald-600 bg-emerald-50',
                                            'text-violet-600 bg-violet-50',
                                            'text-amber-600 bg-amber-50',
                                            'text-rose-600 bg-rose-50'];

                                $color = $colors[abs(crc32($matiere)) % count($colors)];
                            @endphp

                            <tr class="hover:bg-slate-50 transition">

                                {{-- MATIÈRE AVEC ICÔNE --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center {{ $color }}">
                                            <i class="bi {{ $icon }} text-sm"></i>
                                        </div>

                                        <span class="font-medium text-slate-800">
                                            {{ $matiere }}
                                        </span>

                                    </div>

                                </td>

                                {{-- TYPE --}}
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs bg-slate-100 text-slate-600 font-medium">
                                        {{ $note->evaluation->type ?? '—' }}
                                    </span>
                                </td>

                                {{-- NOTE --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-sm
                                        {{ $note->note >= 10 ? 'text-emerald-600' : 'text-red-500' }}">
                                        {{ number_format($note->note, 2) }}/20
                                    </span>
                                </td>

                                {{-- DATE --}}
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $note->evaluation->date_evaluation
                                        ? \Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y')
                                        : '—' }}
                                </td>

                                {{-- OBSERVATION --}}
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    @if($note->commentaire)
                                        <span class="italic text-slate-600">
                                            {{ $note->commentaire }}
                                        </span>
                                    @else
                                        <span class="text-slate-300">—</span>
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
