@extends('layouts.admin')

@section('title', 'Notes - {{ $classe->nom }} - EduGest')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Notes de {{ $classe->nom }}</h1>
            <p class="text-gray-600">{{ $classe->filiere->nom ?? '' }}</p>
        </div>
        <a href="{{ route('admin.notes.index') }}" class="text-blue-600 hover:underline">
            ← Retour aux classes
        </a>
    </div>

    <!-- Semestre 1 -->
    <div class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-3">
            <span class="text-emerald-600">●</span> Semestre 1
        </h2>
        @include('admin.notes.partials.table', ['notes' => $notesSem1])
    </div>

    <!-- Semestre 2 -->
    <div>
        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-3">
            <span class="text-amber-600">●</span> Semestre 2
        </h2>
        @include('admin.notes.partials.table', ['notes' => $notesSem2])
    </div>
</div>
@endsection