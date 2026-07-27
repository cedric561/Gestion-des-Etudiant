@extends('layouts.professeur')

@section('title', "Étudiants - E-School")

@section('prof-content')

<style>
    .tab-btn { transition: all .18s cubic-bezier(.4,0,.2,1); }
    .tab-btn.active { background: #fff; color: #1e293b; box-shadow: 0 1px 4px 0 rgba(0,0,0,.08), 0 0 0 1px rgba(0,0,0,.06); }
    .tab-btn:not(.active) { color: #64748b; }
    .tab-btn:not(.active):hover { color: #1e293b; background: rgba(255,255,255,.5); }

    .student-row { transition: background .12s; }
    .student-row:hover { background: #f8fafc; }

    .eval-row { transition: background .12s; }
    .eval-row:hover { background: #f8fafc; }

    .avatar-ring { box-shadow: 0 0 0 2px #fff, 0 0 0 3.5px #e0e7ff; }

    .search-input:focus { box-shadow: 0 0 0 3px rgba(99,102,241,.12); }

    .btn-primary {
        background: #1e293b;
        transition: background .15s, box-shadow .15s, transform .1s;
    }
    .btn-primary:hover {
        background: #0f172a;
        box-shadow: 0 4px 12px rgba(15,23,42,.22);
        transform: translateY(-1px);
    }
    .btn-primary:active { transform: translateY(0); }
    .btn-primary:disabled { opacity: .6; cursor: not-allowed; transform: none; box-shadow: none; }

    .card { border: 1px solid #e8ecf0; }

    .status-dot { display: inline-block; width: 6px; height: 6px; border-radius: 9999px; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    .tab-content:not(.hidden) { animation: fadeIn .2s ease; }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    {{-- ═══════════════════════════════════════════════
         HEADER — classe premium
    ═══════════════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-2xl bg-white card shadow-sm">

        {{-- Accent visuel bg --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full"
                 style="background:radial-gradient(circle, rgba(99,102,241,.10) 0%, transparent 70%)"></div>

        </div>

        <div class="relative px-7 py-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">

            {{-- LEFT --}}
            <div class="flex items-start gap-5">

                {{-- Icon --}}
                <div class="shrink-0 w-12 h-12 rounded-xl flex items-center justify-center shadow-inner"
                     style="background:linear-gradient(135deg,#6366f1,#818cf8)">
                    <i class="fas fa-school text-white text-base"></i>
                </div>

                {{-- Infos --}}
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-xl font-bold text-slate-900 tracking-tight">{{ $classe->nom }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $etudiants->count() }} étudiants
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-0.5">{{ $classe->filiere->nom ?? 'Filière non définie' }}</p>
                </div>

            </div>

            {{-- RIGHT — actions --}}
            <div class="flex items-center gap-3 shrink-0">

                <a href="{{ route('professeur.etudiants.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-medium text-slate-600 transition shadow-xs">
                    <i class="fas fa-arrow-left text-xs text-slate-400"></i>
                    Retour aux classes
                </a>

            </div>

        </div>

        {{-- ─── TABS navigation ─── --}}
        <div class="relative border-t border-slate-100 px-7 py-3">
            <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100">

                <button data-tab="etudiants"
                        class="tab-btn active inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-user-graduate text-xs opacity-70"></i>
                    Étudiants
                    <span class="ml-0.5 px-1.5 py-0.5 text-[10px] rounded-full font-bold bg-indigo-100 text-indigo-700">
                        {{ $etudiants->count() }}
                    </span>
                </button>

                <button data-tab="evaluations"
                        class="tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-file-signature text-xs opacity-70"></i>
                    Évaluations
                    <span class="ml-0.5 px-1.5 py-0.5 text-[10px] rounded-full font-bold bg-slate-200 text-slate-600">
                        {{ $evaluations->count() }}
                    </span>
                </button>

                <button data-tab="notes"
                        class="tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-chart-line text-xs opacity-70"></i>
                    Notes
                </button>

            </div>
        </div>

    </div>


    {{-- ═══════════════════════════════════════════════
         TAB — Étudiants
    ═══════════════════════════════════════════════ --}}
    <div id="tab-etudiants" class="tab-content">

        @if($etudiants->count() > 0)

        <div class="bg-white card rounded-2xl shadow-sm overflow-hidden">

            {{-- Toolbar --}}
            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                <div>
                    <p class="text-sm font-semibold text-slate-800">Liste des étudiants</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $etudiants->count() }} membres inscrits dans cette classe</p>
                </div>

                {{-- Recherche live --}}
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    <input id="search-etudiants"
                           type="text"
                           placeholder="Rechercher un étudiant…"
                           class="search-input w-full sm:w-60 pl-8 pr-4 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400 outline-none focus:border-indigo-300 transition">
                </div>

            </div>

            {{-- Table --}}
            <table class="w-full">

                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60">
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Étudiant</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Email</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Filière</th>
                    </tr>
                </thead>

                <tbody id="student-list" class="divide-y divide-slate-50">

                    @foreach($etudiants as $etudiant)
                    <tr class="student-row" data-name="{{ strtolower($etudiant->user->name) }}">

                        {{-- Avatar + Infos --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3.5">

                                <div class="avatar-ring w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                            bg-indigo-100 text-indigo-700">
                                    {{ strtoupper(substr($etudiant->user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $etudiant->user->name }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ $etudiant->matricule }}</p>
                                </div>

                            </div>
                        </td>

                        {{-- Email --}}
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $etudiant->user->email }}</td>

                        {{-- Filière --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">
                                {{ $etudiant->filiere->nom ?? '—' }}
                            </span>
                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

            {{-- Empty search state --}}
            <div id="search-empty" class="hidden px-6 py-12 text-center">
                <p class="text-sm text-slate-400">Aucun résultat pour cette recherche.</p>
            </div>

        </div>

        @else

        {{-- Empty state --}}
        <div class="bg-white card rounded-2xl shadow-sm p-16 flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mb-4">
                <i class="fas fa-user-graduate text-slate-400"></i>
            </div>
            <h3 class="text-sm font-semibold text-slate-800">Aucun étudiant</h3>
            <p class="text-sm text-slate-400 mt-1 max-w-xs">Aucun étudiant n'est encore inscrit dans cette classe.</p>
        </div>

        @endif

    </div>


    {{-- ═══════════════════════════════════════════════
         TAB — Évaluations
    ═══════════════════════════════════════════════ --}}
    <div id="tab-evaluations" class="tab-content hidden">

        @if($evaluations->count() > 0)

        <div class="bg-white card rounded-2xl shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Évaluations de la classe</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $evaluations->count() }} évaluation(s) enregistrée(s)</p>
                </div>
                <button onclick="showCreateEvaluationModal()"
                        class="btn-primary inline-flex items-center gap-2 px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm">
                    <i class="fas fa-plus text-[10px]"></i>
                    Créer une évaluation
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">

                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/60">
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Évaluation</th>
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Matière</th>
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Type</th>
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Semestre</th>
                            <th class="px-6 py-3 text-center text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Statut</th>
                            <th class="px-6 py-3 text-right text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-50">

                        @foreach($evaluations as $evaluation)

                        @php
                            $title    = $evaluation->titre ?? 'E';
                            $initial  = strtoupper(substr($title, 0, 1));
                            $palettes = [
                                ['bg-violet-50 text-violet-700','border-violet-200'],
                                ['bg-sky-50 text-sky-700','border-sky-200'],
                                ['bg-emerald-50 text-emerald-700','border-emerald-200'],
                                ['bg-amber-50 text-amber-700','border-amber-200'],
                                ['bg-rose-50 text-rose-700','border-rose-200'],
                                ['bg-teal-50 text-teal-700','border-teal-200'],
                                ['bg-indigo-50 text-indigo-700','border-indigo-200'],
                            ];
                            $p = $palettes[abs(crc32($title)) % count($palettes)];
                        @endphp

                        <tr class="eval-row">

                            {{-- Titre + avatar initial --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold shrink-0 border {{ $p[0] }} {{ $p[1] }}">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $evaluation->titre }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Évaluation académique</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Matière --}}
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $evaluation->cours->matiere->nom ?? '—' }}
                            </td>

                            {{-- Type --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">
                                    {{ $evaluation->type }}
                                </span>
                            </td>

                            {{-- Semestre --}}
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $evaluation->semestre }}</td>

                            {{-- Statut --}}
                            <td class="px-6 py-4 text-center">
                                @if($evaluation->is_published)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100">
                                        <span class="status-dot bg-emerald-500"></span>
                                        Publiée
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-xs font-semibold border border-amber-100">
                                        <span class="status-dot bg-amber-400"></span>
                                        Brouillon
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">



                                    <!-- Bouton Publier / Dépublier -->
                                    <form action="{{ route('professeur.evaluations.toggle-publish', $evaluation) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                title="{{ $evaluation->is_published ? 'Dépublier' : 'Publier' }}"
                                                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-xs font-medium transition shadow-sm
                                                    {{ $evaluation->is_published
                                                        ? 'bg-orange-100 text-orange-700 hover:bg-orange-200'
                                                        : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' }}">

                                            @if($evaluation->is_published)
                                                <i class="fas fa-eye-slash"></i>
                                                <span>Dépublier</span>
                                            @else
                                                <i class="fas fa-paper-plane"></i>
                                                <span>Publier</span>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Bouton Supprimer -->
                                    <form action="{{ route('professeur.evaluations.destroy', $evaluation) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Supprimer cette évaluation ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Supprimer"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-red-50 hover:border-red-200 text-slate-400 hover:text-red-500 text-xs transition">
                                            <i class="fas fa-trash-alt text-[10px]"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

        </div>

        @else

        <div class="bg-white card rounded-2xl shadow-sm p-16 flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mb-4">
                <i class="fas fa-file-alt text-slate-400"></i>
            </div>
            <h3 class="text-sm font-semibold text-slate-800">Aucune évaluation</h3>
            <p class="text-sm text-slate-400 mt-1 max-w-xs">Cette classe n'a encore aucune évaluation enregistrée.</p>
            <button onclick="showCreateEvaluationModal()"
                    class="btn-primary mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm">
                <i class="fas fa-plus text-[10px]"></i>
                Créer une évaluation
            </button>
        </div>

        @endif

    </div>


    {{-- ═══════════════════════════════════════════════
         TAB — Notes
    ═══════════════════════════════════════════════ --}}
    <div id="tab-notes" class="tab-content hidden">

        <div class="bg-white card rounded-2xl shadow-sm overflow-hidden">

            {{-- Toolbar --}}
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3 flex-wrap">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Notes des étudiants</p>
                    <p class="text-xs text-slate-400 mt-0.5">Sélectionnez une évaluation pour afficher les résultats</p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="showAddNoteModal()"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition shadow-xs">
                        <i class="fas fa-plus text-[10px] text-indigo-500"></i>
                        Ajouter une note
                    </button>
                    <button onclick="showEvaluationModal()"
                            class="btn-primary inline-flex items-center gap-2 px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm">
                        <i class="fas fa-list-check text-[10px]"></i>
                        Choisir une évaluation
                    </button>
                </div>
            </div>

            {{-- Content area --}}
            <div id="notes-content" class="p-6">

                {{-- Note groups (hidden by default) --}}
                @foreach($evaluations as $evaluation)
                <div id="notes-eval-{{ $evaluation->id }}" class="note-group hidden">

                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $evaluation->titre }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $evaluation->cours->matiere->nom ?? '' }} · {{ $evaluation->semestre }}</p>
                        </div>
                    </div>

                    @if($evaluation->notes && $evaluation->notes->count() > 0)
                    <div class="overflow-x-auto border border-slate-100 rounded-xl">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/60">
                                    <th class="px-5 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Étudiant</th>
                                    <th class="px-5 py-3 text-center text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Note /20</th>
                                    <th class="px-5 py-3 text-left text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Commentaire</th>
                                    <th class="px-5 py-3 text-right text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($evaluation->notes as $note)
                                <tr class="student-row hover:bg-slate-50 transition">
                                    <td class="px-5 py-3.5 text-sm font-medium text-slate-800">{{ $note->etudiant->user->name }}</td>

                                    <td class="px-5 py-3.5 text-center">
                                        @php
                                            $n = $note->note;
                                            $cls = $n >= 14 ? 'bg-emerald-50 text-emerald-700 border-emerald-100'
                                                : ($n >= 10 ? 'bg-amber-50 text-amber-700 border-amber-100'
                                                            : 'bg-red-50 text-red-700 border-red-100');
                                        @endphp
                                        <span class="inline-flex px-2.5 py-0.5 rounded-lg text-xs font-bold border {{ $cls }}">
                                            {{ $n }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-3.5 text-sm text-slate-400">{{ $note->commentaire ?? '—' }}</td>

                                    <!-- ACTIONS -->
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="flex items-center justify-end gap-2">

                                            <!-- Modifier -->
                                            <a href="{{ route('professeur.notes.edit', $note) }}"
                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                                                <i class="fas fa-edit text-slate-500"></i>
                                            </a>

                                            <!-- Supprimer -->
                                            <form action="{{ route('professeur.notes.destroy', $note) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Supprimer cette note ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg border border-red-200 hover:bg-red-50 text-red-500 transition">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="py-10 text-center text-sm text-slate-400">Aucune note saisie pour cette évaluation.</p>
                    @endif

                </div>
                @endforeach

                {{-- Default empty state --}}
                <div id="notes-default" class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center mb-4">
                        <i class="fas fa-chart-bar text-indigo-500"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-800">Aucune évaluation sélectionnée</h3>
                    <p class="text-sm text-slate-400 mt-1.5 max-w-xs">
                        Cliquez sur <strong class="text-slate-600">Choisir une évaluation</strong> pour afficher les notes, ou sur <strong class="text-slate-600">Ajouter une note</strong> pour en saisir une nouvelle.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>


{{-- ═══════════════════════════════════════════════
     MODAL — Choisir une évaluation (voir les notes)
═══════════════════════════════════════════════ --}}
<div id="evaluationModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="hideEvaluationModal()"></div>

    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 overflow-hidden">

        {{-- Header --}}
        <div class="px-6 pt-6 pb-4 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Choisir une évaluation</h3>
            <button onclick="hideEvaluationModal()"
                    class="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-6 pb-6">
            <select id="evalSelect"
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 bg-white outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                <option value="">-- Sélectionner une évaluation --</option>
                @foreach($evaluations as $evaluation)
                <option value="{{ $evaluation->id }}">
                    {{ $evaluation->titre }} ({{ $evaluation->cours->matiere->nom ?? '' }})
                </option>
                @endforeach
            </select>
        </div>

        {{-- Footer --}}
        <div class="flex border-t border-slate-100 p-4 gap-3">
            <button onclick="hideEvaluationModal()"
                    class="flex-1 py-2.5 text-sm font-medium border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 transition">
                Annuler
            </button>
            <button onclick="loadNotes()"
                    class="btn-primary flex-1 py-2.5 text-sm font-semibold text-white rounded-xl shadow-sm">
                Voir les notes
            </button>
        </div>

    </div>

</div>


{{-- ═══════════════════════════════════════════════
     MODAL — Ajouter une note
═══════════════════════════════════════════════ --}}
<div id="addNoteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="hideAddNoteModal()"></div>

    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden max-h-[90vh] flex flex-col">

        {{-- Header --}}
        <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Ajouter une note</h3>
                <p class="text-xs text-slate-400 mt-0.5">Sélectionnez l'évaluation puis renseignez la note</p>
            </div>
            <button onclick="hideAddNoteModal()"
                    class="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <div class="overflow-y-auto">

            {{-- ÉTAPE 1 : choix de l'évaluation --}}
            <div id="addNoteStep1" class="p-7">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Évaluation concernée</label>
                <select id="addNoteEvalSelect"
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 bg-white outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                    <option value="">-- Sélectionner une évaluation --</option>
                    @foreach($evaluations as $evaluation)
                    <option value="{{ $evaluation->id }}"
                            data-store-url="{{ route('professeur.notes.store-for-evaluation', $evaluation) }}"
                            data-titre="{{ $evaluation->titre }}">
                        {{ $evaluation->titre }} ({{ $evaluation->cours->matiere->nom ?? '' }})
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- ÉTAPE 2 : formulaire de saisie --}}
            <form id="addNoteForm" class="hidden" data-action-url="">
                @csrf

                {{-- Rappel de l'évaluation sélectionnée --}}
                <div class="mx-7 mb-4 px-4 py-2.5 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center gap-2">
                    <i class="fas fa-file-signature text-indigo-500 text-xs"></i>
                    <p id="addNoteEvalLabel" class="text-xs font-semibold text-indigo-700"></p>
                </div>

                {{-- Feedback succès / erreur --}}
                <div id="addNoteFeedback" class="hidden mx-7 mb-4 px-4 py-2.5 rounded-xl text-sm font-medium"></div>

                <div class="px-7 pb-7 space-y-5">

                    {{-- Étudiant --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Étudiant</label>
                        <select name="etudiant_id" required
                                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 bg-white outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                            <option value="">Sélectionner un étudiant</option>
                            @foreach($etudiants as $etudiant)
                                <option value="{{ $etudiant->id }}">{{ $etudiant->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Note --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Note (/20)</label>
                        <input type="number" name="note" min="0" max="20" step="0.25" required
                               placeholder="Ex : 15.5"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 bg-white outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                    </div>

                    {{-- Commentaire --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Commentaire</label>
                        <textarea name="commentaire" rows="3"
                                  placeholder="Ajouter un commentaire (facultatif)"
                                  class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 bg-white outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition resize-none"></textarea>
                    </div>

                </div>

                {{-- Footer étape 2 --}}
                <div class="flex border-t border-slate-100 p-4 gap-3 bg-slate-50">
                    <button type="button" onclick="backToStep1()"
                            class="flex-1 py-2.5 text-sm font-medium border border-slate-200 rounded-xl text-slate-600 hover:bg-white transition">
                        <i class="fas fa-arrow-left text-xs mr-1"></i> Retour
                    </button>
                    <button type="submit"
                            class="btn-primary flex-1 py-2.5 text-sm font-semibold text-white rounded-xl shadow-sm">
                        Enregistrer la note
                    </button>
                </div>
            </form>

        </div>

        {{-- Footer étape 1 --}}
        <div id="addNoteStep1Footer" class="flex border-t border-slate-100 p-4 gap-3 shrink-0">
            <button onclick="hideAddNoteModal()"
                    class="flex-1 py-2.5 text-sm font-medium border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 transition">
                Annuler
            </button>
            <button onclick="goToStep2()"
                    class="btn-primary flex-1 py-2.5 text-sm font-semibold text-white rounded-xl shadow-sm">
                Continuer
            </button>
        </div>

    </div>

</div>


{{-- ═══════════════════════════════════════════════
     MODAL — Créer une évaluation
═══════════════════════════════════════════════ --}}
<div id="createEvaluationModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="hideCreateEvaluationModal()"></div>

    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-xl mx-4 overflow-hidden max-h-[90vh] flex flex-col">

        {{-- Header --}}
        <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Nouvelle évaluation</h3>
                <p class="text-xs text-slate-400 mt-0.5">Renseignez les informations de l'évaluation</p>
            </div>
            <button onclick="hideCreateEvaluationModal()"
                    class="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('professeur.evaluations.store') }}" class="overflow-y-auto">
            @csrf

            <div class="p-7 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Titre --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Titre</label>
                    <input type="text" name="titre"
                           placeholder="Ex : Contrôle de Mathématiques"
                           class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl bg-white text-slate-800 placeholder-slate-400 outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                </div>

                {{-- Cours --}}
                <div class="md:col-span-2 relative dropdown" data-target="cours_id">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Cours <span class="text-red-400">*</span></label>
                    <button type="button" class="dropdown-btn w-full px-4 py-2.5 border border-slate-200 rounded-xl flex justify-between items-center bg-white text-sm text-left hover:border-slate-300 transition">
                        <span class="dropdown-text text-slate-400">Sélectionner un cours</span>
                        <i class="fas fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>
                    <div class="dropdown-menu hidden absolute z-50 mt-1.5 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-56 overflow-y-auto">
                        @foreach($cours as $c)
                        <div class="dropdown-item px-4 py-2.5 text-sm hover:bg-slate-50 cursor-pointer text-slate-700"
                             data-value="{{ $c->id }}"
                             data-text="{{ $c->matiere->nom }} — {{ $c->classe->nom }}">
                            {{ $c->matiere->nom }} — {{ $c->classe->nom }}
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="cours_id" id="cours_id" required>
                </div>

                {{-- Type --}}
                <div class="relative dropdown" data-target="type">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Type <span class="text-red-400">*</span></label>
                    <button type="button" class="dropdown-btn w-full px-4 py-2.5 border border-slate-200 rounded-xl flex justify-between items-center bg-white text-sm text-left hover:border-slate-300 transition">
                        <span class="dropdown-text text-slate-400">Choisir un type</span>
                        <i class="fas fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>
                    <div class="dropdown-menu hidden absolute z-50 mt-1.5 w-full bg-white border border-slate-200 rounded-xl shadow-lg max-h-56 overflow-y-auto">
                        @foreach(['Devoir','Contrôle','Examen','TP','Projet','Participation'] as $type)
                        <div class="dropdown-item px-4 py-2.5 text-sm hover:bg-slate-50 cursor-pointer text-slate-700"
                             data-value="{{ $type }}" data-text="{{ $type }}">
                            {{ $type }}
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="type" id="type" required>
                </div>

                {{-- Semestre --}}
                <div class="relative dropdown" data-target="semestre">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Semestre <span class="text-red-400">*</span></label>
                    <button type="button" class="dropdown-btn w-full px-4 py-2.5 border border-slate-200 rounded-xl flex justify-between items-center bg-white text-sm text-left hover:border-slate-300 transition">
                        <span class="dropdown-text text-slate-400">Choisir un semestre</span>
                        <i class="fas fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>
                    <div class="dropdown-menu hidden absolute z-50 mt-1.5 w-full bg-white border border-slate-200 rounded-xl shadow-lg">
                        <div class="dropdown-item px-4 py-2.5 text-sm hover:bg-slate-50 cursor-pointer text-slate-700" data-value="Semestre 1" data-text="Semestre 1">Semestre 1</div>
                        <div class="dropdown-item px-4 py-2.5 text-sm hover:bg-slate-50 cursor-pointer text-slate-700" data-value="Semestre 2" data-text="Semestre 2">Semestre 2</div>
                    </div>
                    <input type="hidden" name="semestre" id="semestre" required>
                </div>

                {{-- Date --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Date</label>
                    <input type="date" name="date_evaluation"
                           class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl bg-white text-slate-700 outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                </div>

                {{-- Coefficient --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Coefficient</label>
                    <input type="number" name="coefficient" value="1" min="0.5" max="5" step="0.5"
                           class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl bg-white text-slate-700 outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-50 transition">
                </div>

            </div>

            {{-- Footer --}}
            <div class="px-7 py-5 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shrink-0">

                <button type="button" onclick="hideCreateEvaluationModal()"
                       class="px-5 py-2.5 text-sm font-medium border border-slate-200 rounded-xl text-slate-600 hover:bg-white transition">
                    Annuler
                </button>

                <button type="submit"
                        class="btn-primary px-6 py-2.5 text-sm font-semibold text-white rounded-xl shadow-sm">
                    Créer l'évaluation
                </button>

            </div>

        </form>

    </div>

</div>


{{-- ═══════════════════════════════════════════════
     SCRIPTS
═══════════════════════════════════════════════ --}}
<script>

// ── Tabs ──────────────────────────────────────────
document.querySelectorAll('[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
        document.getElementById('tab-' + btn.dataset.tab).classList.remove('hidden');
    });
});
document.querySelector('[data-tab]').click();

// ── Modal : Voir les notes ────────────────────────
function showEvaluationModal() { document.getElementById('evaluationModal').classList.remove('hidden'); }
function hideEvaluationModal() { document.getElementById('evaluationModal').classList.add('hidden'); }

function loadNotes() {
    const evalId = document.getElementById('evalSelect').value;
    if (!evalId) { alert('Veuillez sélectionner une évaluation'); return; }
    hideEvaluationModal();

    document.getElementById('notes-default')?.classList.add('hidden');
    document.querySelectorAll('.note-group').forEach(g => g.classList.add('hidden'));

    const group = document.getElementById('notes-eval-' + evalId);
    if (group) group.classList.remove('hidden');
    else document.getElementById('notes-default')?.classList.remove('hidden');
}

// ── Modal : Ajouter une note ──────────────────────
function showAddNoteModal() {
    document.getElementById('addNoteModal').classList.remove('hidden');
    resetAddNoteModal();
}
function hideAddNoteModal() { document.getElementById('addNoteModal').classList.add('hidden'); }

function resetAddNoteModal() {
    document.getElementById('addNoteStep1').classList.remove('hidden');
    document.getElementById('addNoteStep1Footer').classList.remove('hidden');
    document.getElementById('addNoteForm').classList.add('hidden');
    document.getElementById('addNoteEvalSelect').value = '';
    document.getElementById('addNoteForm').reset();
    hideFeedback();
}

function goToStep2() {
    const select = document.getElementById('addNoteEvalSelect');
    const option = select.options[select.selectedIndex];
    if (!select.value) { alert('Veuillez sélectionner une évaluation'); return; }

    const form = document.getElementById('addNoteForm');
    form.dataset.actionUrl = option.dataset.storeUrl;
    document.getElementById('addNoteEvalLabel').textContent = option.dataset.titre;

    document.getElementById('addNoteStep1').classList.add('hidden');
    document.getElementById('addNoteStep1Footer').classList.add('hidden');
    form.classList.remove('hidden');
}

function backToStep1() {
    document.getElementById('addNoteForm').classList.add('hidden');
    document.getElementById('addNoteStep1').classList.remove('hidden');
    document.getElementById('addNoteStep1Footer').classList.remove('hidden');
    hideFeedback();
}

function showFeedback(message, isError) {
    const box = document.getElementById('addNoteFeedback');
    box.textContent = message;
    box.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-100', 'bg-red-50', 'text-red-700', 'border-red-100');
    if (isError) {
        box.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-100');
    } else {
        box.classList.add('bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-100');
    }
}
function hideFeedback() {
    document.getElementById('addNoteFeedback').classList.add('hidden');
}

// ── Soumission AJAX du formulaire "Ajouter une note" ──────────
document.getElementById('addNoteForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = e.target;
    const url = form.dataset.actionUrl;
    if (!url) { showFeedback('Aucune évaluation sélectionnée.', true); return; }

    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');

    submitBtn.disabled = true;
    submitBtn.textContent = 'Enregistrement…';
    hideFeedback();

    fetch(url, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw data;
        return data;
    })
    .then(() => {
        showFeedback('Note enregistrée avec succès ✓', false);

        // Réinitialise seulement les champs étudiant / note / commentaire
        form.querySelector('select[name="etudiant_id"]').value = '';
        form.querySelector('input[name="note"]').value = '';
        form.querySelector('textarea[name="commentaire"]').value = '';
    })
    .catch(err => {
        const msg = err?.message || 'Une erreur est survenue, veuillez réessayer.';
        showFeedback(msg, true);
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Enregistrer la note';
    });
});

// ── Modal : Créer une évaluation ──────────────────
function showCreateEvaluationModal() { document.getElementById('createEvaluationModal').classList.remove('hidden'); }
function hideCreateEvaluationModal() { document.getElementById('createEvaluationModal').classList.add('hidden'); }

// ── Recherche étudiants ───────────────────────────
document.getElementById('search-etudiants')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#student-list tr[data-name]');
    let visible = 0;
    rows.forEach(row => {
        const match = row.dataset.name.includes(q);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
    });
    const empty = document.getElementById('search-empty');
    if (empty) empty.classList.toggle('hidden', visible > 0);
});

// ── Dropdowns ─────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.dropdown').forEach(dropdown => {
        const btn    = dropdown.querySelector('.dropdown-btn');
        const menu   = dropdown.querySelector('.dropdown-menu');
        const label  = dropdown.querySelector('.dropdown-text');
        const hidden = dropdown.querySelector('input[type="hidden"]');

        btn.addEventListener('click', e => {
            e.stopPropagation();
            document.querySelectorAll('.dropdown-menu').forEach(m => { if (m !== menu) m.classList.add('hidden'); });
            menu.classList.toggle('hidden');
        });

        dropdown.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', () => {
                label.textContent  = item.dataset.text;
                label.classList.remove('text-slate-400');
                label.classList.add('text-slate-800');
                hidden.value = item.dataset.value;
                menu.classList.add('hidden');
            });
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
    });

});

</script>

@endsection
