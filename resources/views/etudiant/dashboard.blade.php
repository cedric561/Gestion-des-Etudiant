@extends('layouts.etudiant')

@section('title', 'Mon Espace - E-School')

@section('etudiant-content')

<style>
:root {
  --c-bg:      #f9fafb;
  --c-surface: #ffffff;
  --c-border:  #e4e7eb;
  --c-text:    #111827;
  --c-muted:   #6b7280;
  --c-accent:  #4f46e5;
  --c-accent-light: #eef2ff;
  --r: 12px;
  --shadow: 0 1px 2px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);
  --shadow-md: 0 4px 16px rgba(0,0,0,.08);
  --ease: cubic-bezier(.4,0,.2,1);
}

body { background: var(--c-bg); }

/* ── Cards ── */
.s-card {
  background: var(--c-surface);
  border: 1px solid var(--c-border);
  border-radius: var(--r);
  box-shadow: var(--shadow);
  transition: box-shadow .2s var(--ease), transform .2s var(--ease);
}
.s-card:hover {
  box-shadow: var(--shadow-md);
  transform: translateY(-1px);
}

/* ── Stat number ── */
.stat-num {
  font-size: 2.25rem;
  font-weight: 800;
  color: var(--c-text);
  line-height: 1;
  font-variant-numeric: tabular-nums;
  letter-spacing: -.02em;
}

/* ── Icon box ── */
.icon-box {
  width: 40px; height: 40px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  background: var(--c-accent-light);
  color: var(--c-accent);
  font-size: 1.1rem;
  flex-shrink: 0;
}

/* ── Section header ── */
.sec-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 18px 20px 14px;
  border-bottom: 1px solid var(--c-border);
}
.sec-title {
  display: flex; align-items: center; gap: 8px;
  font-size: .875rem; font-weight: 700; color: var(--c-text);
}
.sec-title i { color: var(--c-accent); font-size: .9rem; }

/* ── Link button ── */
.link-btn {
  font-size: .75rem; font-weight: 600;
  color: var(--c-muted);
  text-decoration: none;
  padding: 4px 10px;
  border-radius: 6px;
  border: 1px solid var(--c-border);
  background: #fff;
  transition: all .15s var(--ease);
  display: inline-flex; align-items: center; gap: 4px;
}
.link-btn:hover { color: var(--c-accent); border-color: var(--c-accent); background: var(--c-accent-light); }

