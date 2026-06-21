@extends('layouts.admin')

@section('title', "Timetable - {$emploi->titre}")

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $emploi->titre }}</h1>
            <p class="text-gray-600">{{ $classe->nom }} • {{ $emploi->description ?? 'Emploi du temps de cette semaine' }}</p>
        </div>
        


       <a href="{{ route('admin.emplois.create', ['classe_id' => $classe->id, 'emploi_id' => $emploi->id]) }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2">
    <i class="fas fa-plus"></i> Ajouter Créneau
</a>

    </div>

    @if($creneaux->isEmpty())
        <div class="bg-white rounded-3xl p-20 text-center text-gray-500">
            Aucun créneau dans cet emploi du temps pour le moment.
        </div>
    @else
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-6 py-5 text-left font-semibold text-gray-700 w-40">Heure</th>
                        <th class="px-6 py-5 text-center font-semibold text-gray-700">Lundi</th>
                        <th class="px-6 py-5 text-center font-semibold text-gray-700">Mardi</th>
                        <th class="px-6 py-5 text-center font-semibold text-gray-700">Mercredi</th>
                        <th class="px-6 py-5 text-center font-semibold text-gray-700">Jeudi</th>
                        <th class="px-6 py-5 text-center font-semibold text-gray-700">Vendredi</th>
                        <th class="px-6 py-5 text-center font-semibold text-gray-700">Samedi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @php
                        $heures = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];
                        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                    @endphp

                    @foreach($heures as $heure)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Heure -->
                            <td class="px-6 py-6 font-medium text-gray-700 border-r bg-gray-50">
                                {{ $heure }} - {{ date('H:i', strtotime($heure . ' +1 hour')) }}
                            </td>

                            <!-- Jours -->
                            @foreach($jours as $jour)
                                @php
                                    $creneau = $creneaux->first(function ($c) use ($jour, $heure) {
                                        return $c->jour === $jour
                                            && $c->heure_debut <= $heure . ':00'
                                            && $c->heure_fin > $heure . ':00';
                                    });
                                @endphp

                                <td class="p-3 border-r min-h-[110px] relative">
                                    @if($creneau)
                                        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-3 h-full">
                                            <p class="font-semibold text-[#243f73] text-sm">
                                                {{ $creneau->matiere->nom ?? '—' }}
                                            </p>
                                            <p class="text-xs text-gray-600 mt-1">
                                                {{ $creneau->emploiDuTemps->classe->nom ?? '' }}
                                            </p>
                                                    <p class="text-xs text-gray-600 mt-1">
                                                        {{ $creneau->salle->nom ?? 'Salle non assignée' }}
                                                    </p>


                                        </div>
                                    @else
                                        <div class="h-full flex items-center justify-center text-gray-300 text-2xl">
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
    @endif
</div>
@endsection
