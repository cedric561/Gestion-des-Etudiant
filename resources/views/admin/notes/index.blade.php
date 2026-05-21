@extends('layouts.admin')

@section('title', 'Notes par Classe - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Notes</h1>
        <p class="text-gray-600 mt-2">Sélectionnez une classe pour consulter les notes par semestre</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($classes as $classe)
        <div class="group bg-white border border-gray-200 hover:border-blue-500 hover:shadow-xl rounded-3xl p-6 transition-all duration-300">
            <div class="flex items-start gap-4">
                <!-- Icône -->
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">
                    📖
                </div>
                
                <!-- Infos -->
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-xl text-gray-800 group-hover:text-blue-600 transition-colors">
                        {{ $classe->nom }}
                    </h3>
                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                        {{ $classe->filiere->nom ?? 'Filière non assignée' }}
                    </p>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('admin.notes.show-by-classe', $classe) }}" 
                   class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-4 rounded-2xl transition-all active:scale-95">
                    Voir les notes
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-3xl p-16 text-center border border-dashed border-gray-300">
            <p class="text-gray-500 text-lg">Aucune classe enregistrée pour cette année académique.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection