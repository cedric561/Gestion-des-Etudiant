@extends('layouts.professeur')

@section('title', 'Saisir les Notes')

@section('prof-content')

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Saisir les Notes</h1>
        <p class="text-gray-600">Choisissez une évaluation pour entrer les notes des étudiants</p>
    </div>

    @if($evaluations->isEmpty())
        <div class="bg-white rounded-3xl p-16 text-center text-gray-500">
            Vous n'avez pas encore créé d'évaluation.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($evaluations as $evaluation)
                <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100 hover:shadow transition">
                    <h3 class="font-semibold">{{ $evaluation->titre }}</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $evaluation->cours->matiere->nom }} - {{ $evaluation->cours->classe->nom }}
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        {{ $evaluation->type }} • {{ $evaluation->date_evaluation ? $evaluation->date_evaluation->format('d/m/Y') : '' }}
                    </p>

                    <a href="{{ route('professeur.notes.create-for-evaluation', $evaluation) }}"
                       class="mt-6 block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-2xl font-medium">
                        Saisir les notes
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection
