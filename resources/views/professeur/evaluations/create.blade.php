@extends('layouts.professeur')

@section('title', 'Nouvelle Évaluation')

@section('prof-content')

<div class="min-h-screen bg-slate-50">
    <div class="max-w-4xl mx-auto px-6 py-8">

```
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center">
                <i class="fas fa-file-signature text-white text-xl"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-slate-900">
                    Nouvelle Évaluation
                </h1>
                <p class="text-slate-500 mt-1">
                    Créez un devoir, contrôle, examen ou projet pour vos étudiants.
                </p>
            </div>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">

        <!-- En-tête Carte -->
        <div class="px-8 py-6 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">
                Informations de l'évaluation
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Remplissez les informations ci-dessous pour créer une nouvelle évaluation.
            </p>
        </div>

        <form method="POST" action="{{ route('professeur.evaluations.store') }}">
            @csrf

            <div class="p-8">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Cours -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Cours <span class="text-red-500">*</span>
                        </label>

                        <select name="cours_id"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">
                            <option value="">Sélectionner un cours</option>

                            @foreach($cours as $c)
                                <option value="{{ $c->id }}">
                                    {{ $c->matiere->nom }} — {{ $c->classe->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Titre -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Titre de l'évaluation
                        </label>

                        <input type="text"
                               name="titre"
                               required
                               placeholder="Ex : Contrôle de Mathématiques - Chapitre 5"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Type d'évaluation
                        </label>

                        <select name="type"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">
                            <option value="">Choisir un type</option>
                            <option value="Devoir">Devoir</option>
                            <option value="Contrôle">Contrôle</option>
                            <option value="Examen">Examen</option>
                            <option value="TP">TP</option>
                            <option value="Projet">Projet</option>
                            <option value="Participation">Participation</option>
                        </select>
                    </div>

                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Date de l'évaluation
                        </label>

                        <input type="date"
                               name="date_evaluation"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">
                    </div>

                    <!-- Semestre -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Semestre
                        </label>

                        <select name="semestre"
                                required
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">
                            <option value="Semestre 1">Semestre 1</option>
                            <option value="Semestre 2">Semestre 2</option>
                        </select>
                    </div>

                    <!-- Coefficient -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Coefficient
                        </label>

                        <input type="number"
                               name="coefficient"
                               value="1"
                               min="0.5"
                               max="5"
                               step="0.5"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">
                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row gap-4 justify-end">

                <a href="{{ route('professeur.evaluations.index') }}"
                   class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 font-medium hover:bg-white transition text-center">
                    Annuler
                </a>

                <button type="submit"
                        class="px-8 py-3 rounded-xl bg-slate-900 text-white font-medium hover:bg-slate-800 transition">
                    <i class="fas fa-save mr-2"></i>
                    Créer l'évaluation
                </button>

            </div>

        </form>

    </div>

</div>
```

</div>

@endsection
