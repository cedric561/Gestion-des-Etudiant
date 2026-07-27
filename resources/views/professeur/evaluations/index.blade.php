@extends('layouts.professeur')

@section('title', 'Mes Évaluations')

@section('prof-content')

<div class="min-h-screen bg-slate-50">

    {{-- ── TOPBAR sticky ──────────────────────────────────────── --}}
    <div class="sticky  border-b border-slate-200 bg-white/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">

            <div class="flex items-center gap-3 min-w-0">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-violet-600 shadow-sm shrink-0">
                    <i class="bi bi-journal-check text-white text-sm"></i>
                </span>
                <div class="flex items-center gap-2 text-sm text-slate-500 min-w-0">
                    <span class="hidden sm:inline">Espace prof</span>
                    <span class="hidden sm:inline text-slate-300">/</span>
                    <span class="font-semibold text-slate-900 truncate">Évaluations</span>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="relative hidden sm:block">
                    <select id="classFilter"
                            class="appearance-none pl-9 pr-8 py-2 text-sm rounded-lg border border-slate-200
                                   bg-white text-slate-700 focus:outline-none focus:ring-2
                                   focus:ring-violet-500/30 focus:border-violet-400 transition cursor-pointer">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                        @endforeach
                    </select>
                    <i class="bi bi-funnel absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    <i class="bi bi-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                </div>

                <a href="{{ route('professeur.evaluations.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                          bg-violet-600 hover:bg-violet-700 active:bg-violet-800
                          text-white text-sm font-medium shadow-sm
                          hover:shadow-md hover:shadow-violet-200
                          transition-all duration-150 whitespace-nowrap">
                    <i class="bi bi-plus text-base leading-none"></i>
                    <span>Nouvelle évaluation</span>
                </a>
            </div>

        </div>
    </div>

    {{-- ── BODY ───────────────────────────────────────────────── --}}
    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Mobile filter --}}
        <div class="sm:hidden mb-4">
            <div class="relative">
                <select id="classFilterMobile"
                        class="w-full appearance-none pl-9 pr-8 py-2.5 text-sm rounded-lg border border-slate-200
                               bg-white text-slate-700 focus:outline-none focus:ring-2
                               focus:ring-violet-500/30 focus:border-violet-400 transition cursor-pointer">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                    @endforeach
                </select>
                <i class="bi bi-funnel absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                <i class="bi bi-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
            </div>
        </div>

        @if($evaluations->isEmpty())

        <div class="flex flex-col items-center justify-center text-center py-28
                    bg-white border border-slate-200 rounded-2xl">
            <div class="w-14 h-14 rounded-2xl bg-violet-50 flex items-center justify-center mb-5">
                <i class="bi bi-journal-plus text-violet-500 text-2xl"></i>
            </div>
            <h3 class="text-base font-semibold text-slate-900">Aucune évaluation pour le moment</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-xs">
                Crée ta première évaluation pour commencer à organiser tes cours et suivre les notes.
            </p>
            <a href="{{ route('professeur.evaluations.create') }}"
               class="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg
                      bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                      shadow-sm transition-all duration-150">
                <i class="bi bi-plus text-base leading-none"></i>
                Créer une évaluation
            </a>
        </div>

        @else

        {{--
            ─────────────────────────────────────────────────────────────────
            Stratégie colonnes :
            • La table fait 100% de son conteneur.
            • On utilise table-fixed + colgroup en %.
            • Actions = 290px FIXES (inline style), les autres se partagent
              le reste en proportions égales via %.
            • Chaque bouton = width:88px → 3×88 + 2×8 = 280px < 290px ✓
            • justify-center sur chaque bouton → centrage parfait.
            ─────────────────────────────────────────────────────────────────
        --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

            <div style="max-height:calc(100vh - 200px); overflow-y:auto; overflow-x:auto;">

                {{--
                    width:100% + table-fixed.
                    Les 4 premières colonnes se partagent l'espace dynamiquement
                    via fr-like % après déduction des 290px fixes d'Actions.
                    On simule ça en donnant à Actions une largeur fixe en px
                    et aux autres des % qui totalisent ~100% du reste.
                --}}
                <table style="width:100%; border-collapse:collapse; table-layout:fixed; min-width:700px;">

                    {{--
                        Répartition visuelle cible (sur ~1200px de large) :
                          Matière  ~22%  → 264px
                          Classe   ~16%  → 192px
                          Type     ~15%  → 180px
                          Date     ~15%  → 180px
                          Actions  290px fixe
                        Total : 264+192+180+180+290 ≈ 1106px
                        On laisse le navigateur gérer le reste avec table-fixed.
                    --}}
                    <colgroup>
                        <col style="width:22%">
                        <col style="width:16%">
                        <col style="width:15%">
                        <col style="width:15%">
                        <col style="width:290px">
                    </colgroup>

                    {{-- THEAD sticky ──────────────────────────────────── --}}
                    <thead style="position:sticky;top:0;z-index:10;background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                        <tr>
                            <th style="padding:12px 20px; text-align:left;  font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#94a3b8;">Matière</th>
                            <th style="padding:12px 20px; text-align:left;  font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#94a3b8;">Classe</th>
                            <th style="padding:12px 20px; text-align:left;  font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#94a3b8;">Type</th>
                            <th style="padding:12px 20px; text-align:left;  font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#94a3b8;">Date</th>
                            <th style="padding:12px 20px; text-align:right; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#94a3b8;">Actions</th>
                        </tr>
                    </thead>

                    {{-- TBODY ───────────────────────────────────────── --}}
                    <tbody>

                        @foreach($evaluations as $evaluation)

                        @php
                            $typeConfig = match(strtolower($evaluation->type ?? '')) {
                                'examen', 'exam'           => ['bg'=>'#fff1f2', 'text'=>'#e11d48', 'border'=>'#fecdd3', 'dot'=>'#fb7185'],
                                'contrôle','controle','cc' => ['bg'=>'#fffbeb', 'text'=>'#d97706', 'border'=>'#fde68a', 'dot'=>'#fbbf24'],
                                'devoir'                   => ['bg'=>'#f5f3ff', 'text'=>'#7c3aed', 'border'=>'#ddd6fe', 'dot'=>'#a78bfa'],
                                'tp','travaux pratiques'   => ['bg'=>'#f0f9ff', 'text'=>'#0284c7', 'border'=>'#bae6fd', 'dot'=>'#38bdf8'],
                                default                    => ['bg'=>'#f8fafc', 'text'=>'#475569', 'border'=>'#e2e8f0', 'dot'=>'#94a3b8'],
                            };
                        @endphp

                        <tr class="evaluation-card"
                            style="border-bottom:1px solid #f1f5f9; transition:background .1s;"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background=''"
                            data-classe-id="{{ $evaluation->cours?->classe_id }}">

                            {{-- MATIÈRE --}}
                            <td style="padding:14px 20px; overflow:hidden;">
                                <span style="font-size:14px; font-weight:500; color:#1e293b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block;">
                                    {{ $evaluation->cours?->matiere?->nom ?? '—' }}
                                </span>
                            </td>

                            {{-- CLASSE --}}
                            <td style="padding:14px 20px;">
                                <span style="font-size:14px; color:#475569; white-space:nowrap;">
                                    {{ $evaluation->cours?->classe?->nom ?? '—' }}
                                </span>
                            </td>

                            {{-- TYPE --}}
                            <td style="padding:14px 20px;">
                                <span style="
                                    display:inline-flex; align-items:center; gap:6px;
                                    padding:3px 10px; border-radius:6px; border:1px solid;
                                    font-size:12px; font-weight:500; white-space:nowrap;
                                    background:{{ $typeConfig['bg'] }};
                                    color:{{ $typeConfig['text'] }};
                                    border-color:{{ $typeConfig['border'] }};
                                ">
                                    <span style="width:6px;height:6px;border-radius:50%;flex-shrink:0;background:{{ $typeConfig['dot'] }};"></span>
                                    {{ $evaluation->type }}
                                </span>
                            </td>

                            {{-- DATE --}}
                            <td style="padding:14px 20px;">
                                <span style="font-size:14px; color:#475569; white-space:nowrap; font-variant-numeric:tabular-nums;">
                                    {{ $evaluation->date_evaluation
                                        ? \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y')
                                        : '—' }}
                                </span>
                            </td>

                            {{-- ACTIONS
                                 3 boutons × width:88px + gap:8px × 2 = 280px
                                 Colonne = 290px → 5px de marge de chaque côté → parfait
                            --}}
                            <td style="padding:14px 20px;">
                                <div style="display:flex; align-items:center; justify-content:flex-end; gap:8px;">

                                    {{-- Notes --}}
                                    <a href="{{ route('professeur.notes.create-for-evaluation', $evaluation) }}"
                                       class="eval-btn-dark"
                                       style="width:88px;">
                                        <i class="bi bi-pencil-square" style="font-size:11px;"></i>
                                        Notes
                                    </a>

                                    {{-- Voir --}}
                                    <a href="{{ route('professeur.notes.show', $evaluation) }}"
                                       class="eval-btn-outline"
                                       style="width:88px;">
                                        <i class="bi bi-eye" style="font-size:11px;"></i>
                                        Voir
                                    </a>

                                    {{-- Publier / Dépublier --}}
                                    <form action="{{ route('professeur.evaluations.publish', $evaluation) }}"
                                          method="POST" style="display:contents;">
                                        @csrf
                                        @method('PATCH')

                                        @if($evaluation->is_published)
                                            <button type="submit" class="eval-btn-outline" style="width:88px; cursor:pointer;">
                                                <i class="bi bi-eye-slash" style="font-size:11px;"></i>
                                                Dépublier
                                            </button>
                                        @else
                                            <button type="submit" class="eval-btn-emerald" style="width:88px; cursor:pointer;">
                                                <i class="bi bi-send" style="font-size:11px;"></i>
                                                Publier
                                            </button>
                                        @endif
                                    </form>

                                </div>
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Footer --}}
            <div style="padding:10px 24px; border-top:1px solid #f1f5f9; background:#f8fafc;">
                <span id="evalCount" style="font-size:12px; color:#94a3b8;">
                    {{ $evaluations->count() }} évaluation{{ $evaluations->count() > 1 ? 's' : '' }}
                </span>
            </div>

        </div>

        @endif

    </div>
