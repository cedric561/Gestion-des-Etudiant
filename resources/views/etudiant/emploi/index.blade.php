@extends('layouts.etudiant')

@section('title', 'Emploi du Temps - EduGest')

@section('etudiant-content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Mon Emploi du Temps</h1>

    @if($emplois->count() > 0)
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
                    @foreach($emplois as $emp)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5 font-medium">{{ $emp->jour }}</td>
                        <td class="px-6 py-5">{{ $emp->heure_debut }} - {{ $emp->heure_fin }}</td>
                        <td class="px-6 py-5 font-medium">{{ $emp->cours->matiere->nom }}</td>
                        <td class="px-6 py-5">{{ $emp->cours->classe->nom }}</td>
                        <td class="px-6 py-5 text-gray-600">{{ $emp->cours->salle->nom ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-3xl shadow p-16 text-center">
            <p class="text-gray-500 text-lg">Aucun cours programmé pour le moment.</p>
        </div>
    @endif
</div>
@endsection
