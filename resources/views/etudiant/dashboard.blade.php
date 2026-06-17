@extends('layouts.etudiant')

@section('title', 'Mon Espace - MonEcole')

@section('etudiant-content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-slate-900">
            Bonjour, <span class="text-[#243f73]">{{ auth()->user()->name }}</span> 👋
        </h1>
        <p class="mt-2 text-slate-600">
            Voici un aperçu clair de ton semestre académique.
        </p>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Notes ce semestre</p>
                    <p class="text-4xl font-semibold text-slate-900 mt-3">{{ $notes->count() }}</p>
                </div>
                <i class="bi bi-journal-check text-4xl text-[#243f73]"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Moyenne générale</p>
                    <p class="text-4xl font-semibold text-slate-900 mt-3">
                        {{ $notes->count() > 0 ? number_format($notes->avg('note'), 1) : '—' }}
                    </p>
                </div>
                <i class="bi bi-graph-up text-4xl text-emerald-600"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Matières suivies</p>
                    <p class="text-4xl font-semibold text-slate-900 mt-3">{{ $matieresCount ?? 0 }}</p>
                </div>
                <i class="bi bi-book text-4xl text-amber-600"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Prochain cours</p>
                    @if($prochainCours)
                        <p class="text-lg font-semibold text-slate-900 mt-3">{{ $prochainCours->matiere->nom ?? '—' }}</p>
                        <p class="text-sm text-slate-500">{{ $prochainCours->jour }} • {{ $prochainCours->heure_debut }}</p>
                    @else
                        <p class="text-sm text-slate-400 mt-3">Aucun cours programmé</p>
                    @endif
                </div>
                <i class="bi bi-clock text-4xl text-purple-600"></i>
            </div>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Dernières Notes -->
        <div class="bg-white border border-slate-100 rounded-3xl p-7 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-slate-900">Dernières Notes</h3>
                <a href="{{ route('etudiant.notes.index') }}"
                   class="text-[#243f73] hover:underline text-sm font-medium">Voir tout →</a>
            </div>

            @if($notes->count() > 0)
                <div class="space-y-5">
                    @foreach($notes->take(5) as $note)
                    <div class="flex justify-between items-center py-3 border-b border-slate-100 last:border-0">
                        <div>
                            <p class="font-medium text-slate-900">{{ $note->evaluation->cours->matiere->nom ?? 'Matière' }}</p>
                            <p class="text-xs text-slate-500">{{ $note->evaluation->titre ?? $note->type }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-4 py-1.5 rounded-2xl text-sm font-semibold
                                {{ $note->note >= 10 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ number_format($note->note, 1) }}/20
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-slate-400 py-12">Aucune note disponible pour le moment.</p>
            @endif
        </div>

        <!-- Emploi du Temps -->
        <div class="bg-white border border-slate-100 rounded-3xl p-7 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-slate-900">Emploi du Temps</h3>
                <a href="{{ route('etudiant.emploi.index') }}"
                   class="text-[#243f73] hover:underline text-sm font-medium">Voir tout →</a>
            </div>

            @if($creneaux->count() > 0)
                <div class="space-y-4">
                    @foreach($creneaux->take(4) as $emp)
                    <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl hover:bg-slate-100 transition">
                        <div class="w-14 h-14 bg-[#243f73] text-white rounded-2xl flex items-center justify-center font-semibold text-sm">
                            {{ substr($emp->jour, 0, 3) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-900">{{ $emp->matiere->nom }}</p>
                            <p class="text-sm text-slate-500">{{ $emp->salle->nom ?? 'Salle non assignée' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-mono text-sm">{{ $emp->heure_debut }} - {{ $emp->heure_fin }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-slate-400 py-12">Aucun cours programmé cette semaine.</p>
            @endif
        </div>

    </div>

</div>
@endsection
