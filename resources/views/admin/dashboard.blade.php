@extends('layouts.admin')

@section('title', 'Dashboard   E-School')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="mb-6">

        <h1 class="text-2xl lg:text-3xl font-bold text-gray-800">
            Tableau de bord
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Année académique :
            <span class="inline-flex items-center px-3 py-1 rounded-full
                         bg-blue-50 text-blue-700 text-sm font-medium">

                {{ $stats['annee_active']->libelle ?? 'Non définie' }}

            </span>
        </p>

    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        {{-- ETUDIANTS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Étudiants</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">
                        {{ $stats['total_etudiants'] }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600
                            flex items-center justify-center">
                    <i class="bi bi-people-fill"></i>
                </div>

            </div>

        </div>

        {{-- PROFESSEURS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Professeurs</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">
                        {{ $stats['total_professeurs'] }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600
                            flex items-center justify-center">
                    <i class="bi bi-person-workspace"></i>
                </div>

            </div>

        </div>

        {{-- CLASSES --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Classes</p>
                    <p class="text-2xl font-bold text-violet-600 mt-1">
                        {{ $stats['total_classes'] }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600
                            flex items-center justify-center">
                    <i class="bi bi-building"></i>
                </div>

            </div>

        </div>

        {{-- COURS --}}
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-gray-500">Cours</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">
                        {{ $stats['total_cours'] }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600
                            flex items-center justify-center">
                    <i class="bi bi-book"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- CONTENT --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- CHART --}}
        <div class="lg:col-span-8 bg-white border border-gray-100
                    rounded-2xl shadow-sm p-6">

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-800">
                    Évolution des inscriptions
                </h3>
                <span class="text-xs text-gray-400">
                    {{ $stats['annee_active']->libelle ?? '' }}
                </span>
            </div>

            @if(collect($evolutionInscriptions['data'] ?? [])->sum() > 0)
                <div class="h-72">
                    <canvas id="barChart"></canvas>
                </div>
            @else
                <div class="h-72 flex flex-col items-center justify-center text-center">
                    <i class="bi bi-bar-chart text-3xl text-gray-300 mb-2"></i>
                    <p class="text-sm text-gray-500">Aucune inscription enregistrée pour le moment</p>
                </div>
            @endif

        </div>

        {{-- DERNIERS ETUDIANTS --}}
        <div class="lg:col-span-4 bg-white border border-gray-100
                    rounded-2xl shadow-sm p-6">

            <h3 class="text-sm font-semibold text-gray-800 mb-4">
                Derniers étudiants
            </h3>

            @if($derniers_etudiants->count() > 0)

                <div class="space-y-3">

                    @foreach($derniers_etudiants as $etudiant)

                        <div class="flex items-center justify-between
                                    p-3 rounded-xl hover:bg-gray-50 transition">

                            <div>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $etudiant->user->name }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ $etudiant->matricule }}
                                </p>
                            </div>

                            <span style="font-weight: bold;" class="text-xs px-2 py-1 rounded-full
                                         bg-gray-100 text-blue-600 ">

                                {{ $etudiant->classe->nom ?? '—' }}

                            </span>

                        </div>

                    @endforeach

                </div>

            @else

                <p class="text-sm text-gray-500 text-center py-10">
                    Aucun étudiant inscrit
                </p>

            @endif

        </div>

    </div>

</div>

{{-- CHART --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
@if(collect($evolutionInscriptions['data'] ?? [])->sum() > 0)
const ctx = document.getElementById('barChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($evolutionInscriptions['labels']),
        datasets: [{
            label: 'Étudiants',
            data: @json($evolutionInscriptions['data']),
            backgroundColor: '#3b82f6',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' inscription(s)';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f3f4f6' },
                ticks: { precision: 0 } // évite les décimales (0.5 étudiant n'existe pas)
            },
            x: { grid: { display: false } }
        }
    }
});
@endif
</script>

@endsection
