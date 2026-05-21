@extends('layouts.etudiant')

@section('title', 'Mon Emploi du Temps')

@section('etudiant-content')
<div class="max-w-7xl mx-auto">
    
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Mon Emploi du Temps</h1>
        <p class="text-gray-600 mt-1">
            {{ $classe->nom ?? 'Ma Classe' }} • {{ $anneeActive->libelle ?? 'Année en cours' }}
        </p>
    </div>

    <!-- Tableau Grille Hebdomadaire -->
    <div class="bg-white rounded-3xl shadow overflow-x-auto">
        <table class="w-full min-w-[900px] border-collapse">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-5 text-left w-28 border-r bg-gray-50 font-semibold">Heure</th>
                    <th class="px-4 py-5 text-center border-r font-semibold">Lundi</th>
                    <th class="px-4 py-5 text-center border-r font-semibold">Mardi</th>
                    <th class="px-4 py-5 text-center border-r font-semibold">Mercredi</th>
                    <th class="px-4 py-5 text-center border-r font-semibold">Jeudi</th>
                    <th class="px-4 py-5 text-center border-r font-semibold">Vendredi</th>
                    <th class="px-4 py-5 text-center font-semibold">Samedi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @php
                    $heures = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];
                    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                @endphp

                @foreach($heures as $heure)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-5 font-medium border-r bg-gray-50">
                        {{ $heure }} - {{ substr($heure, 0, 2) + 1 }}:00
                    </td>
                    
                    @foreach($jours as $jour)
                        @php
                            $creneau = $emplois->where('jour', $jour)
                                              ->where('heure_debut', '<=', $heure.':00')
                                              ->where('heure_fin', '>', $heure.':00')
                                              ->first();
                        @endphp
                        
                        <td class="px-4 py-5 border-r min-h-[78px] align-top {{ $creneau ? 'bg-blue-50' : '' }}">
                            @if($creneau)
                                <div>
                                    <p class="font-semibold text-blue-700 text-sm">
                                        {{ $creneau->cours->matiere->nom ?? '—' }}
                                    </p>
                                    <p class="text-xs text-gray-600">
                                        {{ $creneau->cours->professeur->user->name ?? '—' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $creneau->cours->salle->nom ?? '—' }}
                                    </p>
                                </div>
                            @else
                                <span class="text-gray-300 text-xs">—</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection