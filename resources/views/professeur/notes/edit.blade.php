@extends('layouts.professeur')

@section('title', 'Modifier la Note')

@section('prof-content')

<div class="max-w-3xl mx-auto px-6 py-8">

    {{-- HEADER --}}
    <div class="mb-8">

        <div class="flex items-center gap-4">

            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center">
                <i class="fas fa-pen text-[#243f73]"></i>
            </div>

            <div>

                <h1 class="text-3xl font-bold text-slate-900">
                    Modifier la Note
                </h1>

                <p class="mt-1 text-slate-500">
                    {{ $note->evaluation->titre }}
                </p>

            </div>

        </div>

    </div>

    {{-- CARD --}}
    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm p-8">

        <form method="POST"
              action="{{ route('professeur.notes.update', $note) }}">

            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- ETUDIANT --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Étudiant
                    </label>

                    <select name="etudiant_id"
                            class="w-full h-12 px-4 rounded-2xl border border-slate-200
                                   text-slate-700 bg-white
                                   focus:border-[#243f73]
                                   focus:ring-1 focus:ring-[#243f73]
                                   transition">

                        @foreach($note->evaluation->cours->classe->etudiants as $etudiant)

                            <option value="{{ $etudiant->id }}"
                                {{ old('etudiant_id', $note->etudiant_id) == $etudiant->id ? 'selected' : '' }}>

                                {{ $etudiant->user->name }}
                                ({{ $etudiant->matricule }})

                            </option>

                        @endforeach

                    </select>

                    @error('etudiant_id')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- NOTE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Note /20
                    </label>

                    <input type="number"
                           step="0.25"
                           min="0"
                           max="20"
                           name="note"
                           value="{{ old('note', $note->note) }}"
                           required
                           class="w-full h-12 px-4 rounded-2xl border border-slate-200
                                  text-slate-700
                                  focus:border-[#243f73]
                                  focus:ring-1 focus:ring-[#243f73]
                                  transition">

                    @error('note')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- COMMENTAIRE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Commentaire
                    </label>

                    <textarea
                        name="commentaire"
                        rows="4"
                        class="w-full rounded-2xl border border-slate-200
                               px-4 py-3 text-slate-700
                               focus:border-[#243f73]
                               focus:ring-1 focus:ring-[#243f73]
                               transition"
                        placeholder="Ajouter un commentaire...">{{ old('commentaire', $note->commentaire) }}</textarea>

                    @error('commentaire')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="flex flex-col sm:flex-row gap-4 mt-8">

                <button type="submit"
                        class="flex-1 h-12
                               bg-[#243f73]
                               hover:bg-[#1d335d]
                               text-white font-medium
                               rounded-2xl
                               shadow-sm
                               transition">

                    <i class="fas fa-save mr-2"></i>
                    Enregistrer

                </button>

                <a href="{{ url()->previous() }}"
                   class="flex-1 h-12 flex items-center justify-center
                          rounded-2xl border border-slate-200
                          bg-slate-50 text-slate-700 font-medium
                          hover:bg-slate-100 transition">

                    Annuler

                </a>

            </div>

        </form>

    </div>

</div>

@endsection
