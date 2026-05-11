@extends('layouts.professeur')

@section('title', 'Dashboard Professeur - EduGest')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    <!-- En-tête -->
    <div class="flex justify-between items-start mb-10">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">Bonjour, {{ auth()->user()->name }}</h1>
            <p class="text-gray-600 mt-2 text-lg">Voici un aperçu de votre semaine</p>
        </div>
        <div class="text-right">
            <span class="text-sm text-gray-500">Année Académique</span>
            <p class="font-semibold text-lg">{{ \App\Models\AnneeAcademique::where('active', true)->first()?->libelle ?? 'Non définie' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Statistiques -->
        <div class="lg:col-span-12 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-3xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Mes Cours</p>
                        <p class="text-4xl font-bold text-blue-600 mt-1">{{ $cours->count() }}</p>
                    </div>
                    <i class="fas fa-book text-4xl text-blue-100"></i>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Classes</p>
                        <p class="text-4xl font-bold text-green-600 mt-1">{{ $cours->pluck('classe_id')->unique()->count() }}</p>
                    </div>
                    <i class="fas fa-users text-4xl text-green-100"></i>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Étudiants</p>
                        <p class="text-4xl font-bold text-amber-600 mt-1">{{ $etudiants_count ?? 0 }}</p>
                    </div>
                    <i class="fas fa-user-graduate text-4xl text-amber-100"></i>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Cours cette semaine</p>
                        <p class="text-4xl font-bold text-purple-600 mt-1">{{ $emplois->count() }}</p>
                    </div>
                    <i class="fas fa-calendar-alt text-4xl text-purple-100"></i>
                </div>
            </div>
        </div>

        <!-- Mes Cours -->
        <div class="lg:col-span-7 bg-white rounded-3xl shadow p-8">
            <h3 class="text-xl font-semibold mb-6 flex items-center gap-3">
                <i class="fas fa-book"></i> Mes Cours Actuels
            </h3>
            @if($cours->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($cours as $c)
                    <div class="border border-gray-100 rounded-2xl p-5 hover:border-blue-200 transition">
                        <div class="font-semibold text-lg">{{ $c->matiere->nom }}</div>
                        <div class="text-gray-600">{{ $c->classe->nom }}</div>
                        <div class="text-sm text-gray-500 mt-2">
                            Salle : {{ $c->salle->nom ?? 'Non assignée' }}
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 py-12 text-center">Aucun cours assigné pour cette année académique.</p>
            @endif
        </div>

        <!-- Emploi du Temps -->
        <div class="lg:col-span-5 bg-white rounded-3xl shadow p-8">
            <h3 class="text-xl font-semibold mb-6 flex items-center gap-3">
                <i class="fas fa-clock"></i> Emploi du Temps
            </h3>
            @if($emplois->count() > 0)
                <div class="space-y-4">
                    @foreach($emplois->take(6) as $emp)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center font-bold">
                                {{ substr($emp->jour, 0, 2) }}
                            </div>
                            <div>
                                <p class="font-medium">{{ $emp->jour }}</p>
                                <p class="text-sm text-gray-500">{{ $emp->heure_debut }} - {{ $emp->heure_fin }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium">{{ $emp->cours->matiere->nom }}</p>
                            <p class="text-sm text-gray-600">{{ $emp->cours->classe->nom }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 py-12 text-center">Aucun cours programmé cette semaine.</p>
            @endif
        </div>
    </div>

    <!-- Boutons d'action rapides -->
    <div class="mt-12 flex flex-wrap gap-4 justify-center">
        <a href="{{ route('professeur.notes.create') }}"
           class="flex-1 max-w-xs bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-5 rounded-2xl text-center font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
            📝 Ajouter une Note
        </a>
        <a href="{{ route('professeur.etudiants.index') }}"
           class="flex-1 max-w-xs bg-white border border-gray-300 py-5 rounded-2xl text-center font-semibold hover:bg-gray-50 transition">
            👥 Voir tous mes Étudiants
        </a>
    </div>
</div>
@endsection
