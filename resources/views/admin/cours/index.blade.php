@extends('layouts.admin')

@section('title', 'Gestion des Cours - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Cours</h1>

        <div class="flex items-center gap-4 w-full sm:w-auto">

            <!-- Filtre par Professeur -->
            <form method="GET" class="flex-1 sm:flex-none">
                <select name="professeur_id" onchange="this.form.submit()"
                        class="w-full sm:w-80 border border-gray-300 rounded-2xl px-5 py-3.5
                               focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                               transition-all appearance-none bg-white">
                    <option value="">Tous les professeurs</option>
                    @foreach($professeurs as $prof)
                        <option value="{{ $prof->id }}"
                                {{ request('professeur_id') == $prof->id ? 'selected' : '' }}>
                            {{ $prof->user->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Bouton Ajouter -->
            <a href="{{ route('admin.cours.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl
                      flex items-center gap-2 font-medium transition-all whitespace-nowrap">
                <i class="fas fa-plus"></i> Nouveau Cours
            </a>
        </div>
    </div>

    <!-- Message succès -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-3 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tableau -->
    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-5 text-left font-semibold">Matière</th>
                    <th class="px-6 py-5 text-left font-semibold">Professeur</th>
                    <th class="px-6 py-5 text-left font-semibold">Classe</th>
                    <th class="px-6 py-5 text-left font-semibold">Salle</th>
                    <th class="px-6 py-5 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($cours as $cour)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5">{{ $cour->matiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $cour->professeur->user->name ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $cour->classe->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $cour->salle->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.cours.edit', $cour) }}" class="text-amber-600 hover:text-amber-700 px-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.cours.destroy', $cour) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Supprimer ce cours ?')" class="text-red-600 hover:text-red-700 px-3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-500">
                        Aucun cours trouvé pour ce professeur.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $cours->links() }}
    </div>
</div>
@endsection
