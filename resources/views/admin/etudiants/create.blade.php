@extends('layouts.admin')

@section('title', 'Ajouter un Nouvel Étudiant - MonEcole')

@section('admin-content')




<div class="max-w-4xl mx-auto px-4 py-9">

    <!-- HEADER -->


    <!-- CARD -->
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-8 lg:p-10">

        <form method="POST"
              action="{{ route('admin.etudiants.store') }}">

            @csrf

            <!-- GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- NOM -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet *
                    </label>

                    <input type="text"
                           name="name"
                           required
                           placeholder="Ex: Jean Dupont"
                           class="w-full border border-gray-200 rounded-2xl
                                  px-5 py-4 text-gray-700
                                  focus:outline-none focus:ring-4
                                  focus:ring-violet-100 focus:border-violet-500
                                  transition">

                </div>

                <!-- EMAIL -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email *
                    </label>

                    <input type="email"
                           name="email"
                           required
                           placeholder="jean@email.com"
                           class="w-full border border-gray-200 rounded-2xl
                                  px-5 py-4 text-gray-700
                                  focus:outline-none focus:ring-4
                                  focus:ring-violet-100 focus:border-violet-500
                                  transition">

                </div>

                <!-- PASSWORD -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe *
                    </label>

                    <input type="password"
                           name="password"
                           minlength="6"
                           required
                           placeholder="••••••••"
                           class="w-full border border-gray-200 rounded-2xl
                                  px-5 py-4 text-gray-700
                                  focus:outline-none focus:ring-4
                                  focus:ring-violet-100 focus:border-violet-500
                                  transition">

                </div>

                <!-- TELEPHONE -->
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Téléphone
                    </label>

                    <input type="tel"
                           name="telephone"
                           placeholder="+225 01 02 03 04 05"
                           class="w-full border border-gray-200 rounded-2xl
                                  px-5 py-4 text-gray-700
                                  focus:outline-none focus:ring-4
                                  focus:ring-violet-100 focus:border-violet-500
                                  transition">

                </div>

            </div>

           <!-- SELECT CLASSE -->
<div class="mt-8 relative"
     x-data="{ open: false, selected: 'Sélectionner une classe', id: '' }">

    <label class="block text-sm font-medium text-gray-700 mb-2">
        Classe *
    </label>

    <!-- DROPDOWN EN HAUT -->
    <div x-show="open"
         x-transition
         class="absolute bottom-full left-0 w-full mb-2 z-50">

        <div class="bg-white border border-gray-200 rounded-2xl
                    shadow-2xl overflow-hidden">

            <!-- SCROLL -->
            <div class="max-h-56 overflow-y-auto">

                @foreach($classes as $classe)

                    <button type="button"
                            @click="
                                selected='{{ $classe->nom }}';
                                id='{{ $classe->id }}';
                                open=false
                            "
                            class="w-full px-5 py-4
                                   flex items-center justify-between
                                   hover:bg-violet-50 transition
                                   text-left border-b border-gray-100
                                   last:border-0">

                        <div>

                            <p class="font-medium text-gray-700">
                                {{ $classe->nom }}
                            </p>

                            <p class="text-xs text-gray-400 mt-1">
                                {{ $classe->filiere->nom ?? 'Sans filière' }}
                            </p>

                        </div>

                        <i class="fas fa-chevron-right text-xs text-gray-300"></i>

                    </button>

                @endforeach

            </div>

        </div>

    </div>

    <!-- INPUT -->
    <button type="button"
            @click="open = !open"
            class="w-full bg-white border border-gray-200 rounded-2xl
                   px-5 py-4 flex items-center justify-between
                   hover:border-violet-400
                   focus:outline-none focus:ring-4 focus:ring-violet-100
                   transition">

        <span class="text-gray-700 font-medium"
              x-text="selected"></span>

        <i class="fas fa-chevron-down text-sm text-gray-400 transition duration-200"
           :class="open ? 'rotate-180 text-violet-500' : ''"></i>

    </button>

    <!-- OVERLAY -->
    <div x-show="open"
         x-transition.opacity
         class="fixed inset-0 z-40"
         @click="open = false">
    </div>

    <!-- INPUT HIDDEN -->
    <input type="hidden"
           name="classe_id"
           :value="id">

</div>

            <!-- ACTIONS -->
            <div class="mt-10 flex flex-col sm:flex-row gap-4">

                <button type="submit"
                        class="flex-1 bg-violet-600 hover:bg-violet-700
                               text-white py-4 rounded-2xl
                               font-semibold transition">

                    Enregistrer l'étudiant

                </button>

                <a href="{{ route('admin.etudiants.index') }}"
                   class="flex-1 text-center border border-gray-200
                          hover:bg-gray-50 py-4 rounded-2xl
                          font-medium transition">

                    Annuler

                </a>

            </div>

        </form>

    </div>

</div>

<!-- ALPINE -->
<script src="https://unpkg.com/alpinejs" defer></script>

@endsection
