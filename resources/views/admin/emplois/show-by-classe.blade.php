@extends('layouts.admin')

@section('title', "Couvertures - $classe->nom")

@section('admin-content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Emplois du Temps
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                {{ $classe->nom }} • {{ $classe->filiere->nom ?? '—' }}
            </p>
        </div>
        <!-- Bouton Retour -->
    <a style="margin-left: 450px;" href="{{ route('admin.emplois.index') }}"
       class="inline-flex items-center border border-blue-200 gap-2 px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg shadow-sm transition-all duration-300 hover:bg-slate-200 hover:text-slate-900 hover:-translate-y-0.5">

        <i class="fas fa-arrow-left text-xs"></i>
        Retour
    </a>

    <!-- Bouton Nouvelle Couverture -->
    <a href="{{ route('admin.emplois.couverture.create') }}?classe_id={{ $classe->id }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#243f73] text-white text-sm font-medium rounded-lg shadow-sm transition-all duration-300 hover:bg-[#1d335d] hover:shadow-md hover:-translate-y-0.5">

        <i class="fas fa-plus text-xs"></i>
        Nouvelle Couverture
    </a>


    </div>

    <!-- EMPTY STATE -->
    @if($emplois->isEmpty())

        <div class="bg-white border border-slate-200 rounded-xl p-14 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto flex items-center justify-center rounded-full bg-slate-100 mb-4">
                <i class="fas fa-calendar-alt text-2xl text-slate-400"></i>
            </div>

            <h3 class="text-lg font-semibold text-slate-700">
                Aucune couverture trouvée
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Aucune couverture d'emploi du temps n’a encore été créée pour cette classe.
            </p>
        </div>

    @else

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

        @foreach($emplois as $emploi)

        <div class="group bg-white border border-slate-200 rounded-xl p-5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-[#243f73]/20">

            <!-- HEADER CARD -->
            <div class="flex justify-between items-start">

                <div>
                    <h3 class="text-lg font-semibold text-slate-900 transition-colors duration-300 group-hover:text-[#243f73]">
                        {{ $emploi->titre }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        @if($emploi->date)

                        <p  class="text-sm text-slate-500 mt-1">Emploi du Temps du  {{ \Carbon\Carbon::parse($emploi->date)->format('d/m/Y') }}</p>

                    @endif
                    </p>
                </div>

                @if($emploi->is_active)
                    <span class="px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-lg">
                        Actif
                    </span>
                @endif

            </div>

            <!-- ACTIONS -->
            <div class="mt-6 space-y-2">

                <!-- Voir -->
                <a href="{{ route('admin.emplois.timetable', $emploi) }}"
                   class="w-full inline-flex justify-center items-center px-4 py-2.5 text-sm font-medium rounded-lg text-[#243f73] bg-[#243f73]/5 border border-[#243f73]/10 transition-all duration-300 hover:bg-[#243f73] hover:text-white hover:shadow-md">

                    Voir l'emploi
                </a>

                <!-- Actions secondaires -->
                <div class="grid grid-cols-2 gap-2">

                    <!-- Activer -->
                    <form action="{{ route('admin.emplois.activate', $emploi) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full px-3 py-2 text-sm font-medium rounded-lg transition-all duration-300
                            {{ $emploi->is_active
                                ? 'bg-slate-100 text-slate-400 cursor-not-allowed'
                                : 'bg-emerald-600 text-white hover:bg-emerald-700 hover:shadow-md' }}">
                            Activer
                        </button>
                    </form>

                    <!-- Supprimer -->
                    <form action="{{ route('admin.emplois.destroy', $emploi) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Supprimer cette couverture ?')"
                            class="w-full px-3 py-2 text-sm font-medium rounded-lg text-red-600 border border-red-200 bg-red-50 transition-all duration-300 hover:bg-red-100 hover:border-red-300">
                            Supprimer
                        </button>
                    </form>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    @endif

</div>
@endsection
