@extends('layouts.admin')

@section('title', 'Emplois du Temps - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Emplois du Temps</h1>

        <div class="flex gap-3">
            <form method="GET" class="flex gap-3">
                <select name="classe_id" onchange="this.form.submit()"
                        class="border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                    @endforeach
                </select>
            </form>

            <a  href="{{ route('admin.emplois.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl
                      flex items-center gap-2 font-medium transition-all whitespace-nowrap">
                <i class="fas fa-plus"></i> Ajouter un Horaire
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left">Jour</th>
                    <th class="px-6 py-4 text-left">Horaire</th>
                    <th class="px-6 py-4 text-left">Matière</th>
                    <th class="px-6 py-4 text-left">Professeur</th>
                    <th class="px-6 py-4 text-left">Classe</th>
                    <th class="px-6 py-4 text-left">Salle</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($emplois as $emploi)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-5 font-medium">{{ $emploi->jour }}</td>
                    <td class="px-6 py-5">{{ $emploi->heure_debut }} - {{ $emploi->heure_fin }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->matiere->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->professeur->user->name ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->classe->nom ?? '—' }}</td>
                    <td class="px-6 py-5">{{ $emploi->cours->salle->nom ?? '—' }}</td>
                    <td class="px-6 py-5 text-right">
                        <a href="#" class="text-amber-600 hover:text-amber-700 px-3"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.emplois.destroy', $emploi) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Supprimer cet horaire ?')" class="text-red-600 hover:text-red-700 px-3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-12 text-gray-500">Aucun emploi du temps trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $emplois->links() }}
</div>
@endsection
