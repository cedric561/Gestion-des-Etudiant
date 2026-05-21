@extends('layouts.professeur')

@section('title', "Notes - {{ $classe->nom }}")

@section('prof-content')
<div class="max-w-7xl mx-auto">
    
    <!-- Header -->
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Notes de {{ $classe->nom }}</h1>
            <p class="text-gray-600">{{ $classe->filiere->nom ?? '—' }}</p>
        </div>
        
        <a href="{{ route('professeur.notes.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3.5 rounded-2xl flex items-center gap-2 font-medium transition-all">
            <i class="fas fa-plus"></i> Ajouter une Note
        </a>
    </div>

    <!-- Semestre 1 -->
    <div class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-3">
            <span class="w-4 h-4 bg-blue-500 rounded-full"></span>
            Semestre 1
        </h2>
        @include('professeur.notes.partials.table', ['notes' => $notesSem1])
    </div>

    <!-- Semestre 2 -->
    <div>
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-3">
            <span class="w-4 h-4 bg-emerald-500 rounded-full"></span>
            Semestre 2
        </h2>
        @include('professeur.notes.partials.table', ['notes' => $notesSem2])
    </div>

</div>
@endsection