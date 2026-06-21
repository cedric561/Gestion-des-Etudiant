@extends('layouts.etudiant')

@section('title', 'Mon Espace - MonEcole')

@section('etudiant-content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->
    <div class="mb-10">

        <h1 class="text-3xl font-bold text-slate-900">
            Bonjour,
            <span class="text-slate-700">
                {{ auth()->user()->name }}
            </span>
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Voici un aperçu clair de votre semestre académique.
        </p>

    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">

        <!-- NOTES -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Notes</p>
                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $notes->count() }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center">
                    <i class="bi bi-journal-check text-lg text-slate-700"></i>
                </div>

            </div>

        </div>

        <!-- MOYENNE -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Moyenne générale</p>
                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $notes->count() > 0 ? number_format($notes->avg('note'), 1) : '—' }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="bi bi-graph-up text-lg text-emerald-600"></i>
                </div>

            </div>

        </div>

        <!-- MATIÈRES -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">Matières</p>
                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $matieresCount ?? 0 }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                    <i class="bi bi-book text-lg text-amber-600"></i>
                </div>

            </div>

        </div>

        <!-- PROCHAIN COURS -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div class="min-w-0">

                    <p class="text-sm text-slate-500">Prochain cours</p>

                    @if($prochainCours)

                        <p class="text-lg font-semibold text-slate-900 mt-2 truncate">
                            {{ $prochainCours->matiere->nom ?? '—' }}
                        </p>

                        <p class="text-sm text-slate-500">
                            {{ $prochainCours->jour }} • {{ $prochainCours->heure_debut }}
                        </p>

                    @else

                        <p class="text-sm text-slate-400 mt-2">
                            Aucun cours programmé
                        </p>

                    @endif

                </div>

                <div class="w-12 h-12 rounded-xl bg-violet-50 flex items-center justify-center">
                    <i class="bi bi-clock text-lg text-violet-600"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- MAIN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- NOTES -->
        <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm p-6">

            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-semibold text-slate-900">
                    Dernières Notes
                </h3>

                <a href="{{ route('etudiant.notes.index') }}"
                   class="text-slate-700 text-sm font-medium hover:text-slate-900">
                    Voir tout
                </a>
            </div>

            @if($notes->count() > 0)

                <div class="space-y-4">

                    @foreach($notes->take(5) as $note)

                        <div class="flex justify-between items-center py-3 border-b border-slate-100 last:border-0">

                            <div>
                                <p class="font-medium text-slate-900">
                                    {{ $note->evaluation->cours->matiere->nom ?? 'Matière' }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $note->evaluation->titre ?? $note->type }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-lg text-sm font-semibold
                                {{ $note->note >= 10
                                    ? 'bg-emerald-50 text-emerald-700'
                                    : 'bg-rose-50 text-rose-600' }}">
                                {{ number_format($note->note, 1) }}/20
                            </span>

                        </div>

                    @endforeach

                </div>

            @else

                <p class="text-center text-slate-400 py-10">
                    Aucune note disponible.
                </p>

            @endif

        </div>

        <!-- EMPLOI DU TEMPS -->
        <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm p-6">

            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-semibold text-slate-900">
                    Emploi du Temps
                </h3>

                <a href="{{ route('etudiant.emploi.index') }}"
                   class="text-slate-700 text-sm font-medium hover:text-slate-900">
                    Voir tout
                </a>
            </div>

            @if($creneaux->count() > 0)

                <div class="space-y-3">

                    @foreach($creneaux->take(4) as $emp)

                        <div class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl hover:bg-slate-50 transition">

                            <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center font-semibold text-xs">
                                {{ substr($emp->jour, 0, 3) }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-slate-900 truncate">
                                    {{ $emp->matiere->nom }}
                                </p>

                                <p class="text-sm text-slate-500 truncate">
                                    {{ $emp->salle->nom ?? 'Salle non assignée' }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-sm font-medium text-slate-700">
                                    {{ $emp->heure_debut }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $emp->heure_fin }}
                                </p>
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <p class="text-center text-slate-400 py-10">
                    Aucun cours programmé.
                </p>

            @endif

        </div>

    </div>

</div>

@endsection
