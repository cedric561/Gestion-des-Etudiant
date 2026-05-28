@extends('layouts.etudiant')

@section('title', 'Mon Espace - MonEcole')

@section('etudiant-content')
<div class="max-w-7xl mx-auto px-4">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-5xl font-bold text-gray-800">
            Bonjour, <span class="text-blue-600">{{ auth()->user()->name }}</span> 👋
        </h1>
        <p class="text-xl text-gray-600 mt-3">Voici un aperçu de ton semestre</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <!-- Notes ce semestre -->
        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Notes ce semestre</p>
                    <p class="text-5xl font-bold text-emerald-600 mt-3">{{ $notes->count() }}</p>
                </div>
                <i class="fas fa-clipboard-list text-5xl text-emerald-100"></i>
            </div>
        </div>

        <!-- Moyenne Générale (si disponible) -->
        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Moyenne Générale</p>
                    <p class="text-5xl font-bold text-blue-600 mt-3">
                        {{ $notes->count() > 0 ? number_format($notes->avg('note'), 1) : '—' }}
                    </p>
                </div>
                <i class="fas fa-chart-line text-5xl text-blue-100"></i>
            </div>
        </div>

        <!-- Nombre de Matières -->
        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Matières suivies</p>
                    <p class="text-5xl font-bold text-violet-600 mt-3">{{ $matieresCount ?? 0 }}</p>
                </div>
                <i class="fas fa-book text-5xl text-violet-100"></i>
            </div>
        </div>

        <!-- Prochain Cours -->
        <div class="bg-white rounded-3xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Prochain Cours</p>
                    @if($prochainCours)
                        <p class="text-lg font-semibold mt-3">{{ $prochainCours->cours->matiere->nom }}</p>
                        <p class="text-sm text-gray-500">{{ $prochainCours->jour }} • {{ $prochainCours->heure_debut }}</p>
                    @else
                        <p class="text-lg font-semibold mt-3 text-gray-400">Aucun cours</p>
                    @endif
                </div>
                <i class="fas fa-clock text-5xl text-amber-100"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Dernières Notes -->
        <!-- Mes Dernières Notes -->
<div class="bg-white rounded-3xl shadow p-8">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold flex items-center gap-3">
            <i class="fas fa-clipboard-list text-blue-600"></i>
            Mes Dernières Notes
        </h3>
        <a href="{{ route('etudiant.notes.index') }}" class="text-blue-600 hover:underline text-sm font-medium">
            Voir tout →
        </a>
    </div>

    @if($notes->count() > 0)
        <div class="space-y-5">
            @foreach($notes->take(5) as $note)
            <div class="flex justify-between items-center border-b pb-5 last:border-0 last:pb-0">
                <div>
                    <p class="font-semibold">
                        {{ $note->cours->matiere->nom ?? 'Matière supprimée' }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $note->type ?? '—' }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-3xl font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $note->note }}
                    </span>
                    <span class="text-gray-400">/20</span>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500 py-16 text-center">Aucune note disponible pour le moment.</p>
    @endif
</div>
        <!-- Emploi du Temps -->
        <div class="bg-white rounded-3xl shadow p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-semibold flex items-center gap-3">
                    <i class="fas fa-calendar-alt text-amber-600"></i>
                    Emploi du Temps
                </h3>
                <a href="{{ route('etudiant.emploi.index') }}" class="text-amber-600 hover:underline text-sm font-medium">
                    Voir tout →
                </a>
            </div>
            @if($emplois->count() > 0)
                <div class="space-y-4">
                    @foreach($emplois->take(5) as $emp)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                        <div class="w-20 text-center">
                            <p class="text-sm font-medium text-gray-500">{{ $emp->jour }}</p>
                            <p class="text-lg font-bold">{{ $emp->heure_debut }}</p>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold">{{ $emp->cours->matiere->nom }}</p>
                            <p class="text-sm text-gray-600">{{ $emp->cours->classe->nom ?? '' }}</p>
                        </div>
                        <div class="text-right text-sm">
                            <p class="text-gray-500">{{ $emp->heure_fin }}</p>
                            <p class="text-xs text-gray-400">{{ $emp->cours->salle->nom ?? '—' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 py-16 text-center">Aucun cours programmé cette semaine.</p>
            @endif
        </div>
    </div>
</div>
@endsection
