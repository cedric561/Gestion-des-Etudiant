@extends('layouts.professeur')

@section('title', 'Dashboard Professeur - EduGest')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Bienvenue, {{ auth()->user()->name }}</h1>
        <p class="text-gray-600">Voici votre espace de gestion</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Mes Cours -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                <i class="fas fa-book text-blue-600"></i> Mes Cours
            </h3>
            @if($cours->count() > 0)
                <ul class="space-y-3">
                    @foreach($cours as $c)
                    <li class="flex justify-between items-center border-b pb-3">
                        <div>
                            <span class="font-medium">{{ $c->matiere->nom }}</span><br>
                            <small class="text-gray-500">{{ $c->classe->nom }}</small>
                        </div>
                    </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 py-6">Aucun cours assigné</p>
            @endif
        </div>

        <!-- Emploi du Temps -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                <i class="fas fa-calendar-alt text-amber-600"></i> Emploi du Temps
            </h3>
            @if($emplois->count() > 0)
                <div class="space-y-4">
                    @foreach($emplois->take(5) as $emp)
                    <div class="flex justify-between">
                        <div>
                            <span class="font-medium">{{ $emp->jour }}</span><br>
                            <span class="text-sm text-gray-600">{{ $emp->heure_debut }} - {{ $emp->heure_fin }}</span>
                        </div>
                        <div class="text-right">
                            <div class="text-sm">{{ $emp->cours->matiere->nom }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 py-6">Aucun cours programmé</p>
            @endif
        </div>

        <!-- Action Rapide -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold text-lg mb-6">Actions Rapides</h3>
            <a href="{{ route('professeur.notes.create') }}"
               class="block w-full text-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 rounded-2xl font-medium hover:from-blue-700 hover:to-indigo-700 mb-4">
                📝 Ajouter des Notes
            </a>
        </div>
    </div>
</div>
@endsection