/* ── Note row ── */
.n-row {
  display: flex; align-items: center; gap: 12px;
  padding: 13px 20px;
  transition: background .1s;
}
.n-row:hover { background: #f9fafb; }
.n-row + .n-row { border-top: 1px solid #f3f4f6; }

/* Score chip */
.chip {
  min-width: 48px; height: 28px;
  border-radius: 7px;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: .75rem; font-weight: 800;
  flex-shrink: 0;
  border: 1px solid transparent;
}
.chip-green  { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
.chip-amber  { background: #fffbeb; color: #b45309; border-color: #fde68a; }
.chip-red    { background: #fff1f2; color: #be123c; border-color: #fecdd3; }

/* Score bar */
.bar-track { flex: 1; height: 3px; background: #f1f5f9; border-radius: 9999px; overflow: hidden; max-width: 80px; }
.bar-fill  { height: 100%; border-radius: 9999px; }

/* ── Schedule slot ── */
.slot {
  display: flex; align-items: center; gap: 12px;
  padding: 13px 20px;
  transition: background .1s;
}
.slot:hover { background: #f9fafb; }
.slot + .slot { border-top: 1px solid #f3f4f6; }

/* Day badge */
.day-badge {
  min-width: 38px; height: 38px;
  border-radius: 8px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  font-size: 9px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase;
  background: var(--c-accent-light);
  color: var(--c-accent);
  flex-shrink: 0;
  line-height: 1.2;
}

/* ── Empty state ── */
.empty {
  padding: 48px 24px;
  text-align: center;
  display: flex; flex-direction: column; align-items: center; gap: 8px;
}
.empty-icon {
  width: 44px; height: 44px; border-radius: 10px;
  background: #f3f4f6;
  display: flex; align-items: center; justify-content: center;
  color: #9ca3af; font-size: 1.1rem;
  margin-bottom: 4px;
}

/* ── Mention badge ── */
.mention {
  display: inline-flex; align-items: center;
  font-size: .7rem; font-weight: 700;
  padding: 2px 8px; border-radius: 9999px;
}

/* ── Fade-in ── */
@keyframes up { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:none; } }
.fade  { animation: up .25s var(--ease) both; }
.d1   { animation-delay: .04s; }
.d2   { animation-delay: .08s; }
.d3   { animation-delay: .12s; }
.d4   { animation-delay: .16s; }
.d5   { animation-delay: .20s; }
.d6   { animation-delay: .24s; }
</style>

@php
  $hour = (int) now()->format('H');
  $greeting = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');
  $avg = $notes->count() > 0 ? $notes->avg('note') : null;

  $mentionLabel = null; $mentionCls = '';
  if ($avg !== null) {
    if      ($avg >= 16) { $mentionLabel = 'Très bien';   $mentionCls = 'bg-emerald-100 text-emerald-700'; }
    elseif  ($avg >= 14) { $mentionLabel = 'Bien';        $mentionCls = 'bg-emerald-50  text-emerald-600'; }
    elseif  ($avg >= 12) { $mentionLabel = 'Assez bien';  $mentionCls = 'bg-amber-100   text-amber-700';   }
    elseif  ($avg >= 10) { $mentionLabel = 'Passable';    $mentionCls = 'bg-amber-50    text-amber-600';   }
    else                 { $mentionLabel = 'Insuffisant'; $mentionCls = 'bg-rose-100    text-rose-700';    }
  }

  function nChip($n) {
    if ($n >= 14) return ['chip-green',  '#22c55e'];
    if ($n >= 10) return ['chip-amber',  '#f59e0b'];
    return             ['chip-red',    '#f43f5e'];
  }

  $dayMap = [
    'lundi'=>'Lun','mardi'=>'Mar','mercredi'=>'Mer',
    'jeudi'=>'Jeu','vendredi'=>'Ven','samedi'=>'Sam','dimanche'=>'Dim',
  ];
@endphp

{{-- ═══════════════════════════════════════════════════
     PAGE WRAPPER
═══════════════════════════════════════════════════ --}}
<div style="max-width:1100px; margin:0 auto; padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">

  {{-- ── HEADER ───────────────────────────────────── --}}
  <div class="fade" style="display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:1rem;">

    <div>
      <p style="font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--c-muted); margin-bottom:.4rem;">
        {{ now()->translatedFormat('l d F Y') }}
      </p>
      <h1 style="font-size:1.75rem; font-weight:800; color:var(--c-text); line-height:1.2; letter-spacing:-.02em; margin:0;">
        Tableau de bord
      </h1>
      <p style="margin:.4rem 0 0; font-size:.875rem; color:var(--c-muted);">
        Aperçu de votre semestre académique
      </p>
    </div>

    <a href="{{ route('etudiant.notes.index') }}" class="link-btn">
      <i class="bi bi-bar-chart-line"></i> Mes notes
    </a>

  </div>


  {{-- ── STATS ────────────────────────────────────── --}}
  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1rem;">

    {{-- Notes --}}
    <div class="s-card fade d1" style="padding:1.25rem 1.5rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--c-muted); margin:0 0 .6rem;">Notes reçues</p>
          <p class="stat-num">{{ $notes->count() }}</p>
          <p style="font-size:.75rem; color:var(--c-muted); margin:.5rem 0 0;">évaluations saisies</p>
        </div>
        <div class="icon-box"><i class="bi bi-journal-check"></i></div>
      </div>
    </div>

    {{-- Moyenne --}}
    <div class="s-card fade d2" style="padding:1.25rem 1.5rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--c-muted); margin:0 0 .6rem;">Moyenne générale</p>
          <p class="stat-num">{{ $avg !== null ? number_format($avg, 1) : '—' }}</p>
          @if($mentionLabel)
            <span class="mention {{ $mentionCls }}" style="margin-top:.5rem;">{{ $mentionLabel }}</span>
          @else
            <p style="font-size:.75rem; color:var(--c-muted); margin:.5rem 0 0;">Aucune note encore</p>
          @endif
        </div>
        <div class="icon-box"><i class="bi bi-graph-up-arrow"></i></div>
      </div>
    </div>

    {{-- Matières --}}
    <div class="s-card fade d3" style="padding:1.25rem 1.5rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div>
          <p style="font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--c-muted); margin:0 0 .6rem;">Matières suivies</p>
          <p class="stat-num">{{ $matieresCount ?? 0 }}</p>
          <p style="font-size:.75rem; color:var(--c-muted); margin:.5rem 0 0;">ce semestre</p>
        </div>
        <div class="icon-box"><i class="bi bi-book"></i></div>
      </div>
    </div>

    {{-- Prochain cours --}}
    <div class="s-card fade d4" style="padding:1.25rem 1.5rem;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
        <div style="min-width:0; flex:1;">
          <p style="font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--c-muted); margin:0 0 .6rem;">Prochain cours</p>
          @if($prochainCours)
            <p class="stat-num" style="font-size:1.1rem; font-weight:800; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
              {{ $prochainCours->matiere->nom ?? '—' }}
            </p>
            <p style="font-size:.75rem; color:var(--c-muted); margin:.5rem 0 0;">
              {{ $prochainCours->jour }} · {{ $prochainCours->heure_debut }}
            </p>
          @else
            <p style="font-size:.875rem; color:var(--c-muted); margin:.4rem 0 0; font-weight:500;">Aucun cours prévu</p>
          @endif
        </div>
        <div class="icon-box"><i class="bi bi-clock"></i></div>
      </div>
    </div>

  </div>


  {{-- ── MAIN GRID ────────────────────────────────── --}}
  <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

    {{-- ─ Dernières notes ─ --}}
    <div class="s-card fade d5" style="display:flex; flex-direction:column; grid-column: span 1;">

      <div class="sec-header">
        <span class="sec-title"><i class="bi bi-award"></i> Dernières notes</span>
        <a href="{{ route('etudiant.notes.index') }}" class="link-btn">
          Tout voir <i class="bi bi-arrow-right" style="font-size:.65rem;"></i>
        </a>
      </div>

      @if($notes->count() > 0)
        <div style="flex:1;">
          @foreach($notes->take(6) as $note)
            @php [$chipCls, $barColor] = nChip($note->note); $pct = min(100,($note->note/20)*100); @endphp
            <div class="n-row">
              <span class="chip {{ $chipCls }}">{{ number_format($note->note,1) }}</span>
              <div style="flex:1; min-width:0;">
                <p style="font-size:.8rem; font-weight:600; color:var(--c-text); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  {{ $note->evaluation->cours->matiere->nom ?? 'Matière' }}
                </p>
                <p style="font-size:.7rem; color:var(--c-muted); margin:.15rem 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  {{ $note->evaluation->titre ?? ($note->type ?? '') }}
                </p>
              </div>
              <div class="bar-track">
                <div class="bar-fill" style="width:{{ $pct }}%; background:{{ $barColor }};"></div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="empty">
          <div class="empty-icon"><i class="bi bi-journal-x"></i></div>
          <p style="font-size:.875rem; font-weight:600; color:#374151; margin:0;">Aucune note disponible</p>
          <p style="font-size:.75rem; color:var(--c-muted); margin:0;">Vos résultats apparaîtront ici après les évaluations.</p>
        </div>
      @endif

    </div>

    {{-- ─ Emploi du temps ─ --}}
    <div class="s-card fade d6" style="display:flex; flex-direction:column;">

      <div class="sec-header">
        <span class="sec-title"><i class="bi bi-calendar3"></i> Emploi du temps</span>
        <a href="{{ route('etudiant.emploi.index') }}" class="link-btn">
          Voir tout <i class="bi bi-arrow-right" style="font-size:.65rem;"></i>
        </a>
      </div>

      @if($creneaux->count() > 0)
        <div style="flex:1;">
          @foreach($creneaux->take(6) as $emp)
            @php $dayLabel = $dayMap[strtolower($emp->jour)] ?? substr($emp->jour,0,3); @endphp
            <div class="slot">
              <div class="day-badge">
                <span>{{ $dayLabel }}</span>
              </div>
              <div style="flex:1; min-width:0;">
                <p style="font-size:.8rem; font-weight:600; color:var(--c-text); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  {{ $emp->matiere->nom }}
                </p>
                <p style="font-size:.7rem; color:var(--c-muted); margin:.15rem 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                  <i class="bi bi-geo-alt" style="font-size:.6rem;"></i>
                  {{ $emp->salle->nom ?? 'Salle non assignée' }}
                </p>
              </div>
              <div style="text-align:right; flex-shrink:0;">
                <p style="font-size:.8rem; font-weight:700; color:var(--c-text); margin:0; font-variant-numeric:tabular-nums;">{{ $emp->heure_debut }}</p>
                <p style="font-size:.7rem; color:var(--c-muted); margin:.1rem 0 0; font-variant-numeric:tabular-nums;">→ {{ $emp->heure_fin }}</p>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="empty">
          <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
          <p style="font-size:.875rem; font-weight:600; color:#374151; margin:0;">Aucun cours programmé</p>
          <p style="font-size:.75rem; color:var(--c-muted); margin:0;">Votre planning apparaîtra ici une fois configuré.</p>
        </div>
      @endif

    </div>

  </div>

</div>

{{-- Responsive : stack to 1 col on mobile --}}
<style>
@media (max-width: 640px) {
  div[style*="grid-template-columns:1fr 1fr"] {
    grid-template-columns: 1fr !important;
  }
}
</style>

@endsection
