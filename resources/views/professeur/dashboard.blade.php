@extends('layouts.professeur')

@section('title', 'Dashboard Professeur - E-School')

@section('prof-content')

<style>
:root {
  --c-bg:      #f9fafb;
  --c-surface: #ffffff;
  --c-border:  #eef0f2;
  --c-text:    #111827;
  --c-muted:   #6b7280;

  /* Accents multicolores (façon capture) */
  --blue:        #2563eb;  --blue-light:   #eff6ff;
  --green:       #16a34a;  --green-light:  #f0fdf4;
  --purple:      #7c3aed;  --purple-light: #f5f3ff;
  --orange:      #ea580c;  --orange-light: #fff7ed;

  --c-accent:  #4f46e5;
  --c-accent-light: #eef2ff;

  --r: 14px;
  --shadow:    0 1px 2px rgba(0,0,0,.04), 0 1px 3px rgba(0,0,0,.03);
  --shadow-md: 0 4px 16px rgba(0,0,0,.06);
  --ease: cubic-bezier(.4,0,.2,1);
}

/* Cards */
.s-card {
  background: var(--c-surface);
  border: 1px solid var(--c-border);
  border-radius: var(--r);
  box-shadow: var(--shadow);
  transition: box-shadow .2s var(--ease), transform .2s var(--ease);
}
.s-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }

/* Stat number */
.stat-num {
  font-size: 2.1rem; font-weight: 800;
  line-height: 1;
  font-variant-numeric: tabular-nums;
  letter-spacing: -.02em;
}

/* Icon box — accent coloré par carte */
.icon-box {
  width: 44px; height: 44px; border-radius: 11px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.05rem; flex-shrink: 0;
}

/* Section header */
.sec-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 18px 22px 14px;
  border-bottom: 1px solid var(--c-border);
}
.sec-title {
  display: flex; align-items: center; gap: 8px;
  font-size: .9rem; font-weight: 700; color: var(--c-text);
}
.sec-title i { color: var(--c-accent); }

/* Pill badge */
.pill {
  font-size: .68rem; font-weight: 700;
  padding: 2px 9px; border-radius: 9999px;
  background: var(--c-accent-light); color: var(--c-accent);
  display: inline-flex; align-items: center;
}

/* Badge année (style inline comme la capture) */
.annee-pill {
  display: inline-flex; align-items: center;
  font-size: .8rem; font-weight: 700;
  padding: 3px 12px; border-radius: 7px;
  background: var(--c-accent-light); color: var(--c-accent);
}

/* Link button */
.link-btn {
  font-size: .72rem; font-weight: 600;
  color: var(--c-muted); text-decoration: none;
  padding: 4px 10px; border-radius: 6px;
  border: 1px solid var(--c-border); background: #fff;
  transition: all .15s var(--ease);
  display: inline-flex; align-items: center; gap: 4px;
}
.link-btn:hover { color: var(--c-accent); border-color: var(--c-accent); background: var(--c-accent-light); }

/* Cours card */
.cours-card {
  padding: 16px 18px; border-radius: 12px;
  border: 1px solid var(--c-border);
  background: #fff;
  transition: border-color .15s, background .15s, box-shadow .15s;
  cursor: default;
}
.cours-card:hover {
  border-color: var(--c-accent);
  background: var(--c-accent-light);
  box-shadow: 0 2px 8px rgba(79,70,229,.08);
}

