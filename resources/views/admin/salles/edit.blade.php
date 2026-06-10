@extends('layouts.admin')

@section('content')
<div class=" flex items-center justify-center px-4 py-10">

    <!-- CARD -->
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- HEADER -->
        <div class="px-6 py-6 border-b border-gray-100 bg-white">
            <h2 class="text-xl font-semibold text-gray-800">
                Modifier la salle
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Mise à jour des informations de la salle
            </p>
        </div>

        <!-- FORM -->
        <form method="POST"
              action="{{ route('admin.salles.update', $salle->id) }}"
              class="px-6 py-6 space-y-6">

            @csrf
            @method('PUT')

            <!-- NOM -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la salle
                </label>

                <input type="text"
                       name="nom"
                       value="{{ old('nom', $salle->nom) }}"
                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3
                              text-gray-700 placeholder-gray-400
                              focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                              transition-all outline-none">

                @error('nom')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- CAPACITE -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Capacité
                </label>

                <input type="number"
                       name="capacite"
                       value="{{ old('capacite', $salle->capacite) }}"
                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3
                              text-gray-700
                              focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100
                              transition-all outline-none">

                @error('capacite')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ACTIONS -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">

                <a href="{{ route('admin.salles.index') }}"
                   class="px-5 py-2.5 rounded-2xl bg-gray-100 text-gray-700
                          hover:bg-gray-200 transition font-medium">
                    Retour
                </a>

                <button type="submit"
                        class="px-6 py-2.5 rounded-2xl bg-indigo-600 text-white font-semibold
                               hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200
                               transition-all shadow-sm">
                    Enregistrer
                </button>

            </div>

        </form>
    </div>

</div>
@endsection
