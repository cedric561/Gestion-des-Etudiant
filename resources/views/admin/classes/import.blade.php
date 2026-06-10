@extends('layouts.admin')
@section('title', 'Gestion des Notes - MonEcole')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Importation des Classes
        </h1>

        <p class="text-gray-500 mt-2">
            Importez vos classes facilement à partir d'un fichier Excel ou CSV.
        </p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">
                    <div class="flex items-center gap-2 font-semibold mb-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Des erreurs ont été détectées</span>
                    </div>

                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulaire --}}
            <form action="{{ route('admin.classes.import') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Upload Zone --}}
                <div class="mb-8">

                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Sélectionnez votre fichier
                    </label>

                    <div class="border-2 border-dashed border-blue-200 rounded-3xl p-10 text-center hover:border-blue-400 transition">

                        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-file-excel text-2xl text-blue-600"></i>
                        </div>

                        <h3 class="text-lg font-semibold text-gray-800 mb-2">
                            Importer un fichier de classes
                        </h3>

                        <p class="text-sm text-gray-500 mb-6">
                            Formats acceptés : CSV, XLS, XLSX
                        </p>

                        <input
                            type="file"
                            name="file"
                            accept=".csv,.xls,.xlsx"
                            required
                            class="block w-full text-sm text-gray-600
                                   file:mr-4
                                   file:py-3
                                   file:px-5
                                   file:rounded-xl
                                   file:border-0
                                   file:bg-blue-600
                                   file:text-white
                                   file:font-medium
                                   hover:file:bg-blue-700
                                   cursor-pointer">
                    </div>

                </div>

                {{-- Informations --}}
                <div class="mb-8 bg-blue-50 border border-blue-100 rounded-2xl p-5">

                    <div class="flex items-start gap-3">

                        <i class="fas fa-info-circle text-blue-600 mt-1"></i>

                        <div>
                            <h4 class="font-semibold text-blue-800 mb-1">
                                Recommandations
                            </h4>

                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Vérifiez que le fichier contient toutes les colonnes nécessaires.</li>
                                <li>• Les formats CSV, XLS et XLSX sont pris en charge.</li>
                                <li>• Évitez les lignes vides pour une importation optimale.</li>
                            </ul>
                        </div>

                    </div>

                </div>

                {{-- Boutons --}}
                <div class="flex flex-col sm:flex-row gap-3">

                    <a href="{{ route('admin.classes.index') }}"
                       class="flex-1 border border-gray-200 hover:bg-gray-50 py-3.5 rounded-2xl text-center font-medium text-gray-700 transition">

                        Retour

                    </a>

                    <button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-2xl font-medium transition flex items-center justify-center gap-2">

                        <i class="fas fa-upload"></i>
                        Importer les Classes

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
