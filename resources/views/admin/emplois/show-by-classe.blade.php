@extends('layouts.admin')

@section('title', "Couvertures -   $classe->nom" )

@section('admin-content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Emplois du Temps</h1>
            <p class="text-gray-600">{{ $classe->nom }} • {{ $classe->filiere->nom ?? '—' }}</p>
        </div>
        <a href="{{ route('admin.emplois.couverture.create') }}?classe_id={{ $classe->id }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2">
            <i class="fas fa-plus"></i> Nouvelle Couverture
        </a>
    </div>

    @if($emplois->isEmpty())
        <div class="bg-white rounded-3xl p-20 text-center text-gray-500">
            Aucune couverture d'emploi du temps créée pour cette classe.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($emplois as $emploi)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold text-xl">{{ $emploi->titre }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $emploi->description ?? 'Aucune description' }}</p>
                    </div>
                    @if($emploi->is_active)
                        <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-2xl font-medium">Actif</span>
                    @endif
                </div>

                <div class="mt-8 flex gap-3">
                    <a href="{{ route('admin.emplois.timetable', $emploi) }}"
                       class="flex-1 text-center py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-2xl font-medium">
                        Voir l'emploi
                    </a>
                    <form action="{{ route('admin.emplois.activate', $emploi) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-3 text-sm font-medium rounded-2xl {{ $emploi->is_active ? 'bg-gray-100 text-gray-400' : 'bg-green-600 text-white hover:bg-green-700' }}">
                            Activer
                        </button>
                    </form>
                    <form action="{{ route('admin.emplois.destroy', $emploi) }}" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Supprimer cette couverture ?')"
                                class="w-full py-3 text-sm font-medium text-red-600 border border-red-200 rounded-2xl hover:bg-red-50">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
