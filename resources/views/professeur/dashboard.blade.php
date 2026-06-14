@extends('layouts.professeur')

@section('title', 'Dashboard Professeur - MonEcole')

@section('prof-content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-800">
                Tableau de bord
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Aperçu de votre activité pédagogique
            </p>
        </div>

        <div class="text-sm text-right">
            <p class="text-gray-500">Année académique</p>
            <p class="font-semibold text-gray-800">
                {{ \App\Models\AnneeAcademique::where('active', true)->first()?->libelle ?? 'Non définie' }}
            </p>
        </div>

    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        {{-- COURS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Mes cours</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">
                        {{ $cours->count() }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-book"></i>
                </div>

            </div>

        </div>

        {{-- CLASSES --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Classes</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">
                        {{ $cours->pluck('classe_id')->unique()->count() }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fas fa-users"></i>
                </div>

            </div>

        </div>

        {{-- ETUDIANTS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Étudiants</p>
                    <p class="text-2xl font-bold text-violet-600 mt-1">
                        {{ $totalEtudiants ?? 0 }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                    <i class="fas fa-user-graduate"></i>
                </div>

            </div>

        </div>

        {{-- COURS SEMAINE --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Cette semaine</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">
                        {{ $emplois->count() }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-calendar-alt"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- CONTENT GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- COURS --}}
        <div class="lg:col-span-7 bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

            <h3 class="text-sm font-semibold text-gray-800 mb-5">
                Mes cours
            </h3>

            @if($cours->count() > 0)

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    @foreach($cours as $c)

                        <div class="p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/20 transition">

                            <p class="font-semibold text-gray-800">
                                {{ $c->matiere->nom }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $c->classe->nom }}
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                Salle : {{ $c->salle->nom ?? 'Non assignée' }}
                            </p>

                        </div>

                    @endforeach

                </div>

            @else

                <p class="text-sm text-gray-500 text-center py-10">
                    Aucun cours assigné
                </p>

            @endif

        </div>

        {{-- EMPLOI DU TEMPS --}}
        <div class="lg:col-span-5 bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

            <h3 class="text-sm font-semibold text-gray-800 mb-5">
                Emploi du temps
            </h3>

            @if($emplois->count() > 0)

                <div class="space-y-3">

                    @foreach($emplois as $emp)
    <div class="bg-white rounded-3xl p-6 shadow-sm">
        <h3 class="font-semibold">{{ $emp->titre ?? 'Emploi du Temps' }}</h3>
        <p class="text-sm text-gray-500">{{ $emp->classe->nom ?? '—' }}</p>

        <div class="mt-4 space-y-3">
            @foreach($emp->creneaux as $creneau)
                <div class="flex justify-between items-center border-l-4 border-blue-500 pl-4">
                    <div>
                        <p class="font-medium">{{ $creneau->jour }}</p>
                        <p class="text-sm text-gray-600">{{ $creneau->heure_debut }} - {{ $creneau->heure_fin }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium">{{ $creneau->matiere->nom ?? 'Matière inconnue' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach

                </div>

            @else

                <p class="text-sm text-gray-500 text-center py-10">
                    Aucun cours programmé
                </p>

            @endif

        </div>

    </div>

    {{-- ACTIONS --}}
    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">

        <a href="{{ route('professeur.notes.create') }}"
           class="flex-1 max-w-xs bg-blue-600 hover:bg-blue-700 text-white
                  py-4 rounded-xl text-center font-medium shadow-sm transition">

            📝 Ajouter une note

        </a>

        <a href="{{ route('professeur.etudiants.index') }}"
           class="flex-1 max-w-xs bg-white border border-gray-200 hover:bg-gray-50
                  py-4 rounded-xl text-center font-medium text-gray-700 transition">

            👥 Mes étudiants

        </a>

    </div>

</div>
@endsection
