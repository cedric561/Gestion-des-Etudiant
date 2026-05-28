@extends('layouts.admin')

@section('title', 'Dashboard - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-gray-800 tracking-tight">
            Tableau de bord, Administrateur
        </h1>

        <p class="text-gray-600 mt-3">
            Année Académique :
            <span class="font-semibold text-blue-600">
                {{ $stats['annee_active']->libelle ?? 'Non définie' }}
            </span>
        </p>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <!-- Étudiants -->
        <div class="group bg-white rounded-3xl border border-gray-100 p-6
                    shadow-sm hover:shadow-lg transition">

            <div class="flex justify-between items-start">

                <div>
                    <p class="text-sm text-gray-500">Total Étudiants</p>
                    <p class="text-4xl font-bold text-blue-600 mt-3">
                        {{ $stats['total_etudiants'] }}
                    </p>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600
                            flex items-center justify-center text-2xl
                            group-hover:scale-110 transition">
                    <i class="bi bi-people-fill"></i>
                </div>

            </div>

        </div>

        <!-- Professeurs -->
        <div class="group bg-white rounded-3xl border border-gray-100 p-6
                    shadow-sm hover:shadow-lg transition">

            <div class="flex justify-between items-start">

                <div>
                    <p class="text-sm text-gray-500">Professeurs</p>
                    <p class="text-4xl font-bold text-emerald-600 mt-3">
                        {{ $stats['total_professeurs'] }}
                    </p>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600
                            flex items-center justify-center text-2xl
                            group-hover:scale-110 transition">
                    <i class="bi bi-person-workspace"></i>
                </div>

            </div>

        </div>

        <!-- Classes -->
        <div class="group bg-white rounded-3xl border border-gray-100 p-6
                    shadow-sm hover:shadow-lg transition">

            <div class="flex justify-between items-start">

                <div>
                    <p class="text-sm text-gray-500">Classes</p>
                    <p class="text-4xl font-bold text-violet-600 mt-3">
                        {{ $stats['total_classes'] }}
                    </p>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-violet-50 text-violet-600
                            flex items-center justify-center text-2xl
                            group-hover:scale-110 transition">
                    <i class="bi bi-building"></i>
                </div>

            </div>

        </div>

        <!-- Cours -->
        <div class="group bg-white rounded-3xl border border-gray-100 p-6
                    shadow-sm hover:shadow-lg transition">

            <div class="flex justify-between items-start">

                <div>
                    <p class="text-sm text-gray-500">Cours</p>
                    <p class="text-4xl font-bold text-amber-600 mt-3">
                        {{ $stats['total_cours'] }}
                    </p>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600
                            flex items-center justify-center text-2xl
                            group-hover:scale-110 transition">
                    <i class="bi bi-book"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- CHART -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-100
                    shadow-sm p-8">

            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Évolution des inscriptions
                </h3>
            </div>

            <div class="h-80">
                <canvas id="barChart"></canvas>
            </div>

        </div>

        <!-- DERNIERS ÉTUDIANTS -->
        <div class="lg:col-span-4 bg-white rounded-3xl border border-gray-100
                    shadow-sm p-8">

            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                Derniers étudiants
            </h3>

            @if($derniers_etudiants->count() > 0)

                <div class="space-y-4">

                    @foreach($derniers_etudiants as $etudiant)

                        <div class="flex items-center justify-between p-3
                                    rounded-2xl hover:bg-gray-50 transition">

                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ $etudiant->user->name }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ $etudiant->matricule }}
                                </p>
                            </div>

                            <span class="text-xs bg-gray-100 text-gray-600
                                         px-3 py-1 rounded-full">
                                {{ $etudiant->classe->nom ?? '—' }}
                            </span>

                        </div>

                    @endforeach

                </div>

            @else

                <p class="text-gray-500 text-center py-10">
                    Aucun étudiant inscrit
                </p>

            @endif

        </div>

    </div>

</div>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
const ctx = document.getElementById('barChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Sept', 'Oct', 'Nov', 'Déc', 'Jan', 'Fév', 'Mars'],
        datasets: [{
            label: 'Étudiants',
            data: [4, 12, 18, 25, 31, 38, 45],
            backgroundColor: '#3b82f6',
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
            x: { grid: { display: false } }
        }
    }
});
</script>

@endsection
