@extends('layouts.professeur')

@section('title', 'Mon Emploi du Temps - MonEcole')

@section('prof-content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Mon Emploi du Temps
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Toutes mes heures de cours • Toutes classes confondues
            </p>
        </div>

        <div class="text-sm bg-slate-50 border border-slate-200 px-4 py-2 rounded-xl text-slate-600">
            Année :
            <span class="font-semibold text-slate-800">
                {{ now()->format('Y') }} - {{ now()->addYear()->format('Y') }}
            </span>
        </div>

    </div>

    @if($emplois->isEmpty())

        <!-- EMPTY -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-20 text-center">

            <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center">
                <i class="bi bi-calendar-x text-2xl text-slate-400"></i>
            </div>

            <p class="text-lg font-medium text-slate-700 mt-6">
                Aucun créneau programmé
            </p>

            <p class="text-sm text-slate-500 mt-2">
                Votre emploi du temps apparaîtra ici une fois les cours planifiés.
            </p>

        </div>

    @else

        @php
            $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
            $heures = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00'];
        @endphp

        <!-- TABLE CARD -->
        <div class="bg-white rounded-3xl border border-slate-200/60 shadow-sm overflow-hidden">

            <!-- HEADER TABLE -->
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h2 class="text-sm font-semibold text-slate-700">
                    Planning hebdomadaire
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <!-- HEADER -->
                    <thead class="bg-white border-b text-slate-500">
                        <tr>
                            <th class="p-4 text-left w-28 border-r font-medium">Heure</th>

                            @foreach($jours as $jour)
                                <th class="p-4 text-center border-r font-medium">
                                    {{ $jour }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($heures as $heure)

                            <tr class="hover:bg-slate-50 transition">

                                <!-- HEURE -->
                                <td class="p-4 border-r bg-slate-50 font-mono text-slate-600">
                                    {{ $heure }}
                                </td>

                                <!-- DAYS -->
                                @foreach($jours as $jour)

                                    @php
                                        $creneau = $emplois->first(function ($e) use ($jour, $heure) {
                                            return $e->jour === $jour
                                                && $e->heure_debut <= $heure . ':00'
                                                && $e->heure_fin > $heure . ':00';
                                        });
                                    @endphp

                                    <td class="p-2 border-r align-top h-24">

                                        @if($creneau)

                                            <!-- SLOT CARD (BLEU DOUX PRO) -->
                                            <div class="h-full rounded-2xl bg-blue-50 border border-blue-100 p-3
                                                        hover:bg-blue-100 transition shadow-sm">

                                                <p class="font-semibold text-slate-800">
                                                    {{ $creneau->matiere->nom }}
                                                </p>

                                                <p class="text-xs text-slate-600 mt-1">
                                                    {{ $creneau->emploiDuTemps->classe->nom ?? '—' }}
                                                </p>

                                                @if($creneau->salle)
                                                    <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
                                                        <i class="bi bi-geo-alt"></i>
                                                        {{ $creneau->salle->nom }}
                                                    </p>
                                                @endif

                                                <p class="text-xs text-blue-700 font-medium mt-2">
                                                    {{ $creneau->heure_debut }} - {{ $creneau->heure_fin }}
                                                </p>

                                            </div>

                                        @else
                                            <div class="h-full flex items-center justify-center text-slate-300">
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
