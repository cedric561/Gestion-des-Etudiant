@extends('layouts.admin')

@section('title', 'Gestion des Classes - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto">

    <!-- Header avec Filtre -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Classes</h1>

        <div class="flex items-center gap-4 w-full sm:w-auto">

            <!-- Filtre par Filière -->
            <form method="GET" class="flex-1 sm:flex-none">
                <select name="filiere_id" onchange="this.form.submit()"
                        class="w-full sm:w-80 border border-gray-300 rounded-2xl px-5 py-3.5
                               focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                               transition-all appearance-none bg-white">
                    <option value="">Toutes les filières</option>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}"
                                {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>
                            {{ $filiere->nom }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Bouton Nouvelle Classe -->
            <a href="{{ route('admin.classes.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl
                      flex items-center gap-2 font-medium transition-all whitespace-nowrap">
                <i class="fas fa-plus"></i> Nouvelle Classe
            </a>
        </div>
    </div>

    <!-- Message de succès -->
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
                    <th class="px-6 py-5 text-left font-semibold">Nom de la Classe</th>
                    <th class="px-6 py-5 text-left font-semibold">Niveau</th>
                    <th class="px-6 py-5 text-left font-semibold">Filière</th>
                    <th class="px-6 py-5 text-left font-semibold">Année Académique</th>
                    <th class="px-6 py-5 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($classes as $classe)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $classe->nom }}</td>
                    <td class="px-6 py-5">{{ $classe->niveau }}</td>
                    <td class="px-6 py-5">{{ $classe->filiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $classe->anneeAcademique->libelle ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.classes.edit', $classe) }}" class="text-amber-600 hover:text-amber-700 px-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.classes.destroy', $classe) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cette classe ?')"
                                    class="text-red-600 hover:text-red-700 px-3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-500">
                        Aucune classe trouvée pour cette filière.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $classes->links() }}
    </div>
</div>
@endsection
