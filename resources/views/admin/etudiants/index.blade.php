@extends('layouts.admin')

@section('title', 'Gestion des Étudiants - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Gestion des Étudiants</h1>
            <p class="text-gray-600 mt-1">Liste complète des étudiants inscrits</p>
        </div>
        
        <div class="flex items-center gap-5  w-full sm:w-auto">
            
            <!-- Filtre par Classe -->
            <form  method="GET" class="flex-1 sm:flex-none mt-4">
                <select name="classe_id" 
                        onchange="this.form.submit()" 
                        class="w-full sm:w-80 border border-gray-300 rounded-2xl px-5 py-3.5 text-gray-700 
                                 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 
                                 transition-all appearance-none bg-white shadow-sm">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" 
                                {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }} 
                            @if($classe->filiere)
                                — {{ $classe->filiere->nom }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Bouton Nouvel Étudiant -->
            <a href="{{ route('admin.etudiants.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl 
                      flex items-center gap-2 font-medium transition-all whitespace-nowrap shadow-sm">
                <i class="fas fa-plus"></i> 
                Nouvel Étudiant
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
                    <th class="px-6 py-5 text-left font-semibold">Matricule</th>
                    <th class="px-6 py-5 text-left font-semibold">Nom Complet</th>
                    <th class="px-6 py-5 text-left font-semibold">Email</th>
                    <th class="px-6 py-5 text-left font-semibold">Classe</th>
                    <th class="px-6 py-5 text-left font-semibold">Filière</th>
                    <th class="px-6 py-5 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($etudiants as $etudiant)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-5 font-medium text-gray-800">{{ $etudiant->matricule }}</td>
                    <td class="px-6 py-5">{{ $etudiant->user->name }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $etudiant->user->email }}</td>
                    <td class="px-6 py-5">{{ $etudiant->classe->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-gray-600">{{ $etudiant->filiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('admin.etudiants.edit', $etudiant) }}" 
                           class="inline-flex items-center justify-center w-9 h-9 text-amber-600 hover:text-amber-700 hover:bg-amber-100 rounded-xl transition">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.etudiants.destroy', $etudiant) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Supprimer cet étudiant ? Cette action est irréversible.')" 
                                    class="inline-flex items-center justify-center w-9 h-9 text-red-600 hover:text-red-700 hover:bg-red-100 rounded-xl transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16 text-gray-500">
                        Aucun étudiant trouvé pour cette classe.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $etudiants->links() }}
    </div>
</div>
@endsection