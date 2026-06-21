@extends('layouts.admin')

@section('title', 'Créer un Nouveau Cours - MonEcole')

@section('admin-content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">
            Créer un Nouveau Cours
        </h1>

        <p class="mt-2 text-slate-500">
            Année académique :
            <span class="font-semibold">
                {{ $anneeActive->libelle ?? 'Non définie' }}
            </span>
        </p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">

        <form method="POST" action="{{ route('admin.cours.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Matière -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Matière *
                    </label>
                    <select id="matiereSelect" name="matiere_id" required>
                        <option value="">Sélectionner une matière</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}">
                                {{ $matiere->nom }} (Coeff: {{ $matiere->coefficient }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Professeur -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Professeur *
                    </label>
                    <select id="professeurSelect" name="professeur_id" required>
                        <option value="">Sélectionner un professeur</option>
                        @foreach($professeurs as $prof)
                            <option value="{{ $prof->id }}">
                                {{ $prof->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Classe *
                    </label>
                    <select id="classeSelect" name="classe_id" required>
                        <option value="">Sélectionner une classe</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">
                                {{ $classe->nom }} ({{ $classe->filiere->nom ?? 'Sans filière' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Salle -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Salle
                    </label>
                    <select id="salleSelect" name="salle_id">
                        <option value="">Sans salle</option>
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}">
                                {{ $salle->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="mt-10 flex flex-col md:flex-row gap-4">
                <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-2xl font-semibold transition">
                    Créer le cours
                </button>
                <a href="{{ route('admin.cours.index') }}"
                   class="flex-1 text-center py-4 rounded-2xl border border-slate-200 hover:bg-slate-50 font-medium transition">
                    Annuler
                </a>
            </div>

        </form>

    </div>
</div>

        <style>
/* Cadre du select agrandi */
.ts-wrapper .ts-control {
    min-height: 72px;            /* plus grand cadre */
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    padding: 20px;               /* plus d’espace interne */
    font-size: 17px;             /* texte plus grand */
    background-color: #fff;
    cursor: pointer;
}

/* Supprimer le curseur clignotant */
.ts-wrapper.single .ts-control input {
    display: none !important;
}

.ts-wrapper.focus .ts-control {
    border-color: #6366f1;
    box-shadow: 0 0 0 4px rgba(99,102,241,.15);
}

/* Liste déroulante agrandie et espacée */
.ts-dropdown {
    border: none;
    border-radius: 18px;
    margin-top: 10px;
    box-shadow: 0 12px 18px -3px rgba(0,0,0,.1),
                0 6px 8px -4px rgba(0,0,0,.1);
}

/* Chaque option avec plus d’espace */
.ts-dropdown .option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 22px;          /* options bien espacées */
    font-size: 16px;
}

/* Point bleu devant chaque option */
.ts-dropdown .option::before {
    content: "•";
    color: #3b82f6;
    font-size: 22px;
    line-height: 1;
}

.ts-dropdown .option:hover {
    background: #eef2ff;
}

.ts-dropdown .active {
    background: #eef2ff;
    color: #4338ca;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const config = {
        create: false,          // pas de saisie libre
        allowEmptyOption: true,
        maxOptions: 100,
        searchField: ['text'],
        placeholder: 'Sélectionner...',
        hideSelected: true,
        closeAfterSelect: true
    };

    new TomSelect('#matiereSelect', config);
    new TomSelect('#professeurSelect', config);
    new TomSelect('#classeSelect', config);
    new TomSelect('#salleSelect', config);
});
</script>


@endsection
