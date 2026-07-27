@extends('layouts.admin')

@section('title', "Timetable - {$emploi->titre}")

@section('admin-content')

<style>
    .tt-cell { transition: background .12s; }
    .tt-cell:hover { background: #fafafa; }

    .creneau-card {
        transition: border-color .15s, box-shadow .15s;
    }
    .creneau-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
    }

    .edit-btn { transition: opacity .15s, background .15s, color .15s; }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8 pb-6 border-b border-gray-100">

        <div>
            <div class="flex items-center gap-2.5 mb-1.5">
                <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center">
                    <i class="fas fa-calendar-week text-slate-600 text-sm"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ $emploi->titre }}
                </h1>
            </div>

            <p class="text-sm text-gray-500 ml-11.5">
                <span class="font-medium text-gray-700">{{ $classe->nom }}</span>
                <span class="text-gray-300 mx-1.5">•</span>
                {{ $emploi->description ?? 'Emploi du temps de cette semaine' }}
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">

            <a href="{{ route('admin.emplois.show-by-classe', $classe->id) }}"
               class="inline-flex items-center justify-center gap-2
                      px-5 h-11
                      bg-white border border-gray-200
                      text-gray-600 text-sm font-medium
                      rounded-xl hover:bg-gray-50 hover:border-gray-300 transition">

                <i class="fas fa-arrow-left text-xs"></i>
                Retour
            </a>

            <a href="{{ route('admin.emplois.create', ['classe_id' => $classe->id, 'emploi_id' => $emploi->id]) }}"
               class="inline-flex items-center justify-center gap-2
                      px-5 h-11
                      bg-[#243f73]
                      hover:bg-[#1d335d]
                      text-white text-sm font-semibold
                      rounded-xl
                      shadow-sm
                      transition">

                <i class="fas fa-plus text-xs"></i>
                Ajouter un créneau
            </a>

        </div>

    </div>

    {{-- ═══════ CONTENU ═══════ --}}
    @if($creneaux->isEmpty())

        <div class="bg-white border border-dashed border-gray-200 rounded-2xl p-20 text-center">
            <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar-times text-lg text-gray-400"></i>
            </div>
            <p class="text-gray-800 font-semibold text-sm">Aucun créneau programmé</p>
            <p class="text-sm text-gray-500 mt-1">Cet emploi du temps ne contient encore aucun créneau.</p>
        </div>

    @else

        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px]">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-100">
                            <th class="px-5 py-4 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest w-36">
                                Heure
                            </th>
                            @foreach(['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'] as $jour)
                                <th class="px-4 py-4 text-center text-[11px] font-semibold text-gray-400 uppercase tracking-widest">
                                    {{ $jour }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-50">
                        @php
                            $heures = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];
                            $jours  = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                        @endphp

                        @foreach($heures as $heure)
                            <tr>
                                {{-- Heure --}}
                                <td class="px-5 py-5 border-r border-gray-100 bg-gray-50/40 align-top">
                                    <p class="text-sm font-semibold text-gray-700">
                                        {{ $heure }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        → {{ date('H:i', strtotime($heure . ' +1 hour')) }}
                                    </p>
                                </td>

                                {{-- Jours --}}
                                @foreach($jours as $jour)
                                    @php
                                        $creneau = $creneaux->first(function ($c) use ($jour, $heure) {
                                            return $c->jour === $jour
                                                && $c->heure_debut <= $heure . ':00'
                                                && $c->heure_fin > $heure . ':00';
                                        });
                                    @endphp

                                    <td class="tt-cell p-2.5 border-r border-gray-100 align-top" style="min-height:110px;">
                                        @if($creneau)
                                            <div class="creneau-card bg-white border border-gray-200 rounded-xl p-3.5 h-full relative group">

                                                <p class="font-semibold text-gray-900 text-sm leading-tight">
                                                    {{ $creneau->matiere->nom ?? '—' }}
                                                </p>

                                                <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1.5">
                                                    <i class="fas fa-user text-[10px] text-gray-400"></i>
                                                    {{ $creneau->professeur?->user?->name ?? 'Prof non assigné' }}
                                                </p>

                                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1.5">
                                                    <i class="fas fa-door-open text-[10px] text-gray-400"></i>
                                                    {{ $creneau->salle->nom ?? 'Salle non assignée' }}
                                                </p>

                                                <a href="{{ route('admin.creneaux.edit', $creneau->id) }}"
                                                   class="edit-btn absolute top-2 right-2
                                                          w-7 h-7 rounded-lg
                                                          bg-white border border-gray-200
                                                          text-gray-400
                                                          flex items-center justify-center
                                                          opacity-0 group-hover:opacity-100
                                                          hover:bg-[#243f73] hover:text-white hover:border-[#243f73]">
                                                    <i class="fas fa-pen text-[10px]"></i>
                                                </a>
                                            </div>
                                        @else
                                            <div class="h-full min-h-[80px] flex items-center justify-center text-gray-200 text-sm">
                                                —
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @endif

</div>

@endsection
