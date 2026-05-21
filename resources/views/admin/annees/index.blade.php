@extends('layouts.admin')

@section('title', 'Années Académiques - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Années Académiques</h1>
        <button onclick="document.getElementById('createModal').classList.remove('hidden')"
                class="bg-blue-600 text-white px-5 py-3 rounded-xl flex items-center gap-2 hover:bg-blue-700">
            <i class="fas fa-plus"></i> Nouvelle Année
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Libellé</th>
                    <th class="px-6 py-4 text-left">Statut</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($annees as $annee)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5">{{ $loop->iteration }}</td>
                    <td class="px-6 py-5 font-medium">{{ $annee->libelle }}</td>
                    <td class="px-6 py-5">
                        @if($annee->active)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Active</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-5 text-right">
                        @if(!$annee->active)
                            <form action="{{ route('admin.annee.active') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="annee_id" value="{{ $annee->id }}">
                                <button type="submit" class="text-green-600 hover:text-green-700 font-medium">Activer</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">Aucune année académique enregistrée</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Nouvelle Année -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-8">
            <h2 class="text-2xl font-bold mb-6">Nouvelle Année Académique</h2>
            <form method="POST" action="{{ route('admin.annees.store') }}">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Libellé de l'année *</label>
                    <input type="text" name="libelle" placeholder="2026-2027"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')"
                            class="flex-1 py-3 border rounded-xl">Annuler</button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl">Créer l'année</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
