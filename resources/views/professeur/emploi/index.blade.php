@extends('layouts.professeur')

@section('title', 'Emploi du Temps - EduGest')

@section('prof-content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Mon Emploi du Temps</h1>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left">Jour</th>
                    <th class="px-6 py-5 text-left">Horaire</th>
                    <th class="px-6 py-5 text-left">Matière</th>
                    <th class="px-6 py-5 text-left">Classe</th>
                    <th class="px-6 py-5 text-left">Salle</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($emplois as $emp)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-semibold">{{ $emp->jour }}</td>
                    <td class="px-6 py-5">{{ $emp->heure_debut }} - {{ $emp->heure_fin }}</td>
                    <td class="px-6 py-5 font-medium">{{ $emp->cours->matiere->nom }}</td>
                    <td class="px-6 py-5">{{ $emp->cours->classe->nom }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $emp->cours->salle->nom ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-20 text-gray-500">
                        Aucun cours programmé pour le moment
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
