@extends('layouts.etudiant')

@section('title', 'Mon Emploi du Temps')

@section('etudiant-content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Mon Emploi du Temps
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Consultez votre planning hebdomadaire
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-600 shadow-sm">
            📅 {{ now()->format('d/m/Y') }}
        </div>

    </div>

    @if($creneaux->isEmpty())

        <!-- EMPTY -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-14 text-center">

            <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center">
                <i class="bi bi-calendar-x text-2xl text-slate-400"></i>
            </div>

            <h3 class="text-lg font-semibold text-slate-800 mt-6">
                Aucun emploi du temps disponible
            </h3>

            <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                Votre planning apparaîtra ici lorsque votre classe aura des cours programmés.
            </p>

        </div>

    @else

        @php
            $jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];
            $heures = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'];
        @endphp

        <!-- TABLE CARD -->
        <div class="bg-white border border-slate-200/60 rounded-3xl shadow-sm overflow-hidden">

            <!-- HEADER TABLE -->
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                <h2 class="text-sm font-semibold text-slate-700">
                    Planning hebdomadaire
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Organisation des cours de la semaine
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <!-- HEADER -->
                    <thead class="bg-white border-b text-slate-500">
                        <tr>

                            <th class="w-28 p-4 border-r text-center font-medium">
                                Heure
                            </th>

                            @foreach($jours as $jour)
                                <th class="p-4 border-r text-center font-medium">
                                    {{ $jour }}
                                </th>
                            @endforeach

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($heures as $heure)

                            <tr class="hover:bg-slate-50 transition">

                                <!-- HEURE -->
                                <td class="border-r bg-slate-50 text-center p-3 font-mono text-slate-600">
                                    {{ $heure }}
                                </td>

                                <!-- JOURS -->
                                @foreach($jours as $jour)

                                    @php
                                        $creneau = $creneaux->first(fn($c) =>
                                            $c->jour === $jour &&
                                            $c->heure_debut <= $heure &&
                                            $c->heure_fin > $heure
                                        );
                                    @endphp

                                    <td class="border-r p-2 align-top min-w-[160px]">

                                        @if($creneau)

                                            <!-- SLOT MODERNE -->
                                            <div class="rounded-2xl bg-blue-50 border border-blue-100 p-3 h-full
                                                        hover:bg-blue-100 transition">

                                                <p class="font-semibold text-slate-800">
                                                    {{ $creneau->matiere->nom ?? '—' }}
                                                </p>

                                                <p class="text-xs text-slate-600 mt-1">
                                                    {{ $creneau->salle->nom ?? 'Salle non assignée' }}
                                                </p>

                                                <div class="mt-3 flex items-center justify-between">

                                                    <span class="text-xs text-blue-700 font-medium">
                                                        {{ $creneau->heure_debut }} - {{ $creneau->heure_fin }}
                                                    </span>

                                                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>

                                                </div>

                                            </div>

                                        @else

                                            <div class="h-20 flex items-center justify-center text-slate-300 text-xs">
                                                Libre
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
