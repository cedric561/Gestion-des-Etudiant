@extends('layouts.etudiant')

@section('title', 'Mes Notes - MonEcole')

@section('etudiant-content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="mb-8">

        <div class="flex items-center gap-3 mb-2">

            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center">
                <i class="bi bi-journal-text text-[#243f73] text-2xl"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Mes Notes
                </h1>

                <p class="text-gray-500 mt-1">
                    Historique de toutes tes évaluations
                </p>
            </div>

        </div>

    </div>

    @if($notes->count() > 0)

        <!-- TABLE CARD -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <!-- HEADER -->
                    <thead class="bg-gray-50 border-b border-gray-100">

                        <tr class="text-xs font-semibold text-gray-500 uppercase tracking-wider">

                            <th class="px-6 py-4 text-left">Matière</th>
                            <th class="px-6 py-4 text-left">Type</th>
                            <th class="px-6 py-4 text-center">Note</th>
                            <th class="px-6 py-4 text-left">Performance</th>
                            <th class="px-6 py-4 text-left">Date</th>

                        </tr>

                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-100">

                        @foreach($notes as $note)

                            <tr class="hover:bg-blue-50/30 transition">

                                <!-- MATIERE -->
                                <td class="px-6 py-5 font-semibold text-gray-800">
                                    {{ $note->cours->matiere->nom ?? 'Matière supprimée' }}
                                </td>

                                <!-- TYPE -->
                                <td class="px-6 py-5 text-gray-600">
                                    <span class="px-3 py-1 text-xs rounded-xl bg-gray-100 text-gray-700 font-medium">
                                        {{ $note->type ?? '—' }}
                                    </span>
                                </td>

                                <!-- NOTE -->
                                <td class="px-6 py-5 text-center">
                                    <span class="text-xl font-bold
                                        {{ $note->note >= 10 ? 'text-green-600' : 'text-red-500' }}">

                                        {{ $note->note }}

                                    </span>
                                    <span class="text-gray-400">/20</span>
                                </td>

                                <!-- BAR PERFORMANCE -->
                                <td class="px-6 py-5">

                                    <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">

                                        <div class="h-full rounded-full
                                            {{ $note->note >= 10 ? 'bg-green-500' : 'bg-red-500' }}"
                                            style="width: {{ ($note->note / 20) * 100 }}%">
                                        </div>

                                    </div>

                                </td>

                                <!-- DATE -->
                                <td class="px-6 py-5 text-gray-500 text-sm">
                                    <div class="flex items-center gap-2">

                                        <i class="bi bi-calendar-event text-gray-400"></i>

                                        {{ $note->created_at->format('d/m/Y') }}

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <!-- PAGINATION -->
        <div class="mt-6">
            {{ $notes->links() }}
        </div>

    @else

        <!-- EMPTY STATE -->
        <div class="bg-white rounded-3xl border border-dashed border-gray-300 p-16 text-center">

            <div class="w-16 h-16 mx-auto bg-gray-50 rounded-2xl flex items-center justify-center mb-4">
                <i class="bi bi-journal-x text-3xl text-gray-400"></i>
            </div>

            <h3 class="text-lg font-semibold text-gray-700">
                Aucune note enregistrée
            </h3>

            <p class="text-gray-500 mt-2">
                Tes notes apparaîtront ici après les évaluations.
            </p>

        </div>

    @endif

</div>

@endsection
