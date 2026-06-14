@extends('layouts.etudiant')

@section('title', 'Mon Emploi du Temps')

@section('etudiant-content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <h2 class="text-2xl font-bold mb-6">Mon Emploi du Temps</h2>

    @if(auth()->user()->etudiant->classe->emploiActif)
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="font-semibold text-xl mb-6">
                {{ auth()->user()->etudiant->classe->emploiActif->titre }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Ici tu pourras afficher le contenu JSON de l'emploi du temps --}}
                <pre class="bg-gray-50 p-6 rounded-2xl text-sm overflow-auto">
                    {{ json_encode(auth()->user()->etudiant->classe->emploiActif->contenu, JSON_PRETTY_PRINT) }}
                </pre>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-3xl p-12 text-center">
            <p class="text-yellow-700">Aucun emploi du temps n'a encore été activé pour votre classe.</p>
        </div>
    @endif

</div>
@endsection
