@extends('layouts.etudiant')

@section('title', 'Mon Espace - EduGest')

@section('etudiant-content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-gray-800">Bonjour, {{ auth()->user()->name }}</h1>
        <p class="text-gray-600 mt-2">Bienvenue dans ton espace étudiant</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-3xl shadow p-8">
            <h3 class="text-xl font-semibold mb-6 flex items-center gap-3">
                <i class="fas fa-clipboard-list text-blue-600"></i> Mes Dernières Notes
            </h3>
            @if($notes->count() > 0)
                <div class="space-y-4">
                    @foreach($notes->take(5) as $note)
                    <div class="flex justify-between items-center border-b pb-4">
                        <div>
                            <p class="font-medium">{{ $note->cours->matiere->nom }}</p>
                            <p class="text-sm text-gray-500">{{ $note->type }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $note->note }}
                            </span>
                            <span class="text-gray-400">/20</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 py-12 text-center">Aucune note disponible pour le moment</p>
            @endif
        </div>

        <div class="bg-white rounded-3xl shadow p-8">
            <h3 class="text-xl font-semibold mb-6 flex items-center gap-3">
                <i class="fas fa-calendar-alt text-amber-600"></i> Emploi du Temps
            </h3>
            @if($emplois->count() > 0)
                <div class="space-y-4">
                    @foreach($emplois->take(5) as $emp)
                    <div class="flex justify-between items-center p-4 bg-gray-50 rounded-2xl">
                        <div>
                            <p class="font-medium">{{ $emp->jour }}</p>
                            <p class="text-sm text-gray-600">{{ $emp->heure_debut }} - {{ $emp->heure_fin }}</p>
                        </div>
                        <div class="text-right">
                            <p>{{ $emp->cours->matiere->nom }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 py-12 text-center">Aucun cours programmé</p>
            @endif
        </div>
    </div>
</div>
@endsection
