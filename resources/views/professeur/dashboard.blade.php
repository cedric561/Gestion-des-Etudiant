@extends('layouts.professeur')

@section('title', 'Dashboard Professeur - MonEcole')

@section('prof-content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-800">Tableau de bord</h1>
            <p class="text-sm text-gray-500 mt-1">Aperçu de votre activité pédagogique</p>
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

        {{-- MES CLASSES --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500">Mes classes</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">
                        {{ $cours->pluck('classe_id')->unique()->count() ?? 0 }}
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>

        {{-- TOTAL ÉVALUATIONS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total évaluations</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">
                        {{ $evaluations->count() }}
                    </p>


                </div>
                <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>

        {{-- ÉTUDIANTS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500">Étudiants</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalEtudiants ?? 0 }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        {{-- ÉVALUATIONS PUBLIÉES --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500"> Evaluation Publiées</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $evaluations->where('is_published', true)->count() }}</p>

                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- CONTENT GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- MES COURS (gardé tel quel car c'est utile) --}}
        <div class="lg:col-span-7 bg-white border border-gray-100 rounded-2xl shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-5">Mes cours</h3>
            @if($cours->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($cours->take(4) as $c)
                        <div class="p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/20 transition">
                            <p class="font-semibold text-gray-800">{{ $c->matiere->nom }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $c->classe->nom }}</p>
                            <p class="text-xs text-gray-400 mt-2">Salle : {{ $c->salle->nom ?? 'Non assignée' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 text-center py-10">Aucun cours assigné</p>
            @endif
        </div>

        {{-- EMPLOI DU TEMPS --}}
        <div class="lg:col-span-5 bg-white border border-gray-100 rounded-2xl shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-5">Emploi du Temps</h3>
            @if($emplois->count() > 0)
                <div class="space-y-4">
                    @foreach($emplois->take(3) as $creneau)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                            <div>
                                <p class="font-medium">{{ $creneau->jour }}</p>
                                <p class="text-sm text-gray-600">{{ $creneau->heure_debut }} - {{ $creneau->heure_fin }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">{{ $creneau->matiere->nom ?? '—' }}</p>
                                <p class="text-xs text-gray-500">{{ $creneau->salle->nom ?? '—' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 text-center py-10">Aucun créneau programmé</p>
            @endif
        </div>

    </div>

</div>
@endsection