</div>

{{-- Styles boutons partagés --}}
<style>
.eval-btn-dark, .eval-btn-outline, .eval-btn-emerald {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 32px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
    text-decoration: none;
    border: 1px solid transparent;
    transition: background .1s, border-color .1s, color .1s;
    font-family: inherit;
}
.eval-btn-dark    { background:#0f172a; color:#fff; border-color:#0f172a; }
.eval-btn-dark:hover { background:#1e293b; }
.eval-btn-outline { background:#fff; color:#475569; border-color:#e2e8f0; }
.eval-btn-outline:hover { background:#f8fafc; border-color:#cbd5e1; color:#0f172a; }
.eval-btn-emerald { background:#ecfdf5; color:#059669; border-color:#a7f3d0; }
.eval-btn-emerald:hover { background:#d1fae5; border-color:#6ee7b7; }
</style>

{{-- FILTER SCRIPT ──────────────────────────────────────────── --}}
<script>
(function () {
    function applyFilter(value) {
        const rows  = document.querySelectorAll('tr.evaluation-card');
        let visible = 0;
        rows.forEach(row => {
            const match = value === '' || value === row.dataset.classeId;
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        const counter = document.getElementById('evalCount');
        if (counter) counter.textContent = visible + ' évaluation' + (visible > 1 ? 's' : '');
    }
    function bindFilter(id) {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', () => applyFilter(el.value));
    }
    document.addEventListener('DOMContentLoaded', function () {
        bindFilter('classFilter');
        bindFilter('classFilterMobile');
        const d = document.getElementById('classFilter');
        const m = document.getElementById('classFilterMobile');
        if (d && m) {
            d.addEventListener('change', () => { m.value = d.value; });
            m.addEventListener('change', () => { d.value = m.value; });
        }
    });
})();
</script>

@endsection
