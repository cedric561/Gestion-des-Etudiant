@extends('layouts.admin')
@section('title', 'Importer des Professeurs')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Importation des Professeurs
        </h1>
        <p class="text-gray-500 mt-2">
            Importez vos professeurs à partir d'un fichier CSV, XLS ou XLSX.
        </p>
    </div>

    <!-- Carte principale -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg">
                <div class="font-semibold mb-2">
                    Des erreurs ont été détectées :
                </div>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.professeurs.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Fichier à importer
                </label>

                <div class="border-2 border-dashed border-indigo-300 rounded-xl p-8 text-center hover:border-indigo-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-12 h-12 mx-auto text-indigo-500 mb-3"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>

                    <p class="text-gray-600 mb-2">
                        Glissez votre fichier ici ou cliquez pour le sélectionner
                    </p>

                    <input
                        type="file"
                        name="file"
                        accept=".csv,.xlsx,.xls"
                        class="block w-full text-sm text-gray-600
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-lg file:border-0
                        file:bg-indigo-600 file:text-white
                        hover:file:bg-indigo-700
                        cursor-pointer"
                        required>
                </div>

                <p class="text-xs text-gray-500 mt-2">
                    Formats acceptés : CSV, XLS, XLSX
                </p>
            </div>

            <div class="mt-8 flex justify-end">
                <button
                    type="submit"
                    class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl shadow-md hover:bg-indigo-700 transition duration-200">
                    Importer les Professeurs
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