/* Schedule slot */
.slot {
  display: flex; align-items: center; gap: 14px;
  padding: 16px 22px;
  transition: background .1s;
}
.slot:hover { background: #f9fafb; }
.slot + .slot { border-top: 1px solid #f3f4f6; }

/* Day badge */
.day-badge {
  min-width: 44px; height: 44px; border-radius: 10px;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  background: var(--c-accent-light); color: var(--c-accent);
  font-size: .65rem; font-weight: 800;
  letter-spacing: .05em; text-transform: uppercase;
  flex-shrink: 0; line-height: 1.3;
}

/* Empty state */
.empty {
  padding: 48px 24px; text-align: center;
  display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
  flex: 1;
}
.empty-icon {
  width: 44px; height: 44px; border-radius: 10px;
  background: #f3f4f6;
  display: flex; align-items: center; justify-content: center;
  color: #9ca3af; font-size: 1.1rem; margin-bottom: 4px;
}

/* Panel body — pousse le contenu pour occuper toute la hauteur disponible */
.panel-body {
  flex: 1;
  display: flex;
  flex-direction: column;
}

/* Fade-in */
@keyframes up { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:none; } }
.fade { animation: up .25s var(--ease) both; }
.d1 { animation-delay: .04s; } .d2 { animation-delay: .08s; }
.d3 { animation-delay: .12s; } .d4 { animation-delay: .16s; }
.d5 { animation-delay: .20s; } .d6 { animation-delay: .24s; }
.d7 { animation-delay: .28s; }

@media (max-width: 1024px) {
  .main-grid { grid-template-columns: 1fr !important; }
}
@media (max-width: 768px) {
  .cours-grid { grid-template-columns: 1fr !important; }
}
</style>

@php
  $annee = \App\Models\AnneeAcademique::where('active', true)->first()?->libelle ?? 'Non définie';
  $nbClasses    = $cours->pluck('classe_id')->unique()->count();
  $nbEvals      = $evaluations->count();
  $nbEtudiants  = $totalEtudiants ?? 0;
  $nbPubliees   = $evaluations->where('is_published', true)->count();

  $dayMap = [
    'lundi'=>'Lun','mardi'=>'Mar','mercredi'=>'Mer',
    'jeudi'=>'Jeu','vendredi'=>'Ven','samedi'=>'Sam','dimanche'=>'Dim',
  ];
@endphp

<div style="max-width:1500px; margin:0 auto; padding:2.5rem 2rem; display:flex; flex-direction:column; gap:2rem; min-height:calc(100vh - 90px);">

  {{-- ════ HEADER (style capture : titre + badge année inline) ════ --}}
  <div class="fade">
    <h1 style="font-size:2rem; font-weight:800; color:var(--c-text); letter-spacing:-.02em; line-height:1.2; margin:0 0 .5rem;">
      Tableau de bord
    </h1>
    <div style="display:flex; align-items:center; gap:.6rem; font-size:.9rem; color:var(--c-muted);">
      Année académique :
      <span class="annee-pill">{{ $annee }}</span>
    </div>
  </div>


  {{-- ════ STATS (icônes multicolores) ════ --}}
  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1.25rem;">

    {{-- Mes classes — violet --}}
    <div class="s-card fade d1" style="padding:1.5rem 1.75rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.85rem; color:var(--c-muted); margin:0 0 .6rem;">Mes classes</p>
          <p class="stat-num" style="color:var(--purple);">{{ $nbClasses }}</p>
        </div>
        <div class="icon-box" style="background:var(--purple-light); color:var(--purple);"><i class="fas fa-chalkboard-teacher"></i></div>
      </div>
    </div>

    {{-- Évaluations — orange --}}
    <div class="s-card fade d2" style="padding:1.5rem 1.75rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.85rem; color:var(--c-muted); margin:0 0 .6rem;">Évaluations</p>
          <p class="stat-num" style="color:var(--orange);">{{ $nbEvals }}</p>
        </div>
        <div class="icon-box" style="background:var(--orange-light); color:var(--orange);"><i class="fas fa-clipboard-list"></i></div>
      </div>
    </div>

    {{-- Étudiants — bleu --}}
    <div class="s-card fade d3" style="padding:1.5rem 1.75rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.85rem; color:var(--c-muted); margin:0 0 .6rem;">Étudiants</p>
          <p class="stat-num" style="color:var(--blue);">{{ $nbEtudiants }}</p>
        </div>
        <div class="icon-box" style="background:var(--blue-light); color:var(--blue);"><i class="fas fa-user-graduate"></i></div>
      </div>
    </div>

    {{-- Publiées — vert --}}
    <div class="s-card fade d4" style="padding:1.5rem 1.75rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.85rem; color:var(--c-muted); margin:0 0 .6rem;">Publiées</p>
          <p class="stat-num" style="color:var(--green);">{{ $nbPubliees }}</p>
        </div>
        <div class="icon-box" style="background:var(--green-light); color:var(--green);"><i class="fas fa-check-circle"></i></div>
      </div>
    </div>

  </div>


  {{-- ════ MAIN GRID — les 2 cartes s'étirent à la même hauteur et remplissent l'espace restant ════ --}}
  <div class="main-grid" style="display:grid; grid-template-columns:1fr 440px; gap:1.5rem; align-items:stretch; flex:1;">

    {{-- ─ Mes cours ─ --}}
    <div class="s-card fade d5" style="display:flex; flex-direction:column; height:100%;">

      <div class="sec-header">
        <span class="sec-title">
          <i class="fas fa-book-open"></i>
          Mes cours
        </span>
        <span class="pill">{{ $cours->count() }} cours</span>
      </div>

      <div class="panel-body" style="padding:1.5rem;">

        @if($cours->count() > 0)

          <div class="cours-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; align-content:start;">

            @foreach($cours->take(6) as $c)
              <div class="cours-card">

                <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:.5rem; margin-bottom:.7rem;">
                  <p style="font-size:.9rem; font-weight:700; color:var(--c-text); margin:0; line-height:1.3;">
                    {{ $c->matiere->nom }}
                  </p>
                  <div class="icon-box" style="width:30px; height:30px; border-radius:7px; font-size:.8rem; flex-shrink:0; background:var(--c-accent-light); color:var(--c-accent);">
                    <i class="fas fa-book"></i>
                  </div>
                </div>

                <p style="font-size:.78rem; color:var(--c-muted); margin:0 0 .8rem;">
                  {{ $c->classe->nom }}
                </p>

                <span style="font-size:.7rem; font-weight:600; padding:3px 9px; border-radius:6px; background:#f3f4f6; color:var(--c-muted);">
                  <i class="fas fa-door-open" style="font-size:.62rem; margin-right:2px;"></i>
                  {{ $c->salle->nom ?? 'N/A' }}
                </span>

              </div>
            @endforeach

          </div>

        @else
          <div class="empty">
            <div class="empty-icon"><i class="fas fa-book"></i></div>
            <p style="font-size:.9rem; font-weight:600; color:#374151; margin:0;">Aucun cours assigné</p>
            <p style="font-size:.78rem; color:var(--c-muted); margin:0;">Vos cours apparaîtront ici une fois assignés.</p>
          </div>
        @endif

      </div>

    </div>

    {{-- ─ Emploi du temps ─ --}}
    <div class="s-card fade d6" style="display:flex; flex-direction:column; height:100%;">

      <div class="sec-header">
        <span class="sec-title">
          <i class="fas fa-calendar-week"></i>
          Emploi du temps
        </span>
        @if($emplois->count() > 0)
          <span class="pill">{{ $emplois->count() }} créneaux</span>
        @endif
      </div>

      @if($emplois->count() > 0)

        <div class="panel-body">
          @foreach($emplois->take(6) as $creneau)
            @php $dayLabel = $dayMap[strtolower($creneau->jour)] ?? substr($creneau->jour,0,3); @endphp
            <div class="slot">

              <div class="day-badge">{{ $dayLabel }}</div>

              <div style="flex:1; min-width:0;">
                <p style="font-size:.85rem; font-weight:700; color:var(--c-text); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  {{ $creneau->matiere->nom ?? '—' }}
                </p>
                <p style="font-size:.72rem; color:var(--c-muted); margin:.15rem 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  <i class="fas fa-map-marker-alt" style="font-size:.6rem; margin-right:2px;"></i>
                  {{ $creneau->salle->nom ?? '—' }}
                </p>
              </div>

              <div style="text-align:right; flex-shrink:0;">
                <p style="font-size:.82rem; font-weight:700; color:var(--c-text); margin:0; font-variant-numeric:tabular-nums;">
                  {{ $creneau->heure_debut }}
                </p>
                <p style="font-size:.72rem; color:var(--c-muted); margin:.1rem 0 0; font-variant-numeric:tabular-nums;">
                  → {{ $creneau->heure_fin }}
                </p>
              </div>

            </div>
          @endforeach
        </div>

      @else
        <div class="empty">
          <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
          <p style="font-size:.9rem; font-weight:600; color:#374151; margin:0;">Aucun créneau</p>
          <p style="font-size:.78rem; color:var(--c-muted); margin:0;">Votre planning sera affiché ici.</p>
        </div>
      @endif

    </div>

  </div>

</div>

@endsection
