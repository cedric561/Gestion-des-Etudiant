@extends('layouts.admin')

@section('title', 'Nouvelle Couverture Emploi du Temps')

@section('admin-content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-slate-900 mb-6">
        Créer une Couverture d'Emploi du Temps
    </h1>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">

        <form method="POST" action="{{ route('admin.emplois.couverture.store') }}">
            @csrf

            <div class="space-y-6">

                <!-- Classe -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Classe *
                    </label>

                    <select name="classe_id"
                            required
                            class="w-full border border-slate-200 rounded-lg px-4 py-3 text-slate-700
                                   focus:border-[#243f73] focus:ring-1 focus:ring-[#243f73]
                                   transition-all duration-200">

                        <option value="">-- Sélectionner une classe --</option>

                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}"
                                {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Titre de l'emploi du temps *
                    </label>

                    <input type="text"
                           name="titre"
                           required
                           value="{{ old('titre') }}"
                           placeholder="Semaine 1 - Janvier 2026"
                           class="w-full border border-slate-200 rounded-lg px-4 py-3
                                  focus:border-[#243f73] focus:ring-1 focus:ring-[#243f73]
                                  transition-all duration-200">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Description
                    </label>

                    <textarea name="description"
                              rows="4"
                              placeholder="Emploi du temps officiel de la semaine..."
                              class="w-full border border-slate-200 rounded-lg px-4 py-3
                                     focus:border-[#243f73] focus:ring-1 focus:ring-[#243f73]
                                     transition-all duration-200">{{ old('description') }}</textarea>
                </div>

            </div>

            <!-- Actions -->
            <div class="flex gap-3 mt-8">

                <button type="submit"
                        class="flex-1 bg-[#243f73] text-white py-3 rounded-lg font-medium
                               shadow-sm transition-all duration-300
                               hover:bg-[#1d335d] hover:shadow-md hover:-translate-y-0.5">

                    Créer la Couverture
                </button>

                <a href="{{ route('admin.emplois.index') }}"
                   class="flex-1 text-center py-3 rounded-lg border border-slate-200
                          text-slate-700 font-medium bg-slate-50
                          transition-all duration-200
                          hover:bg-slate-100 hover:border-slate-300">

                    Annuler
                </a>

            </div>

        </form>

    </div>
</div>
@endsection
