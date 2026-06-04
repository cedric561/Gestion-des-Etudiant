@extends('layouts.admin')

@section('title', 'Modifier Classe - EduGest')

@section('admin-content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-8">
            Modifier la Classe
        </h2>

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.classes.update', ['class' => $classe->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Nom --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom de la classe *
                    </label>

                    <input
                        type="text"
                        name="nom"
                        value="{{ old('nom', $classe->nom) }}"
                        required
                        class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                    >
                </div>

                {{-- Niveau --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Niveau *
                    </label>

                    <input
                        type="text"
                        name="niveau"
                        value="{{ old('niveau', $classe->niveau) }}"
                        required
                        class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                    >
                </div>

                {{-- Filière --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Filière *
                    </label>

                    <select
                        name="filiere_id"
                        required
                        class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition"
                    >
                        <option value="">Sélectionner une filière</option>

                        @foreach($filieres as $filiere)
                            <option
                                value="{{ $filiere->id }}"
                                {{ old('filiere_id', $classe->filiere_id) == $filiere->id ? 'selected' : '' }}
                            >
                                {{ $filiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="mt-10 flex flex-col sm:flex-row gap-4">

                <button
                    type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold transition"
                >
                    Enregistrer les modifications
                </button>

                <a
                    href="{{ route('admin.classes.index') }}"
                    class="flex-1 text-center border border-gray-300 hover:bg-gray-50 py-4 rounded-2xl font-semibold transition"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
