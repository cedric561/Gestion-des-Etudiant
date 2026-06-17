@extends('layouts.etudiant')

@section('title', 'Mon Emploi du Temps')

@section('etudiant-content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Mon Emploi du Temps
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Consultez votre planning hebdomadaire
            </p>
        </div>

        <div class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4 text-gray-500 mr-2"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M8 7V3m8 4V3m-9 8h10m-13 9h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v11a2 2 0 002 2z"/>
            </svg>
            <span class="text-sm font-medium text-gray-700">
                {{ now()->format('d/m/Y') }}
            </span>
        </div>
    </div>

    @if($creneaux->isEmpty())

        <!-- Etat vide -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-12 text-center">
            <div class="mx-auto w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-5">
                <i class="bi bi-calendar-x text-3xl text-gray-400"></i>
            </div>

            <h3 class="text-lg font-semibold text-gray-800">
                Aucun emploi du temps disponible
            </h3>

            <p class="text-gray-500 mt-2">
                Aucun emploi du temps n'est actuellement activé pour votre classe.
            </p>
        </div>

    @else

        <!-- Carte principale -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <!-- Entête -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Planning Hebdomadaire
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Organisation des cours de la semaine
                </p>
            </div>

            <!-- Tableau -->
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500 border-r border-gray-200 w-28">
                                Heure
                            </th>

                            @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $jour)
                                <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500 border-r border-gray-200">
                                    {{ $jour }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @php
                            $heures = [
                                '08:00','09:00','10:00','11:00',
                                '12:00','13:00','14:00','15:00',
                                '16:00','17:00'
                            ];
                        @endphp

                        @foreach($heures as $heure)
                        <tr class="hover:bg-gray-50/70 transition">

                            <td class="px-4 py-4 text-center border-r border-gray-100">
                                <span class="inline-flex items-center justify-center px-3 py-1 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg">
                                    {{ $heure }}
                                </span>
                            </td>

                            @foreach(['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'] as $jour)

                                @php
                                    $creneau = $creneaux->first(fn($c) =>
                                        $c->jour === $jour &&
                                        $c->heure_debut <= $heure &&
                                        $c->heure_fin > $heure
                                    );
                                @endphp

                                <td class="p-3 border-r border-gray-100 align-top min-w-[180px]">

                                    @if($creneau)

                                        <div class="h-full rounded-xl border border-slate-200 bg-slate-50 p-3">

                                            <div class="flex items-start justify-between">
                                                <h4 class="text-sm font-semibold text-slate-800 leading-tight">
                                                    {{ $creneau->matiere->nom ?? 'Non défini' }}
                                                </h4>

                                                <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1"></span>
                                            </div>

                                            <div class="mt-3 space-y-1">

                                                <p class="text-xs text-slate-600">
                                                    <i class="bi bi-door-open mr-1"></i>
                                                    {{ $creneau->salle->nom ?? 'Salle non assignée' }}
                                                </p>

                                                <p class="text-xs text-slate-500">
                                                    <i class="bi bi-clock mr-1"></i>
                                                    {{ $creneau->heure_debut }}
                                                    -
                                                    {{ $creneau->heure_fin }}
                                                </p>

                                            </div>

                                        </div>

                                    @else

                                        <div class="flex items-center justify-center h-20 rounded-xl border border-dashed border-gray-200">
                                            <span class="text-xs text-gray-300">
                                                Libre
                                            </span>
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
