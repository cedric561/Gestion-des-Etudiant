@extends('layouts.admin')
@section('title', 'Import des salles')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Importation des Salles
        </h1>

        <p class="text-gray-500 mt-2">
            Importez vos salles rapidement via un fichier Excel ou CSV.
        </p>
    </div>

    {{-- CARD --}}
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">

        {{-- CONTENT --}}
        <div class="p-6">

            {{-- ALERTS --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl">
                    <div class="font-semibold mb-2">
                        Des erreurs ont été détectées
                    </div>

                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('admin.salles.import') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- UPLOAD ZONE --}}
                <div class="mb-8">

                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Sélectionner un fichier
                    </label>

                    <div class="border-2 border-dashed border-blue-200 rounded-3xl p-10 text-center hover:border-blue-400 transition">

                        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-file-upload text-2xl text-blue-600"></i>
                        </div>

                        <h3 class="font-semibold text-gray-800 mb-2">
                            Glissez ou sélectionnez votre fichier
                        </h3>

                        <p class="text-sm text-gray-500 mb-6">
                            CSV, XLS, XLSX, TXT, ODS acceptés
                        </p>

                        <input
                            type="file"
                            name="file"
                            required
                            accept=".csv,.xlsx,.xls,.txt,.ods"
                            class="block w-full text-sm text-gray-600
                                   file:mr-4 file:py-3 file:px-5
                                   file:rounded-xl file:border-0
                                   file:bg-blue-600 file:text-white
                                   hover:file:bg-blue-700 cursor-pointer">
                    </div>

                </div>

                {{-- INFORMATIONS --}}
                <div class="mb-8 bg-blue-50 border border-blue-100 rounded-2xl p-5">

                    <div class="flex items-start gap-3">

                        <i class="fas fa-info-circle text-blue-600 mt-1"></i>

                        <div>
                            <h4 class="font-semibold text-blue-800 mb-1">
                                Consignes importantes
                            </h4>

                            <ul class="text-sm text-blue-700 space-y-1">
                                <li>• Vérifiez que les colonnes sont bien structurées (Nom, Code...).</li>
                                <li>• Évitez les lignes vides dans le fichier.</li>
                                <li>• Les doublons peuvent être ignorés automatiquement.</li>
                            </ul>
                        </div>

                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="flex flex-col sm:flex-row gap-3">

                    <a href="{{ url()->previous() }}"
                       class="flex-1 border border-gray-200 hover:bg-gray-50 py-3.5 rounded-2xl text-center font-medium text-gray-700 transition">

                        ← Retour

                    </a>

                    <button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-2xl font-medium transition flex items-center justify-center gap-2">

                        <i class="fas fa-upload"></i>
                        Importer les Salles

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
