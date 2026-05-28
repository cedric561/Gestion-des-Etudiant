@extends('layouts.professeur')

@section('title', 'Mon Emploi du Temps - EduGest')

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Mon Emploi du Temps</h1>
        <p class="text-gray-600">Toutes mes heures de cours (toutes classes confondues)</p>
    </div>

    @if($emplois->isEmpty())
        <div class="bg-white rounded-3xl p-20 text-center text-gray-500">
            Aucun créneau d'emploi du temps n'a été ajouté pour vos cours.
        </div>
    @else
        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left w-40">Heure</th>
                        <th class="px-6 py-4 text-center">Lundi</th>
                        <th class="px-6 py-4 text-center">Mardi</th>
                        <th class="px-6 py-4 text-center">Mercredi</th>
                        <th class="px-6 py-4 text-center">Jeudi</th>
                        <th class="px-6 py-4 text-center">Vendredi</th>
                        <th class="px-6 py-4 text-center">Samedi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @php
                        $grouped = $emplois->groupBy(function($item){
                            return $item->heure_debut .' - '. $item->heure_fin;
                        });
                    @endphp

                    @foreach($grouped as $horaire => $slots)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium border-r">{{ $horaire }}</td>
                        @foreach(['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'] as $jour)
                            <td class="px-6 py-5 text-center border-r last:border-r-0 min-h-[80px]">
                                @foreach($slots->where('jour', $jour) as $emploi)
                                    <div class="bg-blue-50 rounded-2xl p-3 mb-2 text-left">
                                        <strong class="text-blue-700">{{ $emploi->cours->matiere->nom }}</strong><br>
                                        <small>{{ $emploi->cours->classe->nom }}</small><br>
                                        <small class="text-gray-500">{{ $emploi->cours->salle->nom ?? '—' }}</small>
                                    </div>
                                @endforeach
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
