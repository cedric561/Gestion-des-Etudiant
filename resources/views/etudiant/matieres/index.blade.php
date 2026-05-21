@extends('layouts.etudiant')

@section('title', 'Mes Matières - MonEcole')

@section('etudiant-content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Mes Matières</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($matieres as $matiere)
        <div class="bg-white rounded-3xl shadow p-6">
            <h3 class="font-semibold text-xl">{{ $matiere->nom }}</h3>
            <div class="mt-4 flex items-center justify-between">
                <span class="text-sm text-gray-500">Coefficient</span>
                <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-medium">
                    {{ $matiere->coefficient }}
                </span>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-20 text-gray-500">
            Aucune matière enregistrée pour le moment.
        </div>
        @endforelse
    </div>
</div>
@endsection
