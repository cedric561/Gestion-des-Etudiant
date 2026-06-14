@extends('layouts.admin')

@section('title', 'Emplois du Temps')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Emplois du Temps</h1>
        <a href="{{ route('admin.emplois.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2">
            <i class="fas fa-plus"></i> Nouvel Emploi du Temps
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $classe)
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex justify-between">
                <div>
                    <h3 class="font-semibold text-xl">{{ $classe->nom }}</h3>
                    <p class="text-sm text-gray-500">{{ $classe->filiere->nom ?? '—' }}</p>
                </div>
                @if($classe->emploisDuTemps->where('is_active', true)->count() > 0)
                    <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-2xl font-medium">Actif</span>
                @endif
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.emplois.show-by-classe', $classe) }}"
                   class="flex-1 text-center py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-2xl font-medium">
                    Voir l'emploi
                </a>
                <a href="{{ route('admin.emplois.create') }}?classe_id={{ $classe->id }}"
                   class="flex-1 text-center py-3 border border-gray-300 hover:bg-gray-50 rounded-2xl font-medium">
                    + Créneau
                </a>
            </div>
        </div>
        @empty
        <p>Aucune classe trouvée.</p>
        @endforelse
    </div>
</div>
@endsection
