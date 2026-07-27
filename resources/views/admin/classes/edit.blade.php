@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">

    <!-- Carte -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <!-- Header -->
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
            <div class="flex items-center gap-4">

                <div class="w-12 h-12 rounded-xl bg-[#243f73]/10 flex items-center justify-center">
                    <i class="bi bi-pencil-square text-[#243f73] text-xl"></i>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Modifier la classe
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        Modifiez les informations générales de cette classe.
                    </p>
                </div>

            </div>
        </div>

        <!-- Form -->
        <form method="POST"
              action="{{ route('admin.classes.update',$classe) }}"
              class="p-8 space-y-7">

            @csrf
            @method('PUT')

            <!-- Nom -->
            <div>
                <label class="block mb-2 text-sm font-semibold text-slate-700">
                    Nom de la classe
                </label>

                <input
                    type="text"
                    name="nom"
                    value="{{ old('nom',$classe->nom) }}"
                    placeholder="Ex : BTS IDA 2"

                    class="w-full h-12 px-4 rounded-xl border border-slate-300 bg-slate-50
                    focus:bg-white
                    focus:border-[#243f73]
                    focus:ring-4
                    focus:ring-[#243f73]/10
                    transition duration-200">

                @error('nom')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Niveau -->
            <div>
                <label class="block mb-2 text-sm font-semibold text-slate-700">
                    Niveau
                </label>

                <input
                    type="text"
                    name="niveau"
                    value="{{ old('niveau',$classe->niveau) }}"
                    placeholder="Ex : BTS 2"

                    class="w-full h-12 px-4 rounded-xl border border-slate-300 bg-slate-50
                    focus:bg-white
                    focus:border-[#243f73]
                    focus:ring-4
                    focus:ring-[#243f73]/10
                    transition duration-200">

                @error('niveau')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deux colonnes -->
            <div class="grid  md:grid-cols-2 gap-6">

                <!-- Filière -->
                <div>

                    <label class="block mb-2 text-sm font-semibold text-slate-700">
                        Filière
                    </label>

                    <select
                        name="filiere_id"

                        class="w-full h-12 px-4 rounded-xl border border-slate-300 bg-slate-50
                        focus:bg-white
                        focus:border-[#243f73]
                        focus:ring-4
                        focus:ring-[#243f73]/10">

                        <option value="">
                            Sélectionner une filière
                        </option>

                        @foreach($filieres as $filiere)

                            <option
                                value="{{ $filiere->id }}"
                                {{ old('filiere_id',$classe->filiere_id)==$filiere->id ? 'selected':'' }}>
                                {{ $filiere->nom }}
                            </option>

                        @endforeach

                    </select>

                    @error('filiere_id')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Année -->



            </div>

            <!-- Footer -->

            <div class="pt-6 border-t border-slate-200 flex justify-end gap-3">

                <a href="{{ route('admin.classes.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300
                   bg-white text-slate-700 hover:bg-slate-100 transition">

                    Annuler

                </a>

                <button
                    class="px-6 py-2.5 rounded-xl bg-[#243f73]
                    hover:bg-[#1d325c]
                    text-white font-medium
                    shadow-sm
                    transition">

                    <i class="bi bi-check-lg mr-2"></i>

                    Mettre à jour

                </button>

            </div>

        </form>

    </div>

</div>
@endsection
