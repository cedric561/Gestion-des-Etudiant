@extends('layouts.admin')

@section('title', 'Filières - MonEcole')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex justify-between items-end mb-10">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Gestion des Filières
            </h1>

            <p class="text-gray-600 mt-1">
                Organisez les filières de votre établissement
            </p>
        </div>

        <a href="{{ route('admin.filieres.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl flex items-center gap-3 font-medium transition duration-200 shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i>
            Nouvelle Filière
        </a>
    </div>

    <!-- Message succès -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($filieres->count() > 0)

        <!-- Tableau -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">

            <table class="w-full">

                <!-- Head -->
                <thead class="bg-blue-50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-left font-semibold text-gray-700">
                            Nom de la Filière
                        </th>

                        <th class="px-8 py-5 text-left font-semibold text-gray-700">
                            Description
                        </th>

                        <th class="px-8 py-5 text-right font-semibold text-gray-700">
                            Actions
                        </th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="divide-y divide-gray-100">

                    @foreach($filieres as $filiere)

                    <tr class="hover:bg-blue-50/40 transition duration-200 group">

                        <!-- Nom -->
                        <td class="px-8 py-6">
                            <div class="font-semibold text-gray-800">
                                {{ $filiere->nom }}
                            </div>
                        </td>

                        <!-- Description -->
                        <td class="px-8 py-6 text-gray-600">

                            {!! $filiere->description
                                ? e($filiere->description)
                                : '<span class="text-gray-400 italic">Aucune description</span>'
                            !!}

                        </td>

                        <!-- Actions -->
                        <td class="px-8 py-6 text-right">

                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition duration-200">

                                <!-- Edit -->
                                <a href="{{ route('admin.filieres.edit', $filiere) }}"
                                   class="p-3 text-amber-600 hover:bg-amber-100 rounded-xl transition">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.filieres.destroy', $filiere) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Supprimer cette filière ?')"
                                            class="p-3 text-red-600 hover:bg-red-100 rounded-xl transition">

                                        <i class="fas fa-trash"></i>

                                    </button>
                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <!-- Empty State -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-20 text-center">

            <div class="mx-auto w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center text-4xl mb-6">
                📚
            </div>

            <h3 class="text-2xl font-semibold text-gray-800">
                Aucune filière enregistrée
            </h3>

            <p class="text-gray-500 mt-3 max-w-md mx-auto">
                Commencez par créer vos premières filières pour organiser vos formations.
            </p>

            <a href="{{ route('admin.filieres.create') }}"
               class="mt-8 inline-flex items-center gap-3 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-medium transition duration-200 shadow-sm hover:shadow-md">

                <i class="fas fa-plus"></i>

                Créer la première filière

            </a>

        </div>

    @endif

</div>
@endsection
