@extends('layouts.professeur')

@section('title', 'Nouvelle Évaluation')

@section('prof-content')

<div class="min-h-screen bg-slate-50">
    <div class="max-w-4xl mx-auto px-6 py-8">

        <!-- HEADER -->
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
                        Créez un devoir, contrôle, examen ou projet.
                    </p>
                </div>
            </div>
        </div>

        <!-- FORM -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">

            <div class="px-8 py-6 border-b border-slate-100">
                <h2 class="text-lg font-semibold text-slate-900">
                    Informations de l'évaluation
                </h2>
            </div>

            <form method="POST" action="{{ route('professeur.evaluations.store') }}">
                @csrf

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                     <!-- TITRE -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Titre</label>

                        <input type="text" name="titre"
                               class="w-full px-4 py-3 border rounded-xl"
                               placeholder="Ex : Contrôle de Mathématiques">
                    </div>

                    <!-- ================= COURS ================= -->
                    <div class="md:col-span-2 relative dropdown" data-target="cours_id">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Cours *</label>

                        <button type="button" class="dropdown-btn w-full px-4 py-3 border rounded-xl flex justify-between bg-white">
                            <span class="dropdown-text text-slate-500">Sélectionner un cours</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <div class="dropdown-menu hidden absolute z-50 mt-2 w-full bg-white border rounded-xl shadow max-h-60 overflow-y-auto">
                            @foreach($cours as $c)
                                <div class="dropdown-item px-4 py-3 hover:bg-slate-50 cursor-pointer"
                                     data-value="{{ $c->id }}"
                                     data-text="{{ $c->matiere->nom }} — {{ $c->classe->nom }}">
                                    {{ $c->matiere->nom }} — {{ $c->classe->nom }}
                                </div>
                            @endforeach
                        </div>

                        <input type="hidden" name="cours_id" id="cours_id" required>
                    </div>

                    <!-- ================= TYPE ================= -->
                    <div class="relative dropdown" data-target="type">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Type *</label>

                        <button type="button" class="dropdown-btn w-full px-4 py-3 border rounded-xl flex justify-between bg-white">
                            <span class="dropdown-text text-slate-500">Choisir un type</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <div class="dropdown-menu hidden absolute z-50 mt-2 w-full bg-white border rounded-xl shadow max-h-60 overflow-y-auto">

                            @foreach(['Devoir','Contrôle','Examen','TP','Projet','Participation'] as $type)
                                <div class="dropdown-item px-4 py-3 hover:bg-slate-50 cursor-pointer"
                                     data-value="{{ $type }}"
                                     data-text="{{ $type }}">
                                    {{ $type }}
                                </div>
                            @endforeach

                        </div>

                        <input type="hidden" name="type" id="type" required>
                    </div>

                    <!-- ================= SEMESTRE ================= -->
                    <div class="relative dropdown" data-target="semestre">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Semestre *</label>

                        <button type="button" class="dropdown-btn w-full px-4 py-3 border rounded-xl flex justify-between bg-white">
                            <span class="dropdown-text text-slate-500">Choisir un semestre</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <div class="dropdown-menu hidden absolute z-50 mt-2 w-full bg-white border rounded-xl shadow">

                            <div class="dropdown-item px-4 py-3 hover:bg-slate-50 cursor-pointer"
                                 data-value="Semestre 1"
                                 data-text="Semestre 1">
                                Semestre 1
                            </div>

                            <div class="dropdown-item px-4 py-3 hover:bg-slate-50 cursor-pointer"
                                 data-value="Semestre 2"
                                 data-text="Semestre 2">
                                Semestre 2
                            </div>

                        </div>

                        <input type="hidden" name="semestre" id="semestre" required>
                    </div>



                    <!-- DATE -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Date</label>
                        <input type="date" name="date_evaluation"
                               class="w-full px-4 py-3 border rounded-xl">
                    </div>

                    <!-- COEFF -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Coefficient</label>
                        <input type="number" name="coefficient" value="1" min="0.5" max="5" step="0.5"
                               class="w-full px-4 py-3 border rounded-xl">
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="px-8 py-6 bg-slate-50 border-t flex justify-end gap-4">

                    <a href="{{ route('professeur.evaluations.index') }}"
                       class="px-6 py-3 border rounded-xl">
                        Annuler
                    </a>

                    <button type="submit"
                            class="px-8 py-3 bg-slate-900 text-white rounded-xl">
                        Créer
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

<!-- ================= JS GLOBAL DROPDOWN ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    const dropdowns = document.querySelectorAll('.dropdown');

    dropdowns.forEach(dropdown => {

        const btn = dropdown.querySelector('.dropdown-btn');
        const menu = dropdown.querySelector('.dropdown-menu');
        const text = dropdown.querySelector('.dropdown-text');
        const hidden = dropdown.querySelector('input[type="hidden"]');

        // OPEN / CLOSE
        btn.addEventListener('click', (e) => {
            e.stopPropagation();

            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m !== menu) m.classList.add('hidden');
            });

            menu.classList.toggle('hidden');
        });

        // SELECT ITEM
        dropdown.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', () => {

                text.textContent = item.dataset.text;
                text.classList.remove('text-slate-500');

                hidden.value = item.dataset.value;

                menu.classList.add('hidden');
            });
        });

    });

    // CLOSE OUTSIDE
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            m.classList.add('hidden');
        });
    });

});
</script>

@endsection
