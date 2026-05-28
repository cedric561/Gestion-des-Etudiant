@extends('layouts.admin')

@section('title', 'Nouvelle Classe')

@section('admin-content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-10">
            Créer une Nouvelle Classe
        </h2>

        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- NOM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom de la Classe *
                    </label>

                    <input type="text"
                           name="nom"
                           required
                           placeholder="ex: 1A IDA"
                           class="w-full border border-gray-200 rounded-2xl px-5 py-4
                                  focus:ring-4 focus:ring-blue-100 focus:border-blue-500
                                  transition">
                </div>

                <!-- NIVEAU (VERSION PRO + NON CASSÉE PAR TOPBAR) -->
<div x-data="{ open: false, selected: '' }"
     class="relative z-20">

    <label class="block text-sm font-medium text-gray-700 mb-2">
        Niveau *
    </label>

    <!-- INPUT -->
    <button type="button"
            @click="open = !open"
            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                   flex justify-between items-center
                   hover:border-blue-400
                   focus:ring-4 focus:ring-blue-100 transition">

        <span x-text="selected || 'Sélectionner le niveau'"></span>

        <i class="fas fa-chevron-down text-gray-400"
           :class="open ? 'rotate-180 text-blue-500' : ''"></i>

    </button>

    <!-- OVERLAY (ANTI CONFLIT TOPBAR) -->
    <div x-show="open"
         @click="open = false"
         class="fixed inset-0 bg-black/10 z-40">
    </div>

    <!-- DROPDOWN ULTRA STABLE (FIXED AU LIEU D'ABSOLUTE) -->
    <div x-show="open"
         x-transition
         class="fixed z-50
                w-[320px]
                bg-white border border-gray-100
                rounded-2xl shadow-2xl">

        <!-- POSITION AUTOMATIQUE SOUS LE BOUTON -->
        <div x-ref="box"
             x-init="$watch('open', value => {
                if(value){
                    const rect = $el.parentElement.getBoundingClientRect();
                    $el.style.top = (rect.top - $el.offsetHeight - 10) + 'px';
                    $el.style.left = rect.left + 'px';
                }
             })"
             class="max-h-52 overflow-y-auto">

            @foreach([
                'BTS 1','BTS 2',
                'Licence 1','Licence 2','Licence 3',
                'Master 1','Master 2',
                'Doctorat','Autre'
            ] as $niveau)

                <div @click="selected='{{ $niveau }}'; open=false"
                     class="px-5 py-3 hover:bg-blue-50 cursor-pointer transition">

                    {{ $niveau }}

                </div>

            @endforeach

        </div>

    </div>

    <input type="hidden" name="niveau" :value="selected">

</div>

                <!-- FILIÈRE -->
                <div x-data="{ open: false, selected: '', id: '' }"
                     class="relative z-10 md:col-span-2">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Filière *
                    </label>

                    <!-- INPUT -->
                    <button type="button"
                            @click="open = !open"
                            class="w-full bg-white border border-gray-200 rounded-2xl px-5 py-4
                                   flex justify-between items-center
                                   hover:border-blue-400
                                   focus:ring-4 focus:ring-blue-100 transition">

                        <span x-text="selected || 'Sélectionner une filière'"></span>

                        <i class="fas fa-chevron-down text-gray-400"
                           :class="open ? 'rotate-180 text-blue-500' : ''"></i>

                    </button>

                    <!-- OVERLAY -->
                    <div x-show="open"
                         @click="open = false"
                         class="fixed inset-0 z-40">
                    </div>

                    <!-- DROPDOWN -->
                    <div x-show="open"
                         x-transition
                         class="absolute top-full left-0 w-full mt-2 z-50">

                        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden">

                            <div class="max-h-52 overflow-y-auto">

                                @foreach($filieres as $filiere)

                                    <div @click="
                                            selected='{{ $filiere->nom }}';
                                            id='{{ $filiere->id }}';
                                            open=false
                                         "
                                         class="px-5 py-3 flex justify-between items-center
                                                hover:bg-blue-50 cursor-pointer transition">

                                        <span class="font-medium text-gray-700">
                                            {{ $filiere->nom }}
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                    <input type="hidden" name="filiere_id" :value="id">

                </div>

            </div>

            <!-- ACTIONS -->
            <div class="mt-10 flex gap-4">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl
                               font-medium transition">

                    Enregistrer la Classe

                </button>

                <a href="{{ route('admin.classes.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl
                          font-medium transition">

                    Annuler

                </a>

            </div>

        </form>

    </div>

</div>

<script src="https://unpkg.com/alpinejs" defer></script>

@endsection
