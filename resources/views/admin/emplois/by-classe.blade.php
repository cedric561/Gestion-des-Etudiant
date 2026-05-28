@extends('layouts.admin')

@section('title', "Emploi du Temps - $classe->nom ")

@section('admin-content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Emploi du Temps</h1>
            <p class=" fw-bold text-blue-400">{{ $classe->nom }} • {{ $classe->filiere->nom ?? '' }}</p>
        </div>

        <a href="{{ route('admin.emplois.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl flex items-center gap-2 font-medium">
            <i class="fas fa-plus"></i> Ajouter un Créneau
        </a>
    </div>

    <!-- Tableau Hebdomadaire en Grille -->
    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-5 text-left w-28 border-r">Heure</th>
                    <th class="px-4 py-5 text-center border-r">Lundi</th>
                    <th class="px-4 py-5 text-center border-r">Mardi</th>
                    <th class="px-4 py-5 text-center border-r">Mercredi</th>
                    <th class="px-4 py-5 text-center border-r">Jeudi</th>
                    <th class="px-4 py-5 text-center border-r">Vendredi</th>
                    <th class="px-4 py-5 text-center">Samedi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @php
                    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                    $heures = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];
                @endphp

                @foreach($heures as $heure)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-4 font-medium border-r bg-gray-50">{{ $heure }} - {{ substr($heure, 0, 2) + 1 }}:00</td>

                    @foreach($jours as $jour)
                        @php
                            $creneau = $emplois->where('jour', $jour)
                                              ->where('heure_debut', '<=', $heure.':00')
                                              ->where('heure_fin', '>', $heure.':00')
                                              ->first();
                        @endphp

                        <td class="px-4 py-4 border-r min-h-[85px] align-top {{ $creneau ? 'bg-blue-50' : '' }}">
                            @if($creneau)
                                <div class="text-xs">
                                    <p class="font-semibold text-blue-700">{{ $creneau->cours->matiere->nom ?? '—' }}</p>
                                    <p class="text-gray-600 text-[10px]">
                                        {{ $creneau->cours->professeur->user->name ?? '—' }}
                                    </p>
                                    <p class="text-gray-500 text-[10px]">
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
