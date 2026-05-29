@extends('layouts.etudiant')

@section('title', 'Mon Espace - MonEcole')

@section('etudiant-content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900">
            Bonjour, <span class="text-[#243f73]">{{ auth()->user()->name }}</span> 👋
        </h1>
        <p class="text-gray-500 mt-2 text-lg">
            Voici un aperçu clair de ton activité académique
        </p>
    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <!-- Notes -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <p class="text-sm text-gray-500">Notes ce semestre</p>
            <div class="flex items-end justify-between mt-4">
                <h2 class="text-4xl font-bold text-emerald-600">{{ $notes->count() }}</h2>
                <i class="bi bi-journal-check text-4xl text-emerald-100"></i>
            </div>
        </div>

        <!-- Moyenne -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <p class="text-sm text-gray-500">Moyenne générale</p>
            <div class="flex items-end justify-between mt-4">
                <h2 class="text-4xl font-bold text-blue-600">
                    {{ $notes->count() > 0 ? number_format($notes->avg('note'), 1) : '—' }}
                </h2>
                <i class="bi bi-graph-up text-4xl text-blue-100"></i>
            </div>
        </div>

        <!-- Matières -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <p class="text-sm text-gray-500">Matières suivies</p>
            <div class="flex items-end justify-between mt-4">
                <h2 class="text-4xl font-bold text-violet-600">{{ $matieresCount ?? 0 }}</h2>
                <i class="bi bi-book text-4xl text-violet-100"></i>
            </div>
        </div>

        <!-- Prochain cours -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
            <p class="text-sm text-gray-500">Prochain cours</p>

            <div class="mt-4">
                @if($prochainCours)
                    <p class="font-semibold text-gray-900">
                        {{ $prochainCours->cours->matiere->nom }}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $prochainCours->jour }} • {{ $prochainCours->heure_debut }}
                    </p>
                @else
                    <p class="text-gray-400">Aucun cours</p>
                @endif
            </div>
        </div>

    </div>

    <!-- CONTENT GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- NOTES -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold flex items-center gap-2">
                    <i class="bi bi-journal-text text-[#243f73]"></i>
                    Mes dernières notes
                </h3>

                <a href="{{ route('etudiant.notes.index') }}"
                   class="text-[#243f73] text-sm font-medium hover:underline">
                    Voir tout →
                </a>
            </div>

            @if($notes->count() > 0)
                <div class="space-y-4">
                    @foreach($notes->take(5) as $note)
                        <div class="flex justify-between items-center py-3 border-b last:border-0">

                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ $note->cours->matiere->nom ?? 'Matière supprimée' }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $note->type ?? 'Évaluation' }}
                                </p>
                            </div>

                            <div class="text-right">
                                <span class="text-2xl font-bold
                                    {{ $note->note >= 10 ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $note->note }}
                                </span>
                                <span class="text-gray-400">/20</span>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-400 py-10">
                    Aucune note disponible
                </p>
            @endif

        </div>

        <!-- EMPLOI DU TEMPS -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold flex items-center gap-2">
                    <i class="bi bi-calendar-week text-[#243f73]"></i>
                    Emploi du temps
                </h3>

                <a href="{{ route('etudiant.emploi.index') }}"
                   class="text-[#243f73] text-sm font-medium hover:underline">
                    Voir tout →
                </a>
            </div>

            @if($emplois->count() > 0)
                <div class="space-y-4">
                    @foreach($emplois->take(5) as $emp)

                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">

                            <div class="w-20 text-center">
                                <p class="text-xs text-gray-500">{{ $emp->jour }}</p>
                                <p class="font-bold text-gray-900">{{ $emp->heure_debut }}</p>
                            </div>

                            <div class="flex-1 px-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $emp->cours->matiere->nom }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $emp->cours->classe->nom ?? '' }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-sm text-gray-500">{{ $emp->heure_fin }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $emp->cours->salle->nom ?? '—' }}
                                </p>
                            </div>

                        </div>

                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-400 py-10">
                    Aucun cours programmé
                </p>
            @endif

        </div>

    </div>

</div>
@endsection
