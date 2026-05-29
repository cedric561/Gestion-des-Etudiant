@extends('layouts.admin')

@section('title', "Emploi du Temps - $classe->nom")

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Emploi du Temps
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                {{ $classe->nom }} • {{ $classe->filiere->nom ?? '' }}
            </p>
        </div>

        <a href="{{ route('admin.emplois.create') }}"
           class="bg-[#243f73] hover:bg-[#1e3560] text-white px-5 py-3 rounded-xl flex items-center gap-2 transition shadow-sm">
            <i class="fas fa-plus"></i>
            Ajouter un créneau
        </a>

    </div>

    <!-- GRID -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- HEADER DAYS -->
        <div class="grid grid-cols-7 bg-gray-50 border-b text-xs font-semibold text-gray-600">
            <div class="p-4 border-r">Heure</div>
            <div class="p-4 text-center border-r">Lundi</div>
            <div class="p-4 text-center border-r">Mardi</div>
            <div class="p-4 text-center border-r">Mercredi</div>
            <div class="p-4 text-center border-r">Jeudi</div>
            <div class="p-4 text-center border-r">Vendredi</div>
            <div class="p-4 text-center">Samedi</div>
        </div>

        @php
            $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
            $heures = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00'];
        @endphp

        <!-- BODY -->
        @foreach($heures as $heure)
            <div class="grid grid-cols-7 border-b hover:bg-gray-50 transition">

                <!-- HEURE -->
                <div class="p-4 border-r bg-gray-50 text-sm font-semibold text-gray-700">
                    {{ $heure }} - {{ date('H:i', strtotime($heure . ' +1 hour')) }}
                </div>

                <!-- DAYS -->
                @foreach($jours as $jour)

                    @php
                        $creneau = $emplois->where('jour', $jour)
                            ->first(function ($e) use ($heure) {
                                return $e->heure_debut <= $heure.':00'
                                    && $e->heure_fin > $heure.':00';
                            });
                    @endphp

                    <div class="p-2 border-r min-h-[90px]">

                        @if($creneau)
                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 hover:shadow-sm transition">

                                <p class="text-sm font-semibold text-[#243f73]">
                                    {{ $creneau->cours->matiere->nom ?? '—' }}
                                </p>

                                <div class="mt-2 space-y-1 text-[11px] text-gray-600">

                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-person text-gray-400"></i>
                                        {{ $creneau->cours->professeur->user->name ?? '—' }}
                                    </div>

                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-geo-alt text-gray-400"></i>
                                        {{ $creneau->cours->salle->nom ?? '—' }}
                                    </div>

                                </div>

                            </div>
                        @else
                            <div class="h-full flex items-center justify-center text-gray-300 text-xs">
                                —
                            </div>
                        @endif

                    </div>

                @endforeach

            </div>
        @endforeach

    </div>

</div>
@endsection
